<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanySetting extends Model
{
    protected $fillable = [
        'company_name',
        'company_name_ar',
        'legal_name',
        'base_currency_id',
        'locale',
        'timezone',
        'booking_prefix',
        'phone',
        'email',
        'address',
        'tax_registration',
        'working_hours',
    ];

    public function baseCurrency(): BelongsTo
    {
        return $this->belongsTo(Currency::class, 'base_currency_id');
    }
}
