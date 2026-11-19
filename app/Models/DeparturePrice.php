<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeparturePrice extends Model
{
    protected $fillable = [
        'departure_id',
        'currency_id',
        'passenger_type',
        'price',
        'fees',
        'valid_from',
        'valid_to',
        'is_active',
    ];

    protected $casts = [
        'price' => 'decimal:4',
        'fees' => 'decimal:4',
        'valid_from' => 'datetime',
        'valid_to' => 'datetime',
        'is_active' => 'boolean',
    ];

    public function departure(): BelongsTo
    {
        return $this->belongsTo(Departure::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }
}
