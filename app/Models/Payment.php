<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Payment extends Model
{
    protected $fillable = [
        'booking_id',
        'payment_no',
        'method_id',
        'currency_id',
        'amount',
        'base_amount',
        'fx_snapshot',
        'status',
        'external_reference',
        'idempotency_key',
        'received_at',
        'created_by',
    ];

    protected $casts = [
        'amount' => 'decimal:4',
        'base_amount' => 'decimal:4',
        'fx_snapshot' => 'array',
        'received_at' => 'datetime',
    ];

    /**
     * Scope a query to only include verified payments.
     */
    public function scopeVerified(Builder $query): Builder
    {
        return $query->where('status', PaymentStatus::Verified->value);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function method(): BelongsTo
    {
        return $this->belongsTo(PaymentMethod::class, 'method_id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(PaymentReview::class);
    }

    public function evidence(): HasMany
    {
        return $this->hasMany(PaymentEvidence::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }
}
