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
