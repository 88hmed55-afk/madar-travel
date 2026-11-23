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
            'SAH' => ['code' => 'SAH', 'city' => 'صنعاء', 'city_en' => 'Sana\'a', 'country' => 'اليمن', 'country_en' => 'Yemen', 'airport' => 'مطار صنعاء الدولي', 'airport_en' => 'Sana\'a International Airport'],
            'ADE' => ['code' => 'ADE', 'city' => 'عدن', 'city_en' => 'Aden', 'country' => 'اليمن', 'country_en' => 'Yemen', 'airport' => 'مطار عدن الدولي', 'airport_en' => 'Aden International Airport'],
            'RIY' => ['code' => 'RIY', 'city' => 'المكلا', 'city_en' => 'Riyan Mukalla', 'country' => 'اليمن', 'country_en' => 'Yemen', 'airport' => 'مطار الريان الدولي', 'airport_en' => 'Riyan International Airport'],
            'GXF' => ['code' => 'GXF', 'city' => 'سيئون', 'city_en' => 'Seiyun', 'country' => 'اليمن', 'country_en' => 'Yemen', 'airport' => 'مطار سيئون الدولي', 'airport_en' => 'Seiyun International Airport'],
            'SCT' => ['code' => 'SCT', 'city' => 'سقطرى', 'city_en' => 'Socotra', 'country' => 'اليمن', 'country_en' => 'Yemen', 'airport' => 'مطار سقطرى', 'airport_en' => 'Socotra Airport'],
            'JED' => ['code' => 'JED', 'city' => 'جدة', 'city_en' => 'Jeddah', 'country' => 'السعودية', 'country_en' => 'Saudi Arabia', 'airport' => 'مطار الملك عبد العزيز الدولي', 'airport_en' => 'King Abdulaziz International Airport'],
            'RUH' => ['code' => 'RUH', 'city' => 'الرياض', 'city_en' => 'Riyadh', 'country' => 'السعودية', 'country_en' => 'Saudi Arabia', 'airport' => 'مطار الملك خالد الدولي', 'airport_en' => 'King Khalid International Airport'],
            'DXB' => ['code' => 'DXB', 'city' => 'دبي', 'city_en' => 'Dubai', 'country' => 'الإمارات', 'country_en' => 'United Arab Emirates', 'airport' => 'مطار دبي الدولي', 'airport_en' => 'Dubai International Airport'],
            'DOH' => ['code' => 'DOH', 'city' => 'الدوحة', 'city_en' => 'Doha', 'country' => 'قطر', 'country_en' => 'Qatar', 'airport' => 'مطار حمد الدولي', 'airport_en' => 'Hamad International Airport'],
            'CAI' => ['code' => 'CAI', 'city' => 'القاهرة', 'city_en' => 'Cairo', 'country' => 'مصر', 'country_en' => 'Egypt', 'airport' => 'مطار القاهرة الدولي', 'airport_en' => 'Cairo International Airport'],
            'AMM' => ['code' => 'AMM', 'city' => 'عمان', 'city_en' => 'Amman', 'country' => 'الأردن', 'country_en' => 'Jordan', 'airport' => 'مطار الملكة علياء الدولي', 'airport_en' => 'Queen Alia International Airport'],
            'IST' => ['code' => 'IST', 'city' => 'إسطنبول', 'city_en' => 'Istanbul', 'country' => 'تركيا', 'country_en' => 'Türkiye', 'airport' => 'مطار إسطنبول الدولي', 'airport_en' => 'Istanbul Airport'],
            'KUL' => ['code' => 'KUL', 'city' => 'كوالالمبور', 'city_en' => 'Kuala Lumpur', 'country' => 'ماليزيا', 'country_en' => 'Malaysia', 'airport' => 'مطار كوالالمبور الدولي', 'airport_en' => 'Kuala Lumpur International Airport'],
            'LHR' => ['code' => 'LHR', 'city' => 'لندن', 'city_en' => 'London', 'country' => 'بريطانيا', 'country_en' => 'United Kingdom', 'airport' => 'مطار لندن هيثرو', 'airport_en' => 'London Heathrow Airport'],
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
