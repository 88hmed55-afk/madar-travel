@extends('layouts.app')

@include('components.helpers')

@php
    $hotelName = $profile ? madar_field($profile, 'name') : $offer->property_name;
    $currencyCode = data_get($offer, 'currency.code', config('madar.base_currency', 'YER'));
    $expired = $offer->expires_at && \Illuminate\Support\Carbon::parse($offer->expires_at)->isPast();
    $cover = $profile ? madar_media_url($profile->coverMedia ?? null) : '';
    $city = $profile?->city ? madar_field($profile->city, 'name') : null;
    $country = $profile?->country ? madar_field($profile->country, 'name') : null;
    $separator = __('messages.common.location_separator');
    $locationLabel = trim(($city ? $city . $separator : '') . ($country ?? ''), $separator);
    $description = $profile ? madar_field($profile, 'description', app()->getLocale(), '') : '';
    $amenityLabels = [
        'wifi' => 'messages.hotels.amenity.wifi',
        'Wi-Fi' => 'messages.hotels.amenity.wifi',
        'breakfast' => 'messages.hotels.amenity.breakfast',
        'Breakfast' => 'messages.hotels.amenity.breakfast',
        'parking' => 'messages.hotels.amenity.parking',
        'Parking' => 'messages.hotels.amenity.parking',
        'pool' => 'messages.hotels.amenity.pool',
        'Swimming Pool' => 'messages.hotels.amenity.pool',
        'gym' => 'messages.hotels.amenity.gym',
        'Gym' => 'messages.hotels.amenity.gym',
        'airport_shuttle' => 'messages.hotels.amenity.airport_shuttle',
        'Airport Shuttle' => 'messages.hotels.amenity.airport_shuttle',
        'concierge' => 'messages.hotels.amenity.concierge',
        'Concierge' => 'messages.hotels.amenity.concierge',
        'spa' => 'messages.hotels.amenity.spa',
        'Spa & Wellness' => 'messages.hotels.amenity.spa',
        'fine_dining' => 'messages.hotels.amenity.fine_dining',
        'Fine Dining' => 'messages.hotels.amenity.fine_dining',
        'air_conditioning' => 'messages.hotels.amenity.air_conditioning',
        'Air Conditioning' => 'messages.hotels.amenity.air_conditioning',
    ];
    $amenities = collect($profile?->amenities ?? ['wifi', 'breakfast', 'parking', 'pool', 'concierge', 'spa', 'fine_dining', 'air_conditioning'])
        ->map(fn ($amenity): string => is_string($amenity) && isset($amenityLabels[$amenity])
            ? __($amenityLabels[$amenity])
            : (is_array($amenity) ? (string) ($amenity['name'] ?? '') : ''))
        ->filter()
        ->values()
        ->all();
    $rating = $profile?->rating ?? 5;
    $isDemo = (bool) data_get($offer->snapshot_redacted, 'demo', false);
@endphp

@section('title', $hotelName . ' · ' . __('messages.stays.eyebrow'))

@section('content')
    {{-- Editorial Hero --}}
    <section class="relative overflow-hidden bg-obsidian text-ivory">
        <div class="absolute inset-0 opacity-35" aria-hidden="true">
            @if ($cover)
                <img src="{{ $cover }}" alt="{{ $hotelName }}" class="size-full object-cover">
            @else
                <div class="size-full bg-forest/30"></div>
            @endif
        </div>
        <div class="absolute inset-0 bg-gradient-to-t from-obsidian via-obsidian/75 to-transparent" aria-hidden="true"></div>

        <div class="container-madar relative py-14 sm:py-20">
            <div class="flex flex-wrap items-center gap-3">
                <span class="type-meta !text-brass">{{ __('messages.stays.eyebrow') }}</span>
                @if ($rating)
                    <div class="flex items-center gap-1 text-brass" aria-label="{{ $rating }} {{ __('messages.common.stars') }}">
                        @for ($i = 0; $i < $rating; $i++)
                            <svg class="size-3.5 fill-current" viewBox="0 0 24 24"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                        @endfor
                    </div>
                @endif
                @if ($isDemo)
                    <span class="badge-demo bg-ivory/15 text-ivory">{{ __('messages.common.demo') }}</span>
                @endif
            </div>

            <h1 class="type-display mt-4 max-w-4xl !text-ivory">{{ $hotelName }}</h1>

            @if ($locationLabel)
                <p class="mt-3 flex items-center gap-2 text-sm text-ivory/80">
                    <svg class="size-4 text-brass shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                    <span>{{ $locationLabel }}</span>
                </p>
            @endif

            <div class="mt-8 flex flex-wrap items-center gap-3">
                @if (! $expired && \Illuminate\Support\Facades\Route::has('booking.create'))
                    <a class="btn-primary" href="{{ route('booking.create', ['service_type' => 'hotel', 'service_ref_id' => $offer->id]) }}">
                        {{ __('messages.hotels.show.book') }}
                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </a>
                @endif
                @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                    <a class="btn border border-ivory/30 px-5 py-3 text-sm font-semibold text-ivory hover:border-brass hover:text-brass" href="{{ route('contact.create') }}">
                        {{ __('messages.cta.talk') }}
                    </a>
                @endif
            </div>
        </div>
    </section>

    {{-- Main Content --}}
    <div class="container-madar py-12 sm:py-16">
        @if ($expired)
            <div class="mb-8">
                <x-alert tone="danger">{{ __('messages.hotels.show.expired') }}</x-alert>
            </div>
        @endif

        <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
            <div class="space-y-10 lg:col-span-8">
                {{-- Overview & Description --}}
                @if ($description !== '')
                    <section class="border-b border-sand pb-8">
                        <span class="type-meta !text-brass">{{ __('messages.common.overview') }}</span>
                        <h2 class="type-section mt-2">{{ __('messages.stays.title') }}</h2>
                        <div class="prose mt-4 max-w-none whitespace-pre-line text-sm leading-relaxed text-muted sm:text-base">
                            {{ $description }}
                        </div>
                    </section>
                @endif

                {{-- Amenities Grid --}}
                @if (!empty($amenities))
                    <section class="border-b border-sand pb-8">
                        <span class="type-meta !text-brass">{{ __('messages.nav.services') }}</span>
                        <h2 class="type-section mt-2">{{ __('messages.common.details') }}</h2>
                        <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($amenities as $amenity)
                                <div class="flex items-center gap-2.5 border border-sand bg-surface p-3 text-sm" style="border-radius: var(--radius-card)">
                                    <span class="size-2 rounded-full bg-forest" aria-hidden="true"></span>
                                    <span class="font-medium text-primary">{{ is_string($amenity) ? $amenity : (is_array($amenity) ? ($amenity['name'] ?? '') : '') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Room Details & Meal Plan --}}
                <section class="border-b border-sand pb-8">
                    <span class="type-meta !text-brass">{{ __('messages.hotels.show.room_type') }}</span>
                    <h2 class="type-section mt-2">{{ $offer->room_type ?? __('messages.common.not_available') }}</h2>
                    <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                        <div class="border border-sand bg-surface p-4" style="border-radius: var(--radius-card)">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('messages.hotels.show.capacity') }}</dt>
                            <dd class="mt-2 text-base font-bold text-primary">{{ $offer->room_capacity }} {{ __('messages.common.travelers') }}</dd>
                        </div>
                        <div class="border border-sand bg-surface p-4" style="border-radius: var(--radius-card)">
                            <dt class="text-xs font-semibold uppercase tracking-wider text-muted">{{ __('messages.hotels.show.meal_plan') }}</dt>
                            <dd class="mt-2 text-base font-bold text-primary">{{ $offer->meal_plan ?? __('messages.common.not_available') }}</dd>
                        </div>
                    </dl>
                </section>

                {{-- Cancellation & Policy --}}
                <section class="border-b border-sand pb-8">
                    <span class="type-meta !text-brass">{{ __('messages.hotels.show.cancellation') }}</span>
                    <h2 class="type-section mt-2">{{ __('messages.packages.policy.title') }}</h2>
                    <div class="mt-4 border border-sand bg-surface p-5" style="border-radius: var(--radius-card)">
                        <p class="text-sm leading-relaxed text-muted whitespace-pre-line">{{ $offer->cancellation_terms ?? __('messages.common.not_available') }}</p>
                    </div>
                </section>

                {{-- Sourcing & Validity --}}
                <section class="text-xs text-muted">
                    <p>{{ __('messages.flights.results.updated') }}: <span dir="ltr">{{ madar_date_label($offer->queried_at, true) }}</span></p>
                    @if ($offer->expires_at)
                        <p class="mt-1">{{ __('messages.common.expires_at') }}: <span dir="ltr">{{ madar_date_label($offer->expires_at, true) }}</span></p>
                    @endif
                </section>
            </div>

            {{-- Sticky Reservation Sidebar --}}
            <aside class="lg:col-span-4 lg:sticky sticky-below-header">
                <div class="frame frame-shadow border border-sand bg-surface p-6 sm:p-8" style="border-radius: var(--radius-card)">
                    <p class="type-meta !text-brass">{{ __('messages.common.total') }}</p>
                    <div class="mt-3 flex items-baseline gap-2">
                        <span class="type-display text-primary">{{ madar_display_money($offer->total_price, $currencyCode) }}</span>
                    </div>
                    <p class="help-text mt-3">{{ __('messages.flights.offer.recheck') }}</p>

                    <div class="mt-6 space-y-3">
                        @if (! $expired && \Illuminate\Support\Facades\Route::has('booking.create'))
                            <a class="btn-primary w-full text-center" href="{{ route('booking.create', ['service_type' => 'hotel', 'service_ref_id' => $offer->id]) }}">
                                {{ __('messages.hotels.show.book') }}
                                <span class="flip-icon" aria-hidden="true">&rarr;</span>
                            </a>
                        @endif

                        @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                            <a class="btn-forest w-full text-center" href="{{ route('contact.create') }}">
                                {{ __('messages.cta.talk') }}
                            </a>
                        @endif

                        <a class="btn-quiet w-full text-center" href="{{ route('hotels.search') }}">
                            &larr; {{ __('messages.nav.hotels') }}
                        </a>
                    </div>

                    @if ($isDemo)
                        <div class="mt-6 border-t border-sand pt-4 text-center">
                            <span class="badge-demo">{{ __('messages.stays.note') }}</span>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
