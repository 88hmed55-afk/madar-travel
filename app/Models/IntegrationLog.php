<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationLog extends Model
{
    protected $fillable = [
        'integration_account_id',
        'operation',
        'correlation_id',
        'status',
        'redacted_request',
        'redacted_response',
        'duration_ms',
    ];

    protected $casts = [
        'redacted_request' => 'array',
        'redacted_response' => 'array',
        'duration_ms' => 'integer',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(IntegrationAccount::class, 'integration_account_id');
    }

    public function integrationAccount(): BelongsTo
    {
        return $this->belongsTo(IntegrationAccount::class, 'integration_account_id');
    }
}
