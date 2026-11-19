<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

final class RoleController extends Controller
{
    public function index()
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);

        return view('admin.roles.index', [
            'roles' => Role::with('permissions')->orderBy('name')->get(),
            'permissions' => Permission::orderBy('name')->pluck('name', 'name'),
        ]);
    }

    public function store(Request $request)
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $role = Role::create(['name' => $data['name'], 'guard_name' => 'web']);
        $role->syncPermissions($data['permissions'] ?? []);
        madar_audit('role.created', $role, null, $data, null);

        return back()->with('success', __('messages.saved'));
    }

    public function update(Request $request, Role $role)
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);
        abort_unless($role->name !== 'Super Admin', 403, __('messages.protected_role'));

        $data = $request->validate([
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        $before = $role->permissions->pluck('name')->all();
        $role->syncPermissions($data['permissions'] ?? []);
        madar_audit('role.updated', $role, ['permissions' => $before], ['permissions' => $data['permissions'] ?? []], null);

        return back()->with('success', __('messages.saved'));
    }

    public function destroy(Role $role)
    {
        abort_unless(auth()->user()->can('manage.settings'), 403);
        abort_unless(! in_array($role->name, ['Super Admin', 'Customer'], true), 403, __('messages.protected_role'));

        $role->delete();
        madar_audit('role.deleted', $role, ['name' => $role->name], null, null);

        return back()->with('success', __('messages.deleted'));
    }
}
