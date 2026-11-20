<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DestinationTranslation extends Model
{
    protected $fillable = [
        'destination_id',
        'locale',
        'slug',
        'title',
        'summary',
        'body',
        'best_time',
        'seo_title',
        'seo_description',
    ];

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }
}
