<?php

namespace App\Actions\Payments;

use App\Domain\Inventory\SeatAllocator;
use App\Models\Payment;
use App\Services\NotificationService;
use App\Support\Fx;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class ReviewPayment
{
    public function __construct(
        private readonly SeatAllocator $seats,
        private readonly NotificationService $notifications
    ) {}

    public function handle(int $paymentId, string $decision, ?string $reason = null): Payment
    {
        if (! in_array($decision, ['approve', 'reject', 'clarify'], true)) {
            throw new RuntimeException('Invalid review decision.');
        }

        return DB::transaction(function () use ($paymentId, $decision, $reason) {
            $payment = Payment::whereKey($paymentId)->lockForUpdate()->firstOrFail();

            if (in_array($payment->status, ['verified', 'refunded', 'partially_refunded'], true)) {
                throw new RuntimeException('A settled payment cannot be silently modified. Use a documented adjustment instead.');
            }

            $payment->update(['status' => match ($decision) {
                'approve' => 'verified',
                'reject' => 'rejected',
                'clarify' => 'under_review',
            }]);

            $payment->reviews()->create([
                'reviewer_id' => auth()->id(),
                'decision' => $decision,
                'reason' => $reason,
                'reviewed_at' => now(),
            ]);

            $booking = $payment->booking()->lockForUpdate()->firstOrFail();

            if ($decision === 'approve') {
                $verified = Money::zero($booking->currency->code);
                foreach ($booking->payments()->where('status', 'verified')->with('currency')->get() as $item) {
                    $snapshot = $item->fx_snapshot;
                    if (! Fx::rateFromSnapshot($snapshot, $item->currency->code, $booking->currency->code)) {
                        $snapshot = Fx::derivedSnapshot(
                            $item->currency->code,
                            $booking->currency->code,
                            (string) $item->amount,
                            (string) $item->base_amount
                        );
                    }
                    $verified = $verified->add(Fx::convert(
                        Money::make($item->amount, $item->currency->code),
                        $snapshot,
                        $booking->currency->code,
                        true
                    ));
                }

                $total = Money::make($booking->total, $booking->currency->code);
                $comparison = bccomp($verified->value(), $total->value(), 4);
                $paymentStatus = match (true) {
                    $comparison > 0 => 'overpaid',
                    $comparison === 0 => 'verified',
                    default => 'partially_paid',
                };
                $booking->update(['payment_status' => $paymentStatus]);

                if ($paymentStatus === 'verified' && ! in_array($booking->status, ['confirmed', 'in_progress', 'completed'], true)) {
                    $booking->update(['status' => 'confirmed']);
                    $booking->addStatus('confirmed', 'Full payment verified; seats confirmed');

                    foreach ($booking->seatAllocations()->where('status', 'held')->get() as $allocation) {
                        $this->seats->confirm($allocation->id, auth()->id());
                    }
                }

                madar_audit('payment.verified', $payment, ['status' => 'submitted'], ['status' => 'verified'], 'Finance approved payment '.$payment->payment_no);
            } else {
                $booking->update(['payment_status' => $decision === 'reject' ? 'failed' : 'under_review']);
                madar_audit('payment.reviewed', $payment, null, ['decision' => $decision, 'reason' => $reason], 'Payment review decision recorded.');
            }

            if ($booking->customer?->user_id) {
                $this->notifications->notifyUser($booking->customer->user_id, 'payment.'.$decision, [
                    'reference' => $booking->booking_no,
                    'payment' => $payment->payment_no,
                ], route('customer.bookings.show', $booking));
            }

            return $payment->refresh();
        });
    }
}
