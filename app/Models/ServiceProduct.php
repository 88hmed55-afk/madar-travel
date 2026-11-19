<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceProduct extends Model
{
    protected $fillable = [
        'service_type_id',
        'name',
        'name_ar',
        'description',
        'description_ar',
        'status',
        'default_fee',
        'currency_id',
        'requirements',
    ];

    protected $casts = [
        'default_fee' => 'decimal:4',
        'requirements' => 'array',
    ];

    /**
     * Scope a query to only include active service products.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function serviceType(): BelongsTo
    {
        return $this->belongsTo(ServiceType::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
