<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingItem extends Model
{
    protected $fillable = [
        'booking_id',
        'item_type',
        'item_ref',
        'description_snapshot',
        'qty',
        'unit_price',
        'total',
        'currency_id',
        'meta',
    ];

    protected $casts = [
        'qty' => 'integer',
        'unit_price' => 'decimal:4',
        'total' => 'decimal:4',
        'meta' => 'array',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function bookingTravelers(): HasMany
    {
        return $this->hasMany(BookingTraveler::class, 'item_id');
    }

    public function flightTickets(): HasMany
    {
        return $this->hasMany(FlightTicket::class);
    }

    public function hotelConfirmations(): HasMany
    {
        return $this->hasMany(HotelConfirmation::class);
    }
}
