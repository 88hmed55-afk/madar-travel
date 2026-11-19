<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Country;
use App\Models\Destination;
use App\Models\Faq;
use App\Models\TravelPackage;
use Illuminate\Http\Request;

final class DestinationController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::published()->with(['translations', 'city.country']);

        if ($request->filled('q')) {
            $search = '%'.$request->string('q')->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('slug', 'like', $search)
                    ->orWhereHas('translations', fn ($t) => $t->where('title', 'like', $search)
                        ->orWhere('summary', 'like', $search));
            });
        }

        if ($request->filled('country')) {
            $query->whereHas('city', fn ($c) => $c->where('country_id', (int) $request->country));
        }

        if ($request->filled('continent')) {
            $query->whereHas('city.country', fn ($c) => $c->where('continent', $request->string('continent')->toString()));
        }

        $destinations = $query->orderBy('sort_order')->paginate(config('madar.pagination'))->withQueryString();
        $countries = Country::where('is_active', true)->orderBy('name')->get();
        $filters = $request->only(['q', 'country', 'continent']);

        return view('public.destinations.index', compact('destinations', 'countries', 'filters'));
    }

    public function show(string $slug)
    {
        $destination = Destination::published()
            ->with(['translations', 'city.country'])
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug)
                    ->orWhereHas('translations', fn ($t) => $t->where('locale', app()->getLocale())->where('slug', $slug));
            })
            ->firstOrFail();

        $packages = TravelPackage::published()
            ->with(['translations', 'departures.inventory', 'departures.prices.currency'])
            ->where('destination_id', $destination->id)
            ->get();

        $nearby = Destination::published()
            ->with('translations')
            ->where('id', '!=', $destination->id)
            ->whereHas('city', fn ($c) => $c->where('country_id', $destination->city?->country_id))
            ->limit(4)
            ->get();

        $faq = Faq::where('status', 'active')
            ->with('translations')
            ->where('category', 'destination')
            ->orderBy('sort_order')
            ->get();

        $posts = BlogPost::where('status', 'published')
            ->with('translations')
            ->latest('published_at')
            ->limit(3)
            ->get();

        return view('public.destinations.show', compact('destination', 'packages', 'nearby', 'faq', 'posts'));
    }
}
