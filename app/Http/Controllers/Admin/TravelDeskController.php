<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlightOffer;
use App\Models\FlightSearchRequest;
use App\Models\HotelOffer;
use App\Models\HotelSearchRequest;
use Illuminate\Http\Request;

final class TravelDeskController extends Controller
{
    public function flights(Request $request)
    {
        $query = madar_branch_scope(FlightSearchRequest::with('customer'), 'booking');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $searches = $query->latest()->paginate(config('madar.pagination'))->withQueryString();
        $offers = madar_branch_scope(FlightOffer::with(['currency', 'supplier', 'searchRequest']), 'searchRequest.booking')
            ->latest()->limit(30)->get();

        return view('admin.flight-desk.index', [
            'searches' => $searches,
            'offers' => $offers,
            'filters' => $request->only('status'),
        ]);
    }

    public function flight(FlightSearchRequest $search)
    {
        madar_assert_branch($search);
        $search->load(['customer', 'booking', 'offers.segments', 'offers.currency', 'offers.supplier']);

        return view('admin.flight-desk.show', ['search' => $search]);
    }

    public function hotels(Request $request)
    {
        $query = madar_branch_scope(HotelSearchRequest::with(['booking.customer', 'destination']), 'booking');
        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }
        $searches = $query->latest()->paginate(config('madar.pagination'))->withQueryString();
        $offers = madar_branch_scope(HotelOffer::with(['currency', 'supplier', 'searchRequest']), 'searchRequest.booking')
            ->latest()->limit(30)->get();

        return view('admin.hotel-desk.index', [
            'searches' => $searches,
            'offers' => $offers,
            'filters' => $request->only('status'),
        ]);
    }

    public function hotel(HotelSearchRequest $search)
    {
        madar_assert_branch($search);
        $search->load(['customer', 'booking', 'destination', 'offers.currency', 'offers.supplier']);

        return view('admin.hotel-desk.show', ['search' => $search]);
    }
}
