<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IntegrationAccount extends Model
{
    protected $fillable = [
        'provider',
        'purpose',
        'credentials_reference',
        'environment',
        'status',
    ];

    public function logs(): HasMany
    {
        return $this->hasMany(IntegrationLog::class);
    }
}
