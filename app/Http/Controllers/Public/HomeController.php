<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Coupon;
use App\Models\Country;
use App\Models\Destination;
use App\Models\FlightRoute;
use App\Models\HotelProfile;
use App\Models\ServiceProduct;
use App\Models\Testimonial;
use App\Models\TravelPackage;

final class HomeController extends Controller
{
    public function index()
    {
        $featuredDestinations = Destination::published()
            ->with(['translations', 'coverMedia', 'city.country'])
            ->withCount('packages')
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->limit(9)
            ->get();

        $signaturePackages = TravelPackage::published()
            ->with([
                'translations',
                'media.media',
                'destination.translations',
                'destination.coverMedia',
                'departures.prices.currency',
                'departures.inventory',
            ])
            ->where('is_featured', true)
            ->orderBy('code')
            ->limit(6)
            ->get();

        $featuredHotels = HotelProfile::published()
            ->with(['translations', 'coverMedia', 'city.country', 'country', 'currency', 'offer'])
            ->orderBy('sort_order')
            ->limit(5)
            ->get();

        $flightRoutes = FlightRoute::active()->orderBy('sort_order')->limit(4)->get();

        $services = ServiceProduct::published()
            ->with(['serviceType', 'currency'])
            ->orderBy('name')
            ->limit(6)
            ->get();

        $testimonials = Testimonial::published()
            ->with(['translations', 'media'])
            ->orderBy('sort_order')
            ->limit(3)
            ->get();

        $activeOffers = Coupon::query()
            ->where('is_active', true)
            ->where(function ($q) {
                $q->whereNull('valid_from')->orWhere('valid_from', '<=', now());
            })
            ->where(function ($q) {
                $q->whereNull('valid_to')->orWhere('valid_to', '>=', now());
            })
            ->limit(3)
            ->get();

        $recentPosts = BlogPost::published()
            ->with(['translations', 'coverMedia', 'category'])
            ->latest('published_at')
            ->limit(4)
            ->get();

        /* MADAR ORBIT — mood discovery is backed by real published packages.
           Each mood maps to a title keyword stored in package_translations;
           the resulting package and count are read from the database. */
        $moodKeywords = [
            'calm'      => ['keywords' => ['Coast', 'Premium'],   'image' => 'destination-maldives'],
            'nature'    => ['keywords' => ['Nature'],              'image' => 'activity-hiking'],
            'culture'   => ['keywords' => ['Culture', 'Heritage'],'image' => 'destination-cairo'],
            'family'    => ['keywords' => ['Heritage'],            'image' => 'destination-dubai'],
            'honeymoon' => ['keywords' => ['Premium', 'Coast'],    'image' => 'destination-santorini'],
            'luxury'    => ['keywords' => ['Premium'],             'image' => 'hotel-dubai-luxury'],
            'short'     => ['keywords' => ['Short Break'],         'image' => 'destination-paris'],
        ];

        $moods = [];
        $usedPackageIds = [];

        foreach ($moodKeywords as $slug => $definition) {
            $keywords = $definition['keywords'];
            $query = TravelPackage::published()
                ->with([
                    'translations',
                    'media.media',
                    'destination.translations',
                    'destination.coverMedia',
                    'departures.prices.currency',
                    'departures.inventory',
                ])
                ->whereHas('translations', function ($query) use ($keywords) {
                    $query->where(function ($inner) use ($keywords) {
                        foreach ($keywords as $keyword) {
                            $inner->orWhere('title', 'like', '%'.$keyword.'%');
                        }
                    });
                })
                ->orderBy('code');

            $count = (clone $query)->count();
            $match = (clone $query)
                ->whereNotIn('id', $usedPackageIds)
                ->first() ?? (clone $query)->first();

            if (! $match) {
                continue;
            }

            $usedPackageIds[] = $match->id;
            $moods[] = [
                'slug'    => $slug,
                'count'   => $count,
                'package' => $match,
                'image'   => $definition['image'],
            ];
        }

        $stats = [
            'destinations' => Destination::published()->count(),
            'packages'     => TravelPackage::published()->count(),
            'hotels'       => HotelProfile::published()->count(),
            'countries'    => Country::query()
                ->where('is_active', true)
                ->whereHas('cities.destinations', function ($query) {
                    $query->where('status', 'published');
                })
                ->count(),
        ];

        $demoMode = filter_var(madar_setting('demo_content_enabled', false), FILTER_VALIDATE_BOOLEAN);

        return view('public.home', compact(
            'featuredDestinations',
            'signaturePackages',
            'featuredHotels',
            'flightRoutes',
            'services',
            'moods',
            'testimonials',
            'activeOffers',
            'recentPosts',
            'stats',
            'demoMode'
        ));
    }
}
