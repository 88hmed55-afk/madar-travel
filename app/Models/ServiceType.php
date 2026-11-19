<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceType extends Model
{
    protected $fillable = [
        'code',
        'name',
        'name_ar',
        'requires_documents',
        'default_workflow',
        'is_active',
    ];

    protected $casts = [
        'requires_documents' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function supplierServices(): HasMany
    {
        return $this->hasMany(SupplierService::class);
    }

    public function serviceProducts(): HasMany
    {
        return $this->hasMany(ServiceProduct::class);
    }
}
