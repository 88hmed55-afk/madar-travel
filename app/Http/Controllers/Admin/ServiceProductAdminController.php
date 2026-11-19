<?php

namespace App\Http\Controllers\Admin;

use App\Models\ServiceProduct;

final class ServiceProductAdminController extends CrudController
{
    protected string $modelClass = ServiceProduct::class;
    protected string $route = 'admin.service-products';
    protected string $title = 'Additional services';
    protected string $permission = 'manage.suppliers';
    protected array $columns = ['id' => 'ID', 'name' => 'Name', 'service_type_id' => 'Type', 'status' => 'Status', 'default_fee' => 'Fee'];
    protected array $rules = [
        'service_type_id' => 'required|integer|exists:service_types,id',
        'name' => 'required|string|max:150',
        'name_ar' => 'nullable|string|max:150',
        'description' => 'nullable|string',
        'description_ar' => 'nullable|string',
        'status' => 'required|in:active,inactive',
        'default_fee' => 'nullable|numeric|min:0',
        'currency_id' => 'nullable|integer|exists:currencies,id',
    ];
}
