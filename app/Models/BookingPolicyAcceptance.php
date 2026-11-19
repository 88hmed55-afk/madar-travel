<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingPolicyAcceptance extends Model
{
    protected $fillable = [
        'booking_id',
        'policy_id',
        'version_snapshot',
        'accepted_by',
        'accepted_at',
        'ip_address',
    ];

    protected $casts = [
        'version_snapshot' => 'integer',
        'accepted_at' => 'datetime',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function policy(): BelongsTo
    {
        return $this->belongsTo(CancellationPolicy::class, 'policy_id');
    }
}
