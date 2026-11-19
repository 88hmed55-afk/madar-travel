<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightTicket extends Model
{
    protected $fillable = [
        'booking_item_id',
        'traveler_id',
        'flight_offer_id',
        'ticket_number_encrypted',
        'issue_status',
        'issued_at',
        'supplier_reference',
    ];

    protected $casts = [
        'ticket_number_encrypted' => 'encrypted',
        'issued_at' => 'datetime',
    ];

    public function bookingItem(): BelongsTo
    {
        return $this->belongsTo(BookingItem::class);
    }

    public function traveler(): BelongsTo
    {
        return $this->belongsTo(Traveler::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(FlightOffer::class, 'flight_offer_id');
    }

    public function flightOffer(): BelongsTo
    {
        return $this->belongsTo(FlightOffer::class, 'flight_offer_id');
    }
}
