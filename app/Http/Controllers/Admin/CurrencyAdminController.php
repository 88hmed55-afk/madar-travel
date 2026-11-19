<?php

namespace App\Http\Controllers\Admin;

use App\Models\Currency;

final class CurrencyAdminController extends CrudController
{
    protected string $modelClass = Currency::class;
    protected string $route = 'admin.currencies';
    protected string $title = 'Currencies & exchange rates';
    protected string $permission = 'manage.finance';
    protected array $columns = ['id' => 'ID', 'code' => 'Code', 'name' => 'Name', 'decimal_places' => 'Decimals', 'is_active' => 'Active'];
    protected array $rules = [
        'code' => 'required|string|size:3|unique:currencies,code|uppercase',
        'name' => 'required|string|max:120',
        'name_ar' => 'nullable|string|max:120',
        'symbol' => 'required|string|max:10',
        'decimal_places' => 'required|integer|min:0|max:4',
        'is_active' => 'boolean',
    ];
}
