<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HotelSearchRequest extends Model
{
    protected $fillable = [
        'booking_id',
        'destination_id',
        'check_in',
        'check_out',
        'rooms_count',
        'guest_mix',
        'status',
    ];

    protected $casts = [
        'check_in' => 'date',
        'check_out' => 'date',
        'rooms_count' => 'integer',
        'guest_mix' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(HotelOffer::class, 'search_request_id');
    }
}
