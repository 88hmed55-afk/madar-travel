<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\Currency;
use Illuminate\Http\Request;

final class BranchAdminController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('manage.users'), 403);

        $branches = Branch::with('baseCurrency')->latest()->paginate(config('madar.pagination'));

        return view('admin.branches.index', compact('branches'));
    }

    public function create()
    {
        abort_unless(auth()->user()->can('manage.users'), 403);

        return $this->form(null);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);
        $data = $this->validateBranch($request);

        $branch = Branch::create($data);
        madar_audit('branch.created', $branch, null, $branch->toArray(), null);

        return redirect()->route('admin.branches.edit', $branch)->with('success', __('messages.saved'));
    }

    public function edit(Branch $branch)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);

        return $this->form($branch);
    }

    public function update(Request $request, Branch $branch)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);
        $data = $this->validateBranch($request, $branch->id);

        $before = $branch->toArray();
        $branch->update($data);
        madar_audit('branch.updated', $branch, $before, $branch->refresh()->toArray(), null);

        return back()->with('success', __('messages.saved'));
    }

    public function destroy(Branch $branch)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);
        if ($branch->users()->exists() || $branch->bookings()->exists()) {
            return back()->with('error', __('messages.cannot_delete_with_bookings'));
        }

        $branch->delete();
        madar_audit('branch.deleted', $branch, $branch->toArray(), null, null);

        return redirect()->route('admin.branches.index')->with('success', __('messages.deleted'));
    }

    private function form(?Branch $branch)
    {
        return view('admin.branches.form', [
            'branch' => $branch,
            'currencies' => Currency::where('is_active', true)->pluck('code', 'id'),
        ]);
    }

    private function validateBranch(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'name_ar' => ['nullable', 'string', 'max:150'],
            'code' => ['required', 'string', 'max:30', 'unique:branches,code'.($id ? ','.$id : '')],
            'timezone' => ['required', 'string', 'max:64'],
            'locale' => ['required', 'in:ar,en'],
            'base_currency_id' => ['nullable', 'integer', 'exists:currencies,id'],
            'address' => ['nullable', 'string', 'max:1000'],
            'phone' => ['nullable', 'string', 'max:30'],
            'is_active' => ['nullable', 'boolean'],
        ]);
    }
}
