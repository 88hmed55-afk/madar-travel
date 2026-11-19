<?php

namespace App\Http\Controllers\Admin;

use App\Models\Supplier;

final class SupplierAdminController extends CrudController
{
    protected string $modelClass = Supplier::class;
    protected string $route = 'admin.suppliers';
    protected string $title = 'Suppliers';
    protected string $permission = 'manage.suppliers';
    protected array $searchable = ['name', 'code'];
    protected array $filters = ['status' => ['active' => 'Active', 'inactive' => 'Inactive']];
    protected array $columns = ['id' => 'ID', 'code' => 'Code', 'name' => 'Name', 'supplier_type' => 'Type', 'status' => 'Status'];
    protected array $rules = [
        'name' => 'required|string|max:180',
        'name_ar' => 'nullable|string|max:180',
        'code' => 'required|string|max:40|unique:suppliers,code',
        'supplier_type' => 'required|in:airline,hotel,visa,transport,insurance,other',
        'status' => 'required|in:active,inactive,suspended',
        'country_id' => 'nullable|integer|exists:countries,id',
        'terms' => 'nullable|string',
    ];
}
