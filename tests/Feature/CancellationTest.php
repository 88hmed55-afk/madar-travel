<?php

namespace Tests\Feature;

use App\Actions\Bookings\CancelBooking;
use App\Domain\Inventory\SeatAllocator;
use App\Models\BookingStatusHistory;
use App\Models\Refund;
use App\Models\SeatAllocation;
use RuntimeException;
use Tests\TestCase;

final class CancellationTest extends TestCase
{
    public function test_cancelling_releases_seats_and_records_audit_without_issuing_a_refund(): void
    {
        $departure = $this->makeDeparture(5);
        $customer = $this->makeCustomer();
        $booking = $this->makeBooking($customer, [
            'status' => 'confirmed',
            'payment_status' => 'verified',
            'policy_snapshot' => ['rules' => [['days_before' => 0, 'refund_percent' => 100]]],
        ]);
        $hold = app(SeatAllocator::class)->allocate($departure->id, 2, $booking->id);

        $result = app(CancelBooking::class)->handle($booking->id, 'Customer requested cancellation');

        $this->assertSame('cancelled', $result['booking']->status);
        $this->assertSame(100, $result['refund_percent']);
        $this->assertSame('released', $hold->fresh()->status);
        $this->assertSame(5, SeatAllocator::available($departure->id));
        $this->assertDatabaseHas('booking_status_history', [
            'booking_id' => $booking->id,
            'to_status' => 'cancelled',
            'reason' => 'Customer requested cancellation',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'booking.cancelled',
            'subject_type' => $booking->getMorphClass(),
            'subject_id' => $booking->id,
        ]);
        $this->assertSame(0, Refund::count());
        $this->assertSame(1, BookingStatusHistory::where('booking_id', $booking->id)->count());
        $this->assertSame(1, SeatAllocation::where('booking_id', $booking->id)->count());
    }

    public function test_a_cancelled_booking_cannot_be_cancelled_again(): void
    {
        $booking = $this->makeBooking(null, ['status' => 'cancelled']);

        try {
            app(CancelBooking::class)->handle($booking->id, 'Duplicate request');
            $this->fail('A cancelled booking must not be cancelled twice.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('can no longer be cancelled', $exception->getMessage());
        }

        $this->assertSame(0, \App\Models\ActivityLog::where('action', 'booking.cancelled')->count());
    }
}
