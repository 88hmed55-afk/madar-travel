<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HotelOffer extends Model
{
    protected $fillable = [
        'search_request_id',
        'supplier_id',
        'property_name',
        'room_type',
        'room_capacity',
        'currency_id',
        'total_price',
        'cancellation_terms',
        'meal_plan',
        'queried_at',
        'expires_at',
        'snapshot_redacted',
        'status',
    ];

    protected $casts = [
        'room_capacity' => 'integer',
        'total_price' => 'decimal:4',
        'queried_at' => 'datetime',
        'expires_at' => 'datetime',
        'snapshot_redacted' => 'array',
    ];

    public function searchRequest(): BelongsTo
    {
        return $this->belongsTo(HotelSearchRequest::class, 'search_request_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function confirmations(): HasMany
    {
        return $this->hasMany(HotelConfirmation::class);
    }
}
