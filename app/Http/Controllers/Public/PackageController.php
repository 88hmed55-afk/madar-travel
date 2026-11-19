<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Departure;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\TravelPackage;
use Illuminate\Http\Request;

final class PackageController extends Controller
{
    public function index(Request $request)
    {
        $query = TravelPackage::published()->with([
            'translations',
            'destination.translations',
            'departures' => fn ($q) => $q->where('sale_open', true)->where('status', 'scheduled')->orderBy('starts_at'),
            'departures.inventory',
            'departures.prices.currency',
        ]);

        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', $search)
                    ->orWhereHas('translations', fn ($t) => $t->where('title', 'like', $search)->orWhere('summary', 'like', $search));
            });
        }

        if ($request->filled('destination')) {
            $query->where('destination_id', (int) $request->destination);
        }

        if ($request->filled('duration')) {
            $query->where('duration_days', '<=', (int) $request->duration);
        }

        if ($request->filled('departure_date')) {
            $query->whereHas('departures', fn ($d) => $d->whereDate('starts_at', '>=', $request->departure_date));
        }

        $sort = $request->string('sort')->toString();
        match ($sort) {
            'duration' => $query->orderBy('duration_days'),
            'newest' => $query->latest(),
            default => $query->orderBy('is_featured', 'desc')->orderBy('id', 'desc'),
        };

        $packages = $query->paginate(config('madar.pagination'))->withQueryString();
        $destinations = Destination::published()->with('translations')->orderBy('sort_order')->get();
        $filters = $request->only(['q', 'destination', 'duration', 'departure_date', 'sort']);

        return view('public.packages.index', compact('packages', 'destinations', 'filters'));
    }

    public function show(string $slug)
    {
        $package = TravelPackage::published()
            ->with(['translations', 'destination.translations', 'cancellationPolicy'])
            ->where(function ($q) use ($slug) {
                $q->where('code', $slug)
                    ->orWhereHas('translations', fn ($t) => $t->where('locale', app()->getLocale())->where('slug', $slug));
            })
            ->firstOrFail();

        $departures = Departure::query()
            ->with(['inventory', 'prices.currency'])
            ->where('package_id', $package->id)
            ->where('sale_open', true)
            ->where('status', 'scheduled')
            ->where(fn ($q) => $q->whereNull('sales_cutoff_at')->orWhere('sales_cutoff_at', '>', now()))
            ->orderBy('starts_at')
            ->get();

        $itinerary = $package->itineraryDays()->orderBy('day_no')->get();
        $included = $package->features()->where('feature_type', 'included')->orderBy('sort_order')->get();
        $excluded = $package->features()->where('feature_type', 'excluded')->orderBy('sort_order')->get();
        $faq = Faq::where('status', 'active')->with('translations')->where('category', 'package')->orderBy('sort_order')->get();

        return view('public.packages.show', compact('package', 'departures', 'itinerary', 'included', 'excluded', 'faq'));
    }
}
