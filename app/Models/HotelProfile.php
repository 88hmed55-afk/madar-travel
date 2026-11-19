<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Schema;

class HotelProfile extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'name_ar',
        'city_id',
        'country_id',
        'cover_media_id',
        'currency_id',
        'rating',
        'amenities',
        'description',
        'description_ar',
        'price_from',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'rating' => 'integer',
        'amenities' => 'array',
        'price_from' => 'decimal:4',
        'sort_order' => 'integer',
    ];

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function coverMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'cover_media_id');
    }

    public function currency(): BelongsTo
    {
        return $this->belongsTo(Currency::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(HotelProfileTranslation::class, 'hotel_profile_id');
    }

    /**
     * The matching demo offer. If a dedicated column was added by another
     * deployment it wins; otherwise offers are linked by exact property name.
     */
    public function offer(): HasOne
    {
        if (Schema::hasColumn('hotel_offers', 'hotel_profile_id')) {
            return $this->hasOne(HotelOffer::class, 'hotel_profile_id');
        }

        return $this->hasOne(HotelOffer::class, 'property_name', 'name');
    }

    public function offers(): HasMany
    {
        return $this->hasMany(HotelOffer::class, 'property_name', 'name');
    }
}
