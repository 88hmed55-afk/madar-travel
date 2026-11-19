<?php

namespace App\Models;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'booking_no',
        'booking_request_id',
        'customer_id',
        'branch_id',
        'currency_id',
        'cancellation_policy_id',
        'status',
        'payment_status',
        'supplier_status',
        'subtotal',
        'fees',
        'tax',
        'discount',
        'total',
        'base_total',
        'fx_snapshot',
        'policy_snapshot',
        'terms_snapshot',
        'assigned_to',
    ];

    protected $casts = [
        'subtotal' => 'decimal:4',
        'fees' => 'decimal:4',
        'tax' => 'decimal:4',
        'discount' => 'decimal:4',
        'total' => 'decimal:4',
        'base_total' => 'decimal:4',
        'fx_snapshot' => 'array',
        'policy_snapshot' => 'array',
    ];

    /**
     * Scope a query to bookings of a given branch.
     */
    public function scopeForBranch(Builder $query, ?int $branchId): Builder
    {
        if ($branchId === null) {
            return $query;
        }

        return $query->where('branch_id', $branchId);
    }

    /**
     * Scope a query to bookings owned by a given customer.
     */
    public function scopeOwnedBy(Builder $query, int $customerId): Builder
    {
        return $query->where('customer_id', $customerId);
    }

    public function bookingRequest(): BelongsTo
    {
        return $this->belongsTo(BookingRequest::class);
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(BookingRequest::class, 'booking_request_id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function cancellationPolicy(): BelongsTo
    {
        return $this->belongsTo(CancellationPolicy::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function items(): HasMany
    {
        return $this->hasMany(BookingItem::class);
    }

    public function bookingTravelers(): HasMany
    {
        return $this->hasMany(BookingTraveler::class);
    }

    public function travelers(): BelongsToMany
    {
        return $this->belongsToMany(
            Traveler::class,
            'booking_travelers',
            'booking_id',
            'traveler_id'
        );
    }

    public function statusHistory(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(BookingStatusHistory::class);
    }

    public function quotes(): HasMany
    {
        return $this->hasMany(Quote::class);
    }

    public function policyAcceptances(): HasMany
    {
        return $this->hasMany(BookingPolicyAcceptance::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(Refund::class);
    }

    public function financialAdjustments(): HasMany
    {
        return $this->hasMany(FinancialAdjustment::class);
    }

    public function seatAllocations(): HasMany
    {
        return $this->hasMany(SeatAllocation::class);
    }

    public function supplierRequests(): HasMany
    {
        return $this->hasMany(SupplierRequest::class);
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    public function flightSearchRequests(): HasMany
    {
        return $this->hasMany(FlightSearchRequest::class);
    }

    public function hotelSearchRequests(): HasMany
    {
        return $this->hasMany(HotelSearchRequest::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function couponRedemptions(): HasMany
    {
        return $this->hasMany(CouponRedemption::class);
    }

    public function latestQuote(): HasOne
    {
        return $this->hasOne(Quote::class)->latestOfMany('version');
    }

    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }

    /**
     * Determine whether the booking is confirmed.
     */
    public function isConfirmed(): bool
    {
        return $this->status === BookingStatus::Confirmed->value;
    }

    /**
     * Determine whether a quote may still be accepted for this booking.
     */
    public function canAcceptQuote(): bool
    {
        return in_array($this->status, [
            BookingStatus::QuoteSent->value,
            BookingStatus::AwaitingPayment->value,
        ], true);
    }

    /**
     * Get the refundable amount: verified payments minus refunds.
     */
    public function refundableTotal(): string
    {
        $verified = (string) ($this->payments()
            ->where('status', PaymentStatus::Verified->value)
            ->sum('amount') ?: '0');

        $refunded = (string) ($this->refunds()->sum('amount') ?: '0');

        return bcsub($verified, $refunded, 4);
    }

    /**
     * Record a status transition without saving the booking itself.
     */
    public function addStatus(string $newStatus, ?string $reason = null): void
    {
        $this->statusHistory()->create([
            'from_status' => $this->status,
            'to_status' => $newStatus,
            'reason' => $reason,
            'actor_id' => auth()->id(),
            'occurred_at' => now(),
        ]);
    }
}
