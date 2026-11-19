<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FeeRule extends Model
{
    protected $fillable = [
        'name',
        'name_ar',
        'type',
        'amount',
        'applies_to',
        'conditions_json',
        'is_active',
    ];

    protected $casts = [
        'amount' => 'decimal:4',
        'conditions_json' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Scope a query to only include active fee rules.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
