<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;

final class UserAdminController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);

        $query = User::with('roles');
        if ($branchId = madar_current_branch_id()) {
            $query->where('branch_id', $branchId);
        }
        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', $search)->orWhere('email', 'like', $search);
            });
        }
        $users = $query->latest()->paginate(config('madar.pagination'))->withQueryString();

        return view('admin.users.index', ['users' => $users, 'filters' => $request->only('q')]);
    }

    public function create()
    {
        abort_unless(auth()->user()->can('manage.users'), 403);

        return $this->form(null);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);
        $data = $this->validateUser($request);

        $user = User::create($data + [
            'status' => $data['status'] ?? 'active',
            'preferred_locale' => $data['preferred_locale'] ?? app()->getLocale(),
            'timezone' => $data['timezone'] ?? config('madar.timezone'),
        ]);
        $user->syncRoles($data['roles']);
        madar_audit('user.created', $user, null, ['email' => $user->email, 'roles' => $data['roles']], null);

        return redirect()->route('admin.users.edit', $user)->with('success', __('messages.saved'));
    }

    public function edit(User $user)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);
        $this->authorizeBranch($user);

        return $this->form($user);
    }

    public function update(Request $request, User $user)
    {
        abort_unless(auth()->user()->can('manage.users'), 403);
        $this->authorizeBranch($user);
        $data = $this->validateUser($request, $user->id);

        $before = $user->toArray();
        $user->update($data);
        $user->syncRoles($data['roles']);
        madar_audit('user.updated', $user, $before, ['email' => $user->email, 'roles' => $data['roles']], null);

        return back()->with('success', __('messages.saved'));
    }

    public function destroy(User $user)
    {
        abort_unless(auth()->id() !== $user->id, 403);
        abort_unless(auth()->user()->hasRole('Super Admin'), 403);
        abort_unless(! $user->hasRole('Super Admin'), 403);

        $user->delete();
        madar_audit('user.deleted', $user, ['email' => $user->email], null, null);

        return redirect()->route('admin.users.index')->with('success', __('messages.deleted'));
    }

    private function form(?User $user)
    {
        return view('admin.users.form', [
            'user' => $user,
            'roles' => Role::orderBy('name')->pluck('name', 'name'),
            'branches' => Branch::where('is_active', true)->orderBy('name')->pluck('name', 'id'),
        ]);
    }

    private function validateUser(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'.($id ? ','.$id : '')],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:10'],
            'branch_id' => ['nullable', 'integer', 'exists:branches,id'],
            'status' => ['required', 'in:active,inactive,suspended'],
            'preferred_locale' => ['required', 'in:ar,en'],
            'timezone' => ['nullable', 'string', 'max:64'],
            'roles' => ['required', 'array', 'min:1'],
            'roles.*' => ['string', 'exists:roles,name'],
        ]);
    }

    private function authorizeBranch(User $user): void
    {
        $branchId = madar_current_branch_id();
        if ($branchId && $user->branch_id !== $branchId && ! auth()->user()->hasAnyRole(['Super Admin', 'Company Admin'])) {
            abort(403);
        }
    }
}
