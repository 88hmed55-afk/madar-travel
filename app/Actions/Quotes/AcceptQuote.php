<?php

namespace App\Actions\Quotes;

use App\Domain\Inventory\SeatAllocator;
use App\Models\Quote;
use App\Services\NotificationService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class AcceptQuote
{
    public function __construct(
        private readonly SeatAllocator $seats,
        private readonly NotificationService $notifications
    ) {}

    public function handle(int $quoteId, ?string $idempotencyKey = null): Quote
    {
        return DB::transaction(function () use ($quoteId, $idempotencyKey) {
            $quote = Quote::whereKey($quoteId)->lockForUpdate()->firstOrFail();

            if (! in_array($quote->status, ['sent', 'draft'], true)) {
                throw new RuntimeException('Only an open quote can be accepted.');
            }

            if ($quote->expires_at && $quote->expires_at->isPast()) {
                $quote->update(['status' => 'expired']);
                throw new RuntimeException('This quote has expired and must be reissued.');
            }

            $booking = $quote->booking()->lockForUpdate()->firstOrFail();

            if (! $booking->canAcceptQuote()) {
                throw new RuntimeException('The booking is not in a state that accepts quotes.');
            }

            $quote->update(['status' => 'accepted']);
            $booking->update(['status' => 'awaiting_payment']);
            $booking->addStatus('awaiting_payment', 'Quote '.$quote->quote_no.' accepted');

            $departureId = null;
            $quantity = 0;
            foreach ($quote->items as $item) {
                if (str_starts_with((string) $item->service_ref, 'departure:')) {
                    $departureId = (int) str_replace('departure:', '', $item->service_ref);
                    $quantity += (int) $item->qty;
                }
            }

            if ($departureId && $quantity > 0) {
                $this->seats->allocate(
                    departureId: $departureId,
                    quantity: $quantity,
                    bookingId: $booking->id,
                    status: 'held',
                    idempotencyKey: $idempotencyKey ? 'quote:'.$idempotencyKey : null,
                    actorId: auth()->id()
                );
            }

            madar_audit('quote.accepted', $quote, ['status' => 'sent'], ['status' => 'accepted'], 'Customer accepted quote '.$quote->quote_no);

            if ($booking->customer?->user_id) {
                $this->notifications->notifyUser($booking->customer->user_id, 'quote.accepted', [
                    'reference' => $booking->booking_no,
                    'quote' => $quote->quote_no,
                ], route('customer.bookings.show', $booking));
            }

            return $quote->refresh();
        });
    }
}
