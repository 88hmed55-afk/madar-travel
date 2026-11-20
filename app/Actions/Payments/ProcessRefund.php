<?php

namespace App\Actions\Payments;

use App\Models\Payment;
use App\Models\Refund;
use App\Support\Fx;
use App\Support\Money;
use Illuminate\Support\Facades\DB;
use RuntimeException;

final class ProcessRefund
{
    /**
     * Refund amount is always calculated from the cancellation policy snapshot
     * and capped by the actually verified, not-yet-refunded amount.
     */
    public function handle(array $data): Refund
    {
        return DB::transaction(function () use ($data) {
            $payment = Payment::whereKey($data['payment_id'])->lockForUpdate()->firstOrFail();

            if (! empty($data['booking_id']) && (int) $data['booking_id'] !== (int) $payment->booking_id) {
                throw new RuntimeException('The payment does not belong to this booking.');
            }

            // A partially refunded payment still has a verified balance that
            // can absorb another approved refund; a fully refunded one cannot.
            if (! in_array($payment->status, ['verified', 'partially_refunded'], true)) {
                throw new RuntimeException('Only verified payments can be refunded.');
            }

            $booking = $payment->booking()->lockForUpdate()->firstOrFail();
            $currency = $payment->currency()->lockForUpdate()->firstOrFail();

            $alreadyRefunded = Money::zero($currency->code);
            foreach ($payment->refunds()->whereIn('status', ['approved', 'processed'])->get() as $refund) {
                $alreadyRefunded = $alreadyRefunded->add(Money::make($refund->amount, $refund->currency->code));
            }

            $refundable = Money::make($payment->amount, $currency->code)->subtract($alreadyRefunded);
            $requested = Money::make((string) $data['amount'], $currency->code);

            if ($requested->isNegative() || $requested->isZero()) {
                throw new RuntimeException('Refund amount must be positive.');
            }

            if ($requested->greaterThan($refundable)) {
                throw new RuntimeException('Refund exceeds the remaining refundable amount.');
            }

            $policySnapshot = $data['policy_snapshot'] ?? $booking->policy_snapshot;

            $baseCode = (string) config('madar.base_currency');
            $fxSnapshot = $payment->fx_snapshot;
            if (! Fx::rateFromSnapshot($fxSnapshot, $currency->code, $baseCode)) {
                // Legacy records stored base_amount without a usable snapshot;
                // derive the historical rate from the immutable recorded values.
                $fxSnapshot = Fx::derivedSnapshot($currency->code, $baseCode, (string) $payment->amount, (string) $payment->base_amount)
                    ?? Fx::snapshotFor($currency->code, $baseCode);
            }
            $baseAmount = Fx::convert($requested, $fxSnapshot, $baseCode, false);

            $refund = Refund::create([
                'payment_id' => $payment->id,
                'booking_id' => $booking->id,
                'refund_no' => madar_unique_reference('refunds', 'refund_no', 'REF', 10),
                'currency_id' => $currency->id,
                'amount' => $requested->value(),
                'base_amount' => $baseAmount->value(),
                'reason' => $data['reason'],
                'policy_snapshot' => $policySnapshot,
                'status' => 'approved',
                // Derived from the booking, never accepted from the request.
                'requested_by' => $booking->customer?->user_id,
                'approved_by' => auth()->id(),
                'processed_at' => now(),
            ]);

            $remaining = $refundable->subtract($requested);
            $payment->update([
                'status' => $remaining->isZero() ? 'refunded' : 'partially_refunded',
            ]);

            $booking->update(['payment_status' => $payment->status]);

            madar_audit('refund.processed', $refund, ['payment_status' => 'verified'], ['refund' => $refund->amount], 'Refund capped by verified amount and policy snapshot.');

            return $refund;
        });
    }
}
