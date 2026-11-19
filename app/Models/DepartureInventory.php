<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartureInventory extends Model
{
    protected $table = 'departure_inventory';

    protected $fillable = [
        'departure_id',
        'inventory_key',
        'total_capacity',
        'held_count',
        'confirmed_count',
        'version',
    ];

    protected $casts = [
        'total_capacity' => 'integer',
        'held_count' => 'integer',
        'confirmed_count' => 'integer',
        'version' => 'integer',
    ];

    public function departure(): BelongsTo
    {
        return $this->belongsTo(Departure::class);
    }
}
