<?php

namespace Tests\Feature;

use App\Actions\Payments\ReviewPayment;
use App\Actions\Payments\SubmitPaymentEvidence;
use App\Domain\Inventory\SeatAllocator;
use App\Models\Payment;
use App\Models\PaymentReview;
use App\Models\SeatAllocation;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Tests\TestCase;

final class PaymentTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('private');
    }

    public function test_submitting_evidence_stores_private_media_without_verifying_payment(): void
    {
        $booking = $this->makeBooking(null, ['status' => 'awaiting_payment']);

        $result = app(SubmitPaymentEvidence::class)->handle([
            'booking_id' => $booking->id,
            'payment_method_id' => $this->paymentMethod()->id,
            'amount' => '1000.00',
        ], $this->evidenceFile());

        $submission = $result['result'];
        $payment = $submission['payment'];
        $media = $submission['media'];

        $this->assertSame('submitted', $payment->status);
        $this->assertSame('private', $media->disk);
        $this->assertSame('private', $media->visibility);
        Storage::disk('private')->assertExists($media->path);
        $this->assertDatabaseHas('payment_evidence', ['payment_id' => $payment->id, 'media_id' => $media->id]);
        $this->assertSame(0, PaymentReview::count());
        $this->assertSame('under_review', $booking->fresh()->payment_status);
        $this->assertSame('payment_review', $booking->fresh()->status);
        $this->assertDatabaseHas('activity_logs', ['action' => 'payment.evidence_submitted']);
    }

    public function test_submitting_evidence_rejects_unsupported_files(): void
    {
        $booking = $this->makeBooking(null, ['status' => 'awaiting_payment']);
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('malware.exe', 'not-an-image');

        try {
            app(SubmitPaymentEvidence::class)->handle([
                'booking_id' => $booking->id,
                'payment_method_id' => $this->paymentMethod()->id,
                'amount' => '10.00',
            ], $file);
            $this->fail('Unsupported evidence must be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Unsupported evidence file type', $exception->getMessage());
        }

        $this->assertSame(0, Payment::count());
    }

    public function test_full_payment_approval_confirms_booking_and_converts_holds(): void
    {
        $departure = $this->makeDeparture(5);
        $booking = $this->makeBooking(null, ['status' => 'payment_review', 'payment_status' => 'under_review']);
        $hold = app(SeatAllocator::class)->allocate($departure->id, 2, $booking->id);
        $payment = $this->makePayment($booking, '1000.00');

        $reviewed = app(ReviewPayment::class)->handle($payment->id, 'approve', 'Receipt matched');

        $this->assertSame('verified', $reviewed->status);
        $this->assertDatabaseHas('payment_reviews', ['payment_id' => $payment->id, 'decision' => 'approve']);
        $this->assertSame('confirmed', $booking->fresh()->status);
        $this->assertSame('verified', $booking->fresh()->payment_status);
        $this->assertSame('confirmed', $hold->fresh()->status);
        $this->assertSame(0, \App\Models\DepartureInventory::where('departure_id', $departure->id)->value('held_count'));
        $this->assertSame(2, \App\Models\DepartureInventory::where('departure_id', $departure->id)->value('confirmed_count'));
    }

    public function test_partial_payment_does_not_confirm_booking_or_convert_holds(): void
    {
        $departure = $this->makeDeparture(5);
        $booking = $this->makeBooking(null, ['status' => 'payment_review', 'payment_status' => 'under_review']);
        $hold = app(SeatAllocator::class)->allocate($departure->id, 2, $booking->id);
        $payment = $this->makePayment($booking, '400.00');

        $reviewed = app(ReviewPayment::class)->handle($payment->id, 'approve');

        $this->assertSame('verified', $reviewed->status);
        $this->assertSame('partially_paid', $booking->fresh()->payment_status);
        $this->assertSame('payment_review', $booking->fresh()->status);
        $this->assertSame('held', $hold->fresh()->status);
    }

    public function test_reject_and_clarify_decisions_record_expected_states(): void
    {
        $booking = $this->makeBooking(null, ['status' => 'payment_review', 'payment_status' => 'under_review']);

        $rejected = app(ReviewPayment::class)->handle($this->makePayment($booking, '1000.00')->id, 'reject', 'Wrong receipt');
        $this->assertSame('rejected', $rejected->status);
        $this->assertSame('failed', $booking->fresh()->payment_status);
        $this->assertDatabaseHas('payment_reviews', ['payment_id' => $rejected->id, 'decision' => 'reject', 'reason' => 'Wrong receipt']);

        $clarified = app(ReviewPayment::class)->handle($this->makePayment($booking, '1000.00')->id, 'clarify');
        $this->assertSame('under_review', $clarified->status);
        $this->assertSame('under_review', $booking->fresh()->payment_status);
    }

    public function test_settled_payment_cannot_be_silently_reviewed_again(): void
    {
        $booking = $this->makeBooking(null, ['status' => 'confirmed', 'payment_status' => 'verified']);
        $payment = $this->makePayment($booking, '1000.00', 'verified');

        try {
            app(ReviewPayment::class)->handle($payment->id, 'reject');
            $this->fail('A settled payment must not be re-reviewed.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('settled payment', $exception->getMessage());
        }

        $this->assertSame('verified', $payment->fresh()->status);
        $this->assertSame(0, PaymentReview::count());
    }

    private function makePayment($booking, string $amount, string $status = 'submitted'): Payment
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
