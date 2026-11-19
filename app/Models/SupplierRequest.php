<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupplierRequest extends Model
{
    protected $fillable = [
        'supplier_id',
        'booking_id',
        'request_type',
        'status',
        'external_reference',
        'redacted_payload',
        'notes',
        'handled_by',
    ];

    protected $casts = [
        'redacted_payload' => 'array',
    ];

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }
}
