<?php

namespace Tests\Feature;

use App\Actions\Quotes\AcceptQuote;
use App\Actions\Quotes\IssueQuote;
use App\Domain\Inventory\SeatAllocator;
use App\Models\DeparturePrice;
use App\Models\Quote;
use App\Models\SeatAllocation;
use RuntimeException;
use Tests\TestCase;

final class QuoteTest extends TestCase
{
    public function test_issue_quote_calculates_decimal_totals_and_records_a_server_side_fx_snapshot(): void
    {
        $booking = $this->makeBooking();

        $quote = app(IssueQuote::class)->handle([
            'booking_id' => $booking->id,
            'currency_code' => 'USD',
            'items' => [[
                'description' => 'Airport transfer',
                'qty' => 3,
                'unit_price' => '10.10',
                'tax' => '1.01',
                'discount' => '0.05',
            ]],
            'fees' => '2.02',
            'discount' => '0.03',
            // Browser-supplied totals/rates must be ignored.
            'total' => '1.00',
            'fx_rate' => '1.2345',
            'fx_source' => 'company_setting',
            'valid_hours' => 24,
        ]);

        $this->assertSame('30.3000', $quote->subtotal);
        $this->assertSame('1.0100', $quote->taxes);
        $this->assertSame('2.0200', $quote->fees);
        $this->assertSame('0.0800', $quote->discount);
        $this->assertSame('33.2500', $quote->total);
        $this->assertNotSame('1.0000', $quote->total);
        $this->assertSame('30.3000', $quote->items()->first()->total);

        $this->assertSame([
            'from' => 'USD',
            'to' => 'YER',
            'rate' => '250.00000000',
            'source' => 'local_demo_reference',
        ], array_intersect_key($quote->fx_snapshot, array_flip(['from', 'to', 'rate', 'source'])));
        $this->assertArrayHasKey('recorded_at', $quote->fx_snapshot);
        $this->assertSame('draft', $quote->status);
        $this->assertSame(1, $quote->version);
    }

    public function test_issuing_a_new_quote_supersedes_the_previous_sent_quote(): void
    {
        $booking = $this->makeBooking();
        $action = app(IssueQuote::class);
        $data = [
            'booking_id' => $booking->id,
            'currency_code' => 'USD',
            'items' => [[
                'description' => 'Visa service',
                'qty' => 1,
                'unit_price' => '50.00',
            ]],
        ];

        $first = $action->handle($data);
        $first->update(['status' => 'sent']);
        $second = $action->handle($data);

        $this->assertSame('superseded', $first->fresh()->status);
        $this->assertSame('draft', $second->status);
        $this->assertSame(2, $second->version);
        $this->assertSame(0, Quote::where('booking_id', $booking->id)->where('status', 'sent')->count());
    }

    public function test_expired_quote_is_rejected_and_holds_no_seats(): void
    {
        $departure = $this->makeDeparture(5);
        DeparturePrice::create([
            'departure_id' => $departure->id,
            'currency_id' => \App\Models\Currency::where('code', 'YER')->value('id'),
            'passenger_type' => 'adult',
            'price' => '100.0000',
            'is_active' => true,
        ]);
        $booking = $this->makeBooking();

        $quote = app(IssueQuote::class)->handle([
            'booking_id' => $booking->id,
            'currency_code' => 'YER',
            'departure_id' => $departure->id,
            'travelers' => 2,
        ]);
        $quote->update(['status' => 'sent', 'expires_at' => now()->subMinute()]);

        try {
            app(AcceptQuote::class)->handle($quote->id);
            $this->fail('An expired quote must not be accepted.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('expired', $exception->getMessage());
        }

        $this->assertSame(0, SeatAllocation::count());
        $this->assertSame('awaiting_payment', $booking->fresh()->status);
    }

    public function test_accepting_a_quote_holds_seats_and_moves_booking_to_awaiting_payment(): void
    {
        $departure = $this->makeDeparture(5);
        DeparturePrice::create([
            'departure_id' => $departure->id,
            'currency_id' => \App\Models\Currency::where('code', 'YER')->value('id'),
            'passenger_type' => 'adult',
            'price' => '100.0000',
            'is_active' => true,
        ]);
        $booking = $this->makeBooking(null, ['status' => 'quote_sent']);

        $quote = app(IssueQuote::class)->handle([
            'booking_id' => $booking->id,
            'currency_code' => 'YER',
            'departure_id' => $departure->id,
            'travelers' => 2,
        ]);
        $quote->update(['status' => 'sent']);

        $accepted = app(AcceptQuote::class)->handle($quote->id, 'accept-quote-key-01');

        $this->assertSame('accepted', $accepted->status);
        $this->assertSame('awaiting_payment', $booking->fresh()->status);
        $this->assertDatabaseHas('booking_status_history', [
            'booking_id' => $booking->id,
            'to_status' => 'awaiting_payment',
        ]);

        $allocation = SeatAllocation::firstOrFail();
        $this->assertSame('held', $allocation->status);
        $this->assertSame(2, $allocation->quantity);
        $this->assertSame(2, \App\Models\DepartureInventory::where('departure_id', $departure->id)->value('held_count'));
    }
}
