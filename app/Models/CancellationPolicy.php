<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CancellationPolicy extends Model
{
    protected $fillable = [
        'name',
        'name_ar',
        'version',
        'rules_json',
        'effective_from',
        'effective_to',
        'is_active',
    ];

    protected $casts = [
        'version' => 'integer',
        'rules_json' => 'array',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
    ];

    public function travelPackages(): HasMany
    {
        return $this->hasMany(TravelPackage::class);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(Departure::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
