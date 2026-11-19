<?php

namespace App\Http\Controllers\Admin;

use App\Models\CancellationPolicy;

final class CancellationPolicyAdminController extends CrudController
{
    protected string $modelClass = CancellationPolicy::class;
    protected string $route = 'admin.policies';
    protected string $title = 'Cancellation policies';
    protected string $permission = 'manage.settings';
    protected array $columns = ['id' => 'ID', 'name' => 'Name', 'version' => 'Version', 'effective_from' => 'Effective'];
    protected array $rules = [
        'name' => 'required|string|max:150',
        'name_ar' => 'nullable|string|max:150',
        'version' => 'required|integer|min:1',
        'rules_json' => 'required|json',
        'effective_from' => 'required|date',
        'effective_to' => 'nullable|date|after:effective_from',
        'is_active' => 'boolean',
    ];
}
