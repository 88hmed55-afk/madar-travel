<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSearchRequest;
use App\Integrations\ProviderFactory;
use App\Models\Destination;
use App\Models\HotelOffer;
use App\Models\HotelSearchRequest;

final class HotelController extends Controller
{
    public function search()
    {
        $featuredHotels = \App\Models\HotelProfile::query()
            ->where('status', 'published')
            ->with(['city.country', 'country', 'coverMedia', 'translations', 'currency', 'offer'])
            ->orderBy('sort_order')
            ->take(8)
            ->get();

        $curatedOffers = HotelOffer::query()
            ->with(['currency', 'supplier'])
            ->where('status', 'quoted')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->take(4)
            ->get();

        return view('public.hotels.search', [
            'destinations' => Destination::published()->with('translations')->orderBy('sort_order')->get(),
            'featuredHotels' => $featuredHotels,
            'curatedOffers' => $curatedOffers,
            'request' => old(),
            'providerEnabled' => ProviderFactory::hotel()->isLive(),
        ]);
    }

    public function results(StoreSearchRequest $request)
    {
        $data = $request->validated();
        $adapter = ProviderFactory::hotel();

        $search = HotelSearchRequest::create([
            'destination_id' => $data['destination_id'] ?? null,
            'check_in' => $data['check_in'],
            'check_out' => $data['check_out'],
            'rooms_count' => (int) $data['rooms'],
            'guest_mix' => [
                'adults' => (int) $data['adults'],
                'children' => (int) ($data['children'] ?? 0),
                'destination_text' => $data['destination_text'] ?? null,
            ],
            'status' => $adapter->isLive() ? 'queried' : 'manual_review',
        ]);

        $response = $adapter->search($data);

        madar_audit('hotel.search', $search, null, [
            'destination_id' => $search->destination_id,
            'provider' => $adapter->name(),
            'status' => $response['status'],
        ], 'Hotel search stored; availability requires a real supplier source.');

        $offers = HotelOffer::query()
            ->with(['currency', 'supplier'])
            ->where('search_request_id', $search->id)
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get();

        return view('public.hotels.results', [
            'search' => $search,
            'offers' => $offers,
            'providerEnabled' => $adapter->isLive(),
            'message' => $response['message'] ?? null,
        ]);
    }

    public function show(HotelOffer $offer)
    {
        abort_unless($offer->status === 'quoted' && (! $offer->expires_at || $offer->expires_at->isFuture()), 404);
        $offer->load(['currency', 'supplier', 'searchRequest']);

        $profileId = data_get($offer->snapshot_redacted, 'hotel_profile_id');
        $profile = null;
        if ($profileId) {
            $profile = \App\Models\HotelProfile::with(['city.country', 'coverMedia', 'translations'])->find($profileId);
        }
        if (! $profile) {
            $profile = \App\Models\HotelProfile::with(['city.country', 'coverMedia', 'translations'])->where('name', $offer->property_name)->first();
        }

        return view('public.hotels.show', compact('offer', 'profile'));
    }
}
