<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quote extends Model
{
    protected $fillable = [
        'booking_id',
        'quote_no',
        'version',
        'currency_id',
        'subtotal',
        'fees',
        'taxes',
        'discount',
        'total',
        'deposit',
        'fx_snapshot',
        'expires_at',
        'status',
        'terms_snapshot',
        'created_by',
    ];

    protected $casts = [
        'version' => 'integer',
        'subtotal' => 'decimal:4',
        'fees' => 'decimal:4',
        'taxes' => 'decimal:4',
        'discount' => 'decimal:4',
        'total' => 'decimal:4',
        'deposit' => 'decimal:4',
        'fx_snapshot' => 'array',
        'expires_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuoteItem::class);
    }
}
