<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Media extends Model
{
    protected $table = 'media';

    protected $fillable = [
        'disk',
        'path',
        'mime',
        'size',
        'width',
        'height',
        'alt_text',
        'alt_text_ar',
        'visibility',
        'uploaded_by',
    ];

    protected $casts = [
        'size' => 'integer',
        'width' => 'integer',
        'height' => 'integer',
    ];

    public function uploadedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function packageMedia(): HasMany
    {
        return $this->hasMany(PackageMedia::class);
    }

    public function paymentEvidence(): HasMany
    {
        return $this->hasMany(PaymentEvidence::class);
    }

    public function serviceOrderDocuments(): HasMany
    {
        return $this->hasMany(ServiceOrderDocument::class);
    }

    public function hotelConfirmations(): HasMany
    {
        return $this->hasMany(HotelConfirmation::class, 'voucher_media_id');
    }
}
