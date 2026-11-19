<?php

namespace App\Http\Controllers\Admin;

use App\Models\Coupon;

final class CouponAdminController extends CrudController
{
    protected string $modelClass = Coupon::class;
    protected string $route = 'admin.promotions';
    protected string $title = 'Promotions & coupons';
    protected string $permission = 'manage.finance';
    protected array $columns = ['id' => 'ID', 'code' => 'Code', 'discount_type' => 'Type', 'value' => 'Value', 'valid_to' => 'Expires'];
    protected array $rules = [
        'code' => 'required|string|max:40|unique:coupons,code|uppercase',
        'discount_type' => 'required|in:fixed,percent',
        'value' => 'required|numeric|min:0',
        'valid_from' => 'nullable|date',
        'valid_to' => 'nullable|date|after:valid_from',
        'usage_limit' => 'nullable|integer|min:1',
        'is_active' => 'boolean',
    ];
}
