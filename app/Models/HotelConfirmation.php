<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HotelConfirmation extends Model
{
    protected $fillable = [
        'booking_item_id',
        'supplier_id',
        'hotel_offer_id',
        'confirmation_reference',
        'voucher_media_id',
        'status',
    ];

    public function bookingItem(): BelongsTo
    {
        return $this->belongsTo(BookingItem::class);
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function offer(): BelongsTo
    {
        return $this->belongsTo(HotelOffer::class, 'hotel_offer_id');
    }

    public function hotelOffer(): BelongsTo
    {
        return $this->belongsTo(HotelOffer::class, 'hotel_offer_id');
    }

    public function voucherMedia(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'voucher_media_id');
    }
}
