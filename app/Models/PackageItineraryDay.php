<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageItineraryDay extends Model
{
    protected $fillable = [
        'package_id',
        'day_no',
        'title',
        'title_ar',
        'description',
        'description_ar',
        'meals',
        'accommodation',
    ];

    protected $casts = [
        'day_no' => 'integer',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'package_id');
    }
}
