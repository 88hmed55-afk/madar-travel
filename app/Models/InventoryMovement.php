<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InventoryMovement extends Model
{
    protected $fillable = [
        'departure_id',
        'allocation_id',
        'movement_type',
        'quantity',
        'actor_id',
        'reason',
    ];

    protected $casts = [
        'quantity' => 'integer',
    ];

    public function departure(): BelongsTo
    {
        return $this->belongsTo(Departure::class);
    }

    public function allocation(): BelongsTo
    {
        return $this->belongsTo(SeatAllocation::class, 'allocation_id');
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }
}
