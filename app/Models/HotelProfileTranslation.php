<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelProfileTranslation extends Model
{
    protected $fillable = [
        'hotel_profile_id',
        'locale',
        'name',
        'slug',
        'summary',
        'body',
    ];

    public function hotelProfile(): BelongsTo
    {
        return $this->belongsTo(HotelProfile::class, 'hotel_profile_id');
    }
}
