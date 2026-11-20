<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

final class MediaController extends Controller
{
    public function index(Request $request)
    {
        $query = Media::with('uploadedBy');
        if ($request->filled('visibility')) {
            $query->where('visibility', $request->string('visibility')->toString());
        }
        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where('path', 'like', $search)->orWhere('alt_text', 'like', $search);
        }
        $media = $query->latest()->paginate(config('madar.pagination'))->withQueryString();
        $folders = Media::query()->selectRaw("SUBSTRING_INDEX(path, '/', 1) AS folder")
            ->distinct()->pluck('folder')->filter()->values();

        return view('admin.media.index', [
            'media' => $media,
            'folders' => $folders,
            'filters' => $request->only(['visibility', 'q']),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage.content'), 403);
        $data = $request->validate([
            'file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,gif,pdf', 'max:12288'],
            'visibility' => ['required', 'in:public,private'],
            'alt_text' => ['nullable', 'string', 'max:200'],
            'alt_text_ar' => ['nullable', 'string', 'max:200'],
            'folder' => ['nullable', 'string', 'max:80', 'regex:/^[a-zA-Z0-9_-]+$/'],
        ]);

        $disk = $data['visibility'] === 'private' ? 'private' : 'public';
        $path = $request->file('file')->store(
            ($data['folder'] ?? 'uploads').'/'.now()->format('Y/m'),
            $disk
        );

        $size = @getimagesize($request->file('file')->getRealPath());

        $medium = Media::create([
            'disk' => $disk,
            'path' => $path,
            'mime' => $request->file('file')->getMimeType(),
            'size' => $request->file('file')->getSize(),
            'width' => $size[0] ?? null,
            'height' => $size[1] ?? null,
            'alt_text' => $data['alt_text'] ?? null,
            'alt_text_ar' => $data['alt_text_ar'] ?? null,
            'visibility' => $data['visibility'],
            'uploaded_by' => auth()->id(),
        ]);

        madar_audit('media.uploaded', $medium, null, $medium->toArray(), 'Uploaded to '.strtoupper($disk).' disk.');

        return back()->with('success', __('messages.saved'));
    }

    public function download(Media $medium)
    {
        $medium->loadMissing([
            'paymentEvidence.payment.booking',
            'serviceOrderDocuments.order.booking',
            'hotelConfirmations.bookingItem.booking',
        ]);

        $recordBranchId = null;
        foreach ($medium->paymentEvidence as $evidence) {
            $recordBranchId ??= $evidence->payment?->booking?->branch_id;
        }
        foreach ($medium->serviceOrderDocuments as $document) {
            $recordBranchId ??= $document->order?->booking?->branch_id;
        }
        foreach ($medium->hotelConfirmations as $confirmation) {
            $recordBranchId ??= $confirmation->bookingItem?->booking?->branch_id;
        }

        $currentBranchId = madar_current_branch_id();
        if ($recordBranchId && $currentBranchId && (int) $recordBranchId !== $currentBranchId) {
            abort(404);
        }

        $permission = 'manage.content';
        if ($medium->paymentEvidence()->exists()) {
            $permission = 'manage.finance';
        } elseif ($medium->serviceOrderDocuments()->exists() || $medium->hotelConfirmations()->exists()) {
            $permission = 'manage.suppliers';
        }
        abort_unless(auth()->user()->can($permission), 403);

        $disk = in_array($medium->disk, ['public', 'private'], true) ? $medium->disk : 'private';
        abort_unless(Storage::disk($disk)->exists($medium->path), 404);

        $contents = Storage::disk($disk)->get($medium->path);
        $mime = $medium->mime ?: Storage::disk($disk)->mimeType($medium->path) ?: 'application/octet-stream';
        $filename = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($medium->path)) ?: 'download';

        madar_audit('media.downloaded', $medium, null, null, 'Authenticated private/protected media download.');

        return response($contents, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'no-store, private',
        ]);
    }

    public function destroy(Media $medium)
    {
        abort_unless(auth()->user()->can('manage.content'), 403);

        if ($medium->packageMedia()->exists()
            || $medium->paymentEvidence()->exists()
            || $medium->hotelConfirmations()->exists()
            || $medium->serviceOrderDocuments()->exists()) {
            return back()->with('error', __('messages.cannot_delete_referenced_media'));
        }

        Storage::disk($medium->disk)->delete($medium->path);
        $medium->delete();
        madar_audit('media.deleted', $medium, $medium->toArray(), null, null);

        return back()->with('success', __('messages.deleted'));
    }
}
