<?php

namespace App\Actions\Bookings;

use App\Models\Booking;
use App\Models\BookingRequest;
use App\Models\Currency;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class ConvertRequestToBooking
{
    public function __construct(private readonly NotificationService $notifications) {}

    public function handle(int $requestId): Booking
    {
        return DB::transaction(function () use ($requestId) {
            $request = BookingRequest::whereKey($requestId)->lockForUpdate()->firstOrFail();

            if (in_array($request->status, ['converted', 'rejected', 'cancelled'], true)) {
                throw new RuntimeException('This request has already been resolved.');
            }

            if ($request->booking) {
                return $request->booking;
            }

            $currency = Currency::where('code', config('madar.base_currency'))->where('is_active', true)->firstOrFail();

            $booking = Booking::create([
                'booking_no' => madar_unique_reference('bookings', 'booking_no', config('madar.booking_prefix', 'MDR'), 12),
                'booking_request_id' => $request->id,
                'customer_id' => $request->customer_id,
                'branch_id' => $request->branch_id,
                'currency_id' => $currency->id,
                'status' => 'quote_pending',
                'payment_status' => 'initiated',
                'supplier_status' => 'not_required',
                'subtotal' => 0,
                'fees' => 0,
                'tax' => 0,
                'discount' => 0,
                'total' => 0,
                'base_total' => 0,
                'fx_snapshot' => ['base_currency' => $currency->code, 'rate' => '1', 'source' => 'company_setting'],
                'assigned_to' => $request->assigned_to ?: auth()->id(),
            ]);

            $booking->addStatus('quote_pending', 'Request converted; price is not set until an official quote is issued.');

            $request->update(['status' => 'converted']);

            madar_audit('booking.created_from_request', $booking, null, $booking->toArray(), 'Booking opened. Totals remain zero until a priced quote is issued.');

            if ($request->customer?->user_id) {
                $this->notifications->notifyUser(
                    $request->customer->user_id,
                    'booking.request_received',
                    ['reference' => $booking->booking_no],
                    route('customer.bookings.show', $booking)
                );
            }

            return $booking;
        });
    }
}
