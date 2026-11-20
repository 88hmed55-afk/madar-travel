<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSearchRequest;
use App\Integrations\ProviderFactory;
use App\Models\Currency;
use App\Models\FlightOffer;
use App\Models\FlightSearchRequest;

final class FlightController extends Controller
{
    public function search()
    {
        return view('public.flights.search', [
            'request' => old(),
            'providerEnabled' => ProviderFactory::air()->isLive(),
            'airports' => [],
        ]);
    }

    public function results(StoreSearchRequest $request)
    {
        $data = $request->validated();
        $adapter = ProviderFactory::air();

        $search = FlightSearchRequest::create([
            'customer_id' => auth()->user()?->customer?->id,
            'trip_type' => $data['trip_type'],
            'origin' => strtoupper($data['origin']),
            'destination' => strtoupper($data['destination']),
            'departure_date' => $data['departure_date'],
            'return_date' => $data['return_date'] ?? null,
            'passenger_mix' => [
                'adults' => (int) $data['adults'],
                'children' => (int) ($data['children'] ?? 0),
                'infants' => (int) ($data['infants'] ?? 0),
            ],
            'cabin' => $data['cabin'],
            'status' => $adapter->isLive() ? 'queried' : 'manual_review',
        ]);

        $response = $adapter->search($data);

        madar_audit('flight.search', $search, null, [
            'origin' => $search->origin,
            'destination' => $search->destination,
            'provider' => $adapter->name(),
            'status' => $response['status'],
        ], 'Search request stored; no inventory is asserted without a live provider.');

        $offers = FlightOffer::query()
            ->with(['segments', 'currency', 'supplier'])
            ->where('search_request_id', $search->id)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get();

        return view('public.flights.results', [
            'search' => $search,
            'offers' => $offers,
            'providerEnabled' => $adapter->isLive(),
            'message' => $response['message'] ?? null,
        ]);
    }

    public function offer(FlightOffer $offer)
    {
        abort_unless($offer->status === 'quoted' && (! $offer->expires_at || $offer->expires_at->isFuture()), 404);
        $offer->load(['segments', 'currency', 'supplier', 'searchRequest']);

        return view('public.flights.offer', [
            'offer' => $offer,
            'isDemo' => madar_is_demo_offer($offer),
            'currencies' => Currency::where('is_active', true)->orderBy('code')->get(),
        ]);
    }
}
