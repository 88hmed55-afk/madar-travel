<?php

namespace Tests\Feature;

use App\Integrations\ManualProviderAdapter;
use App\Integrations\ProviderFactory;
use App\Models\Destination;
use App\Models\FlightOffer;
use App\Models\FlightSearchRequest;
use App\Models\HotelOffer;
use App\Models\HotelSearchRequest;
use Tests\TestCase;

final class ProviderFlowTest extends TestCase
{
    public function test_unconfigured_providers_use_the_honest_manual_adapter(): void
    {
        $air = ProviderFactory::air();
        $hotel = ProviderFactory::hotel();

        $this->assertInstanceOf(ManualProviderAdapter::class, $air);
        $this->assertInstanceOf(ManualProviderAdapter::class, $hotel);
        $this->assertFalse($air->isLive());
        $this->assertFalse($hotel->isLive());
        $this->assertSame('manual:air', $air->name());
        $this->assertSame('manual:hotel', $hotel->name());

        $search = $air->search(['origin' => 'SNA', 'destination' => 'ADE']);
        $this->assertSame([], $search['offers']);
        $this->assertSame('manual_review', $search['status']);

        $recheck = $air->recheck('not-a-real-reference');
        $this->assertFalse($recheck['valid']);
        $this->assertNull($recheck['price']);
        $this->assertNull($recheck['currency']);

        $confirmation = $air->confirm('not-a-real-reference');
        $this->assertSame('pending_manual_confirmation', $confirmation['status']);
        $this->assertNull($confirmation['external_reference']);
    }

    public function test_flight_search_stores_a_manual_request_without_inventing_offers(): void
    {
        $this->post($this->localRoute('flights.results'), [
            'trip_type' => 'one_way',
            'origin' => 'SNA',
            'destination' => 'ADE',
            'departure_date' => now()->addDays(30)->toDateString(),
            'adults' => 2,
            'children' => 1,
            'cabin' => 'economy',
        ])->assertOk();

        $search = FlightSearchRequest::firstOrFail();

        $this->assertSame('manual_review', $search->status);
        $this->assertSame('SNA', $search->origin);
        $this->assertSame('ADE', $search->destination);
        $this->assertSame(['adults' => 2, 'children' => 1, 'infants' => 0], $search->passenger_mix);
        $this->assertSame(0, FlightOffer::where('search_request_id', $search->id)->count());
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'flight.search',
            'subject_type' => $search->getMorphClass(),
            'subject_id' => $search->id,
        ]);
    }

    public function test_hotel_search_stores_a_manual_request_without_inventing_offers(): void
    {
        $this->makeDeparture();
        $destination = Destination::firstOrFail();

        $this->post($this->localRoute('hotels.results'), [
            'destination_id' => $destination->id,
            'check_in' => now()->addDays(30)->toDateString(),
            'check_out' => now()->addDays(33)->toDateString(),
            'rooms' => 2,
            'adults' => 3,
        ])->assertOk();

        $search = HotelSearchRequest::firstOrFail();

        $this->assertSame('manual_review', $search->status);
        $this->assertSame($destination->id, $search->destination_id);
        $this->assertSame(2, $search->rooms_count);
        $this->assertSame(3, $search->guest_mix['adults']);
        $this->assertSame(0, HotelOffer::where('search_request_id', $search->id)->count());
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'hotel.search',
            'subject_type' => $search->getMorphClass(),
            'subject_id' => $search->id,
        ]);
    }
}
