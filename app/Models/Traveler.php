<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Traveler extends Model
{
    protected $fillable = [
        'customer_id',
        'first_name',
        'last_name',
        'birth_date',
        'nationality',
        'document_type',
        'document_number_encrypted',
        'document_expiry',
    ];

    protected $casts = [
        'birth_date' => 'date',
        'document_expiry' => 'date',
        'document_number_encrypted' => 'encrypted',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function bookingTravelers(): HasMany
    {
        return $this->hasMany(BookingTraveler::class);
    }

    public function flightTickets(): HasMany
    {
        return $this->hasMany(FlightTicket::class);
    }
}
