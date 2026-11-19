<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FlightRoute extends Model
{
    protected $fillable = [
        'origin',
        'destination',
        'origin_ar',
        'origin_en',
        'destination_ar',
        'destination_en',
        'carrier',
        'flight_no',
        'duration_minutes',
        'image_key',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'duration_minutes' => 'integer',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
