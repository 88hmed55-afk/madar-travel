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
        $airports = [
            'SAH' => ['code' => 'SAH', 'city' => 'صنعاء', 'city_en' => 'Sana\'a', 'country' => 'اليمن', 'airport' => 'مطار صنعاء الدولي'],
            'ADE' => ['code' => 'ADE', 'city' => 'عدن', 'city_en' => 'Aden', 'country' => 'اليمن', 'airport' => 'مطار عدن الدولي'],
            'RIY' => ['code' => 'RIY', 'city' => 'المكلا', 'city_en' => 'Riyan Mukalla', 'country' => 'اليمن', 'airport' => 'مطار الريان الدولي'],
            'GXF' => ['code' => 'GXF', 'city' => 'سيئون', 'city_en' => 'Seiyun', 'country' => 'اليمن', 'airport' => 'مطار سيئون الدولي'],
            'SCT' => ['code' => 'SCT', 'city' => 'سقطرى', 'city_en' => 'Socotra', 'country' => 'اليمن', 'airport' => 'مطار سقطرى'],
            'JED' => ['code' => 'JED', 'city' => 'جدة', 'city_en' => 'Jeddah', 'country' => 'السعودية', 'airport' => 'مطار الملك عبد العزيز الدولي'],
            'RUH' => ['code' => 'RUH', 'city' => 'الرياض', 'city_en' => 'Riyadh', 'country' => 'السعودية', 'airport' => 'مطار الملك خالد الدولي'],
            'DXB' => ['code' => 'DXB', 'city' => 'دبي', 'city_en' => 'Dubai', 'country' => 'الإمارات', 'airport' => 'مطار دبي الدولي'],
            'DOH' => ['code' => 'DOH', 'city' => 'الدوحة', 'city_en' => 'Doha', 'country' => 'قطر', 'airport' => 'مطار حمد الدولي'],
            'CAI' => ['code' => 'CAI', 'city' => 'القاهرة', 'city_en' => 'Cairo', 'country' => 'مصر', 'airport' => 'مطار القاهرة الدولي'],
            'AMM' => ['code' => 'AMM', 'city' => 'عمان', 'city_en' => 'Amman', 'country' => 'الأردن', 'airport' => 'مطار الملكة علياء الدولي'],
            'IST' => ['code' => 'IST', 'city' => 'إسطنبول', 'city_en' => 'Istanbul', 'country' => 'تركيا', 'airport' => 'مطار إسطنبول الدولي'],
            'KUL' => ['code' => 'KUL', 'city' => 'كوالالمبور', 'city_en' => 'Kuala Lumpur', 'country' => 'ماليزيا', 'airport' => 'مطار كوالالمبور الدولي'],
            'LHR' => ['code' => 'LHR', 'city' => 'لندن', 'city_en' => 'London', 'country' => 'بريطانيا', 'airport' => 'مطار لندن هيثرو'],
        ];

        $curatedFlights = FlightOffer::query()
            ->with(['segments', 'currency', 'supplier'])
            ->where('status', 'quoted')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->take(6)
            ->get();

        return view('public.flights.search', [
            'request' => old(),
            'providerEnabled' => ProviderFactory::air()->isLive(),
            'airports' => $airports,
            'curatedFlights' => $curatedFlights,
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
