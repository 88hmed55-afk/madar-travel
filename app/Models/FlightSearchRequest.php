<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlightSearchRequest extends Model
{
    protected $fillable = [
        'booking_id',
        'customer_id',
        'trip_type',
        'origin',
        'destination',
        'departure_date',
        'return_date',
        'passenger_mix',
        'cabin',
        'status',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'return_date' => 'date',
        'passenger_mix' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(FlightOffer::class, 'search_request_id');
    }
}
