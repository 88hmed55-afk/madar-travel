<?php

namespace Tests\Feature;

use App\Actions\Payments\ProcessRefund;
use App\Models\Payment;
use App\Models\Refund;
use RuntimeException;
use Tests\TestCase;

final class RefundTest extends TestCase
{
    public function test_refund_is_capped_by_verified_amount_and_keeps_policy_snapshot(): void
    {
        $booking = $this->makeBooking(null, [
            'status' => 'confirmed',
            'payment_status' => 'verified',
            'policy_snapshot' => ['rules' => [['days_before' => 7, 'refund_percent' => 100]]],
        ]);
        $payment = $this->makePayment($booking, '1000.00');
        $policy = ['rules' => [['days_before' => 7, 'refund_percent' => 100]], 'version' => 3];

        $first = app(ProcessRefund::class)->handle([
            'payment_id' => $payment->id,
            'amount' => '400.00',
            'reason' => 'Customer cancellation',
            'policy_snapshot' => $policy,
        ]);

        $this->assertSame('400.0000', $first->amount);
        $this->assertSame($policy, $first->policy_snapshot);
        $this->assertSame('partially_refunded', $payment->fresh()->status);
        $this->assertSame('partially_refunded', $booking->fresh()->payment_status);
        $this->assertDatabaseHas('activity_logs', ['action' => 'refund.processed']);

        $second = app(ProcessRefund::class)->handle([
            'payment_id' => $payment->id,
            'amount' => '600.00',
            'reason' => 'Remaining balance',
            'policy_snapshot' => $policy,
        ]);

        $this->assertSame('refunded', $payment->fresh()->status);
        $this->assertSame('refunded', $booking->fresh()->payment_status);
        $this->assertSame(2, Refund::where('payment_id', $payment->id)->count());
        $this->assertSame('600.0000', $second->amount);
    }

    public function test_zero_negative_and_over_refunds_are_rejected(): void
    {
        $booking = $this->makeBooking(null, ['status' => 'confirmed', 'payment_status' => 'verified']);
        $payment = $this->makePayment($booking, '100.00');
        $action = app(ProcessRefund::class);

        foreach (['0', '-1.00', '100.01'] as $amount) {
            try {
                $action->handle([
                    'payment_id' => $payment->id,
                    'amount' => $amount,
                    'reason' => 'Invalid refund attempt',
                ]);
                $this->fail("Refund amount {$amount} must be rejected.");
            } catch (RuntimeException $exception) {
                $this->assertNotEmpty($exception->getMessage());
            }
        }

        $this->assertSame(0, Refund::count());
        $this->assertSame('verified', $payment->fresh()->status);
        $this->assertSame('verified', $booking->fresh()->payment_status);
    }

    public function test_only_verified_payments_can_be_refunded(): void
    {
        $booking = $this->makeBooking();
        $payment = $this->makePayment($booking, '100.00', 'submitted');

        try {
            app(ProcessRefund::class)->handle([
                'payment_id' => $payment->id,
                'amount' => '50.00',
                'reason' => 'Not verified yet',
            ]);
            $this->fail('A submitted payment must not be refundable.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Only verified payments', $exception->getMessage());
        }

        $this->assertSame(0, Refund::count());
    }

    private function makePayment($booking, string $amount, string $status = 'verified'): Payment
    {
        return Payment::create([
            'booking_id' => $booking->id,
            'payment_no' => madar_unique_reference('payments', 'payment_no', 'PAY', 10),
            'method_id' => $this->paymentMethod()->id,
            'currency_id' => $booking->currency_id,
            'amount' => $amount,
            'base_amount' => $amount,
            'status' => $status,
            'received_at' => now(),
        ]);
    }
}
