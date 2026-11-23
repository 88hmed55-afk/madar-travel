<?php

namespace Tests\Feature;

use App\Actions\Bookings\CreateBookingRequest;
use App\Models\BookingRequest;
use App\Models\Customer;
use App\Models\DepartureInventory;
use App\Models\SeatAllocation;
use RuntimeException;
use Tests\TestCase;

final class BookingRequestTest extends TestCase
{
    /**
     * @return array<string, mixed>
     */
    private function payload(int $departureId, ?string $key = null): array
    {
        $data = [
            'contact_name' => 'Walk-in Traveler',
            'email' => 'walkin.request@example.test',
            'phone' => '+967700000002',
            'service_type' => 'package',
            'service_ref_id' => null,
            'departure_id' => $departureId,
            'travelers_count' => 3,
            'locale' => 'ar',
            'consent' => true,
            'notes' => 'Test fixture only',
        ];

        if ($key !== null) {
            $data['idempotency_key'] = $key;
        }

        return $data;
    }

    public function test_action_persists_request_without_deducting_any_seats(): void
    {
        $departure = $this->makeDeparture(6);

        $result = app(CreateBookingRequest::class)->handle($this->payload($departure->id));
        $request = $result['result'];

        $this->assertInstanceOf(BookingRequest::class, $request);
        $this->assertSame('new_request', $request->status);
        $this->assertDatabaseHas('booking_requests', [
            'id' => $request->id,
            'public_reference' => $request->public_reference,
            'status' => 'new_request',
        ]);
        $this->assertSame(3, $request->contact_snapshot['travelers']);
        $this->assertSame(0, (int) DepartureInventory::where('departure_id', $departure->id)->value('held_count'));
        $this->assertSame(0, (int) DepartureInventory::where('departure_id', $departure->id)->value('confirmed_count'));
        $this->assertSame(0, SeatAllocation::count());
        $this->assertDatabaseHas('activity_logs', ['action' => 'booking_request.created']);
    }

    public function test_idempotency_key_replays_the_same_request_without_duplicate_rows(): void
    {
        $departure = $this->makeDeparture(6);
        $key = 'booking-request-key-01';
        $action = app(CreateBookingRequest::class);

        $first = $action->handle($this->payload($departure->id, $key));
        $replay = $action->handle($this->payload($departure->id, $key));

        $this->assertTrue($first['created']);
        $this->assertFalse($replay['created']);
        $this->assertSame($first['reference'], $replay['reference']);
        $this->assertSame($first['result']->id, data_get($replay['result'], 'id'));
        $this->assertSame(1, BookingRequest::where('idempotency_key', $key)->count());
        $this->assertSame(1, Customer::where('email', 'walkin.request@example.test')->count());
    }

    public function test_invalid_idempotency_key_is_rejected(): void
    {
        $departure = $this->makeDeparture(6);

        try {
            app(CreateBookingRequest::class)->handle($this->payload($departure->id, 'short'));
            $this->fail('An invalid idempotency key must be rejected.');
        } catch (RuntimeException $exception) {
            $this->assertStringContainsString('Invalid idempotency key', $exception->getMessage());
        }

        $this->assertSame(0, BookingRequest::count());
    }

    public function test_review_step_carries_contact_details_from_the_query_string(): void
    {
        $response = $this->get($this->localRoute('booking.create', [
            'step' => 4,
            'service_type' => 'package',
            'service_ref_id' => 1,
            'departure_id' => 1,
            'travelers_count' => 2,
            'contact_name' => 'Step Four Traveler',
            'email' => 'step.four@example.test',
            'phone' => '+967700000009',
            'notes' => 'Carry me over',
        ]));

        $response->assertOk()
            ->assertSee('name="contact_name" value="Step Four Traveler"', false)
            ->assertSee('name="email" value="step.four@example.test"', false)
            ->assertSee('name="phone" value="+967700000009"', false)
            ->assertSee('name="notes" value="Carry me over"', false);
    }

    public function test_public_booking_route_creates_a_request_and_redirects_to_confirmation(): void
    {
        $departure = $this->makeDeparture(6);

        $response = $this->post($this->localRoute('booking.store'), [
            'service_type' => 'package',
            'service_ref_id' => $departure->package_id,
            'departure_id' => $departure->id,
            'travelers_count' => 2,
            'contact_name' => 'Route Traveler',
            'email' => 'route.traveler@example.test',
            'phone' => '+967700000003',
            'locale' => 'en',
            'consent' => '1',
        ])->assertRedirectContains('/booking/confirmation/');

        $reference = BookingRequest::where('service_type', 'package')->firstOrFail()->public_reference;
        $this->get(parse_url((string) $response->headers->get('Location'), PHP_URL_PATH))
            ->assertOk()
            ->assertSee($reference);

        $this->assertSame(1, BookingRequest::where('service_type', 'package')->count());
        $this->assertSame(0, SeatAllocation::count());
    }
}
