<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightSegment extends Model
{
    protected $fillable = [
        'flight_offer_id',
        'segment_no',
        'carrier',
        'flight_no',
        'origin',
        'destination',
        'departs_at',
        'arrives_at',
        'timezone',
        'cabin',
        'baggage',
    ];

    protected $casts = [
        'segment_no' => 'integer',
        'departs_at' => 'datetime',
        'arrives_at' => 'datetime',
    ];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(FlightOffer::class, 'flight_offer_id');
    }

    public function flightOffer(): BelongsTo
    {
        return $this->belongsTo(FlightOffer::class, 'flight_offer_id');
    }
}
