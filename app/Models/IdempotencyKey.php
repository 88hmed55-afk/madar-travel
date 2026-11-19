<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdempotencyKey extends Model
{
    protected $fillable = [
        'scope',
        'idempotency_key',
        'response_reference',
        'result_snapshot',
        'expires_at',
    ];

    protected $casts = [
        'result_snapshot' => 'array',
        'expires_at' => 'datetime',
    ];
}
