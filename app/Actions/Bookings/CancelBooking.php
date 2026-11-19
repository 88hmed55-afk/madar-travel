<?php

namespace App\Actions\Bookings;

use App\Domain\Inventory\SeatAllocator;
use App\Models\Booking;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class CancelBooking
{
    public function __construct(
        private readonly SeatAllocator $seats,
        private readonly NotificationService $notifications
    ) {}

    /**
     * @return array{booking: Booking, refund_percent: float|null}
     */
    public function handle(int $bookingId, string $reason): array
    {
        return DB::transaction(function () use ($bookingId, $reason) {
            $booking = Booking::whereKey($bookingId)->lockForUpdate()->firstOrFail();

            if (in_array($booking->status, ['cancelled', 'completed', 'rejected'], true)) {
                throw new RuntimeException('This booking can no longer be cancelled.');
            }

            $snapshot = $booking->policy_snapshot;
            $refundPercent = null;

            if (is_array($snapshot) && isset($snapshot['rules']) && is_array($snapshot['rules'])) {
                $departureItem = $booking->items()->where('item_type', 'departure')->first();
                $startsAt = $departureItem
                    ? \Illuminate\Support\Facades\DB::table('departures')->where('id', $departureItem->item_ref)->value('starts_at')
                    : null;
                $daysBefore = $startsAt ? now()->diffInDays(\Illuminate\Support\Carbon::parse($startsAt), false) : 999;

                $matching = collect($snapshot['rules'])
                    ->filter(fn ($rule) => $daysBefore >= (int) ($rule['days_before'] ?? 0))
                    ->sortByDesc('days_before')
                    ->first();

                $refundPercent = $matching['refund_percent'] ?? null;
            }

            $before = $booking->status;
            $booking->update(['status' => 'cancelled']);
            $booking->addStatus('cancelled', $reason);

            foreach ($booking->seatAllocations()->whereIn('status', ['held', 'confirmed'])->get() as $allocation) {
                $this->seats->release($allocation->id, 'Booking cancelled: '.$reason, auth()->id());
            }

            madar_audit('booking.cancelled', $booking, ['status' => $before], ['status' => 'cancelled', 'reason' => $reason], 'Cancellation recorded; refund requires a separate approved action.');

            if ($booking->customer?->user_id) {
                $this->notifications->notifyUser($booking->customer->user_id, 'booking.cancelled', [
                    'reference' => $booking->booking_no,
                    'reason' => $reason,
                ], route('customer.bookings.show', $booking));
            }

            return ['booking' => $booking->refresh(), 'refund_percent' => $refundPercent];
        });
    }
}
