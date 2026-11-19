<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Supplier extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'name_ar',
        'code',
        'supplier_type',
        'status',
        'country_id',
        'terms',
        'credentials_reference',
    ];

    /**
     * Scope a query to only include active suppliers.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function contacts(): HasMany
    {
        return $this->hasMany(SupplierContact::class);
    }

    public function services(): HasMany
    {
        return $this->hasMany(SupplierService::class);
    }

    public function supplierServices(): HasMany
    {
        return $this->hasMany(SupplierService::class);
    }

    public function requests(): HasMany
    {
        return $this->hasMany(SupplierRequest::class);
    }

    public function flightOffers(): HasMany
    {
        return $this->hasMany(FlightOffer::class);
    }

    public function hotelOffers(): HasMany
    {
        return $this->hasMany(HotelOffer::class);
    }

    public function hotelConfirmations(): HasMany
    {
        return $this->hasMany(HotelConfirmation::class);
    }

    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }
}
