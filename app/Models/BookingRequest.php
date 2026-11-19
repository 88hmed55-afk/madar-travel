<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BookingRequest extends Model
{
    protected $fillable = [
        'public_reference',
        'customer_id',
        'branch_id',
        'service_type',
        'service_ref_id',
        'source',
        'status',
        'contact_snapshot',
        'notes',
        'idempotency_key',
        'assigned_to',
    ];

    protected $casts = [
        'contact_snapshot' => 'array',
    ];

    /**
     * Scope a query to requests of a given branch.
     */
    public function scopeForBranch(Builder $query, ?int $branchId): Builder
    {
        if ($branchId === null) {
            return $query;
        }

        return $query->where('branch_id', $branchId);
    }

    /**
     * Scope a query to requests owned by a given customer.
     */
    public function scopeOwnedBy(Builder $query, int $customerId): Builder
    {
        return $query->where('customer_id', $customerId);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function booking(): HasOne
    {
        return $this->hasOne(Booking::class);
    }

    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject');
    }
}
