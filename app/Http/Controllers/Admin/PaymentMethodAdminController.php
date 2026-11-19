<?php

namespace App\Http\Controllers\Admin;

use App\Models\PaymentMethod;

final class PaymentMethodAdminController extends CrudController
{
    protected string $modelClass = PaymentMethod::class;
    protected string $route = 'admin.payment-methods';
    protected string $title = 'Payment methods';
    protected string $permission = 'manage.finance';
    protected array $columns = ['id' => 'ID', 'code' => 'Code', 'name' => 'Name', 'currency_id' => 'Currency', 'is_active' => 'Active'];
    protected array $rules = [
        'code' => 'required|string|max:40|unique:payment_methods,code',
        'name' => 'required|string|max:120',
        'name_ar' => 'nullable|string|max:120',
        'instructions' => 'nullable|string',
        'instructions_ar' => 'nullable|string',
        'currency_id' => 'nullable|integer|exists:currencies,id',
        'is_active' => 'boolean',
    ];
}
