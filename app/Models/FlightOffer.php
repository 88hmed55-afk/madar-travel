<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlightOffer extends Model
{
    protected $fillable = [
        'search_request_id',
        'supplier_id',
        'offer_reference',
        'currency_id',
        'price',
        'taxes',
        'queried_at',
        'expires_at',
        'snapshot_redacted',
        'status',
    ];

    protected $casts = [
        'price' => 'decimal:4',
        'taxes' => 'decimal:4',
        'queried_at' => 'datetime',
        'expires_at' => 'datetime',
        'snapshot_redacted' => 'array',
    ];

    public function searchRequest(): BelongsTo
    {
        return $this->belongsTo(FlightSearchRequest::class, 'search_request_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function segments(): HasMany
    {
        return $this->hasMany(FlightSegment::class);
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(FlightTicket::class);
    }
}
