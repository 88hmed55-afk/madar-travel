<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageTranslation extends Model
{
    protected $fillable = [
        'package_id',
        'locale',
        'title',
        'slug',
        'summary',
        'description',
        'seo_title',
        'seo_description',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(TravelPackage::class, 'package_id');
    }
}
