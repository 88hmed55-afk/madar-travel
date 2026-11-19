<?php

namespace App\Models;

use App\Enums\ContentStatus;
use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TravelPackage extends Model
{
    use HasLocalizedFields, SoftDeletes;

    protected $fillable = [
        'code',
        'destination_id',
        'cancellation_policy_id',
        'status',
        'duration_days',
        'duration_nights',
        'service_type',
        'meeting_point',
        'is_featured',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'duration_days' => 'integer',
        'duration_nights' => 'integer',
        'is_featured' => 'boolean',
    ];

    /**
     * Scope a query to only include published travel packages.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', ContentStatus::Published->value);
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function cancellationPolicy(): BelongsTo
    {
        return $this->belongsTo(CancellationPolicy::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PackageTranslation::class, 'package_id');
    }

    public function itineraryDays(): HasMany
    {
        return $this->hasMany(PackageItineraryDay::class, 'package_id');
    }

    public function itinerary(): HasMany
    {
        return $this->hasMany(PackageItineraryDay::class, 'package_id');
    }

    public function features(): HasMany
    {
        return $this->hasMany(PackageFeature::class, 'package_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(PackageMedia::class, 'package_id');
    }

    public function departures(): HasMany
    {
        return $this->hasMany(Departure::class, 'package_id');
    }
}
