@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.flights.search.title') . ' — ' . __('messages.brand.live_atelier'))

@section('content')
    @php
        $old = function (string $key, $default = '') use ($request) {
            if ($request instanceof \Illuminate\Http\Request) {
                return $request->old($key, $default);
            }
            if (is_array($request)) {
                return data_get($request, $key, $default);
            }
            return $default;
        };

        $defaultDepDate = now()->addDays(3)->format('Y-m-d');
        $defaultRetDate = now()->addDays(10)->format('Y-m-d');
        $airportsList = $airports ?? [];
    @endphp

    {{-- ========================================================
         01 — GRAND CINEMATIC HERO & AVIATION ATELIER SHOWCASE
         ======================================================== --}}
    <section class="relative isolate overflow-hidden bg-carbon text-white py-14 sm:py-20 lg:py-24 border-b border-border-card" aria-labelledby="flights-hero-title">
        {{-- High-Resolution Aviation Photography Background --}}
        <div class="pointer-events-none absolute inset-0 -z-20 overflow-hidden" aria-hidden="true">
            <x-responsive-image image="flight-takeoff"
                                :alt="''"
                                sizes="100vw"
                                class="size-full object-cover opacity-35 scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/80 to-carbon/40"></div>
            <div class="absolute inset-0 bg-radial at-center from-transparent via-carbon/50 to-carbon/90"></div>
        </div>

        {{-- Ambient Orbit Background Glows --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-32 -top-32 size-[32rem] rounded-full border border-accent/15 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-32 bottom-0 size-[28rem] rounded-full border border-tech/20 bg-tech/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative z-10">
            <div class="max-w-3xl">
                {{-- Live Aviation Mission Control Badge --}}
                <div class="inline-flex items-center gap-2.5 rounded-full border border-accent/40 bg-carbon/85 px-4 py-1.5 backdrop-blur-md shadow-xl">
                    <span class="relative flex size-2.5">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex size-2.5 rounded-full bg-accent"></span>
                    </span>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-accent">
                        MADAR PRIVATE AVIATION · AIR CONCIERGE 2.0
                    </p>
                </div>

                {{-- Grand Editorial Headline --}}
                <h1 id="flights-hero-title" class="hero-title mt-5">
                    {{ __('messages.editorial.flights.title') }}
                </h1>

                {{-- Persuasive Editorial Copy --}}
                <p class="hero-subtitle max-w-2xl text-white/85">
                    {{ __('hardcoded_search.flights.hero_copy') }}
                </p>

                {{-- Aviation Reassurance Privileges Tags --}}
                <div class="mt-6 flex flex-wrap items-center gap-3 text-xs font-semibold text-white/80">
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.flights.privilege.direct_routes') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.flights.privilege.lounge_access') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.flights.privilege.extra_baggage') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.flights.privilege.personal_advisor') }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         02 — THE AVIATION FLIGHT CONSOLE (FLOATING SMART DOCK)
         ======================================================== --}}
    <div class="container-madar relative z-20 -mt-10 sm:-mt-14 mb-14"
         x-data="{
             tripType: {{ \Illuminate\Support\Js::from($old('trip_type', 'return')) }},
             origin: {{ \Illuminate\Support\Js::from($old('origin', 'SAH')) }},
             destination: {{ \Illuminate\Support\Js::from($old('destination', 'JED')) }},
             cabin: {{ \Illuminate\Support\Js::from($old('cabin', 'economy')) }},
             swapAirports() {
                 const temp = this.origin;
                 this.origin = this.destination;
                 this.destination = temp;
             }
         }">
        <div class="rounded-3xl border border-border-card bg-surface/95 p-6 shadow-2xl backdrop-blur-xl sm:p-8 lg:p-10 transition-all">
            {{-- Console Header & Mode Switchers --}}
            <div class="flex flex-col gap-4 pb-6 border-b border-border-subtle lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-10 items-center justify-center rounded-2xl bg-accent/15 text-accent shadow-inner">
                        <svg class="size-5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                    </span>
                    <div>
                        <h2 class="font-display text-lg font-bold text-heading sm:text-xl">{{ __('messages.flights.search.portal_title') }}</h2>
                        <p class="text-xs text-muted">{{ __('messages.flights.search.portal_subtitle') }}</p>
                    </div>
                </div>

                {{-- Trip Type Segmented Dock --}}
                <div class="flex items-center rounded-xl border border-border-card bg-surface-elevated p-1 self-start sm:self-auto">
                    <button type="button"
                            x-on:click="tripType = 'return'"
                            class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer"
                            :class="tripType === 'return' ? 'bg-accent text-white shadow-sm' : 'text-muted hover:text-heading'">
                        <span>{{ __('hardcoded_search.flights.trip_type.return') }}</span>
                    </button>
                    <button type="button"
                            x-on:click="tripType = 'one_way'"
                            class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer"
                            :class="tripType === 'one_way' ? 'bg-accent text-white shadow-sm' : 'text-muted hover:text-heading'">
                        <span>{{ __('hardcoded_search.flights.trip_type.one_way') }}</span>
                    </button>
                    <button type="button"
                            x-on:click="tripType = 'multi_city'"
                            class="px-3.5 py-1.5 text-xs font-bold rounded-lg transition-all cursor-pointer"
                            :class="tripType === 'multi_city' ? 'bg-accent text-white shadow-sm' : 'text-muted hover:text-heading'">
                        <span>{{ __('hardcoded_search.flights.trip_type.multi_city') }}</span>
                    </button>
                </div>
            </div>

            {{-- Flight Search Form --}}
            <form method="POST" action="{{ route('flights.results') }}" class="mt-6">
                @csrf
                <input type="hidden" name="trip_type" x-model="tripType">

                {{-- Cabin Class Bar --}}
                <div class="mb-5 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-bold text-muted ps-1">{{ __('hardcoded_search.flights.cabin.label') }}</span>
                    @foreach ([
                        'economy' => __('hardcoded_search.flights.cabin.economy'),
                        'premium_economy' => __('hardcoded_search.flights.cabin.premium_economy'),
                        'business' => __('hardcoded_search.flights.cabin.business'),
                        'first' => __('hardcoded_search.flights.cabin.first')
                    ] as $cabinKey => $cabinLabel)
                        <label class="cursor-pointer">
                            <input type="radio" name="cabin" value="{{ $cabinKey }}" x-model="cabin" class="sr-only">
                            <span class="inline-block rounded-lg px-3 py-1 text-xs font-bold transition-all border"
                                  :class="cabin === '{{ $cabinKey }}' ? 'border-accent bg-accent/15 text-accent font-bold shadow-sm' : 'border-border-subtle bg-surface text-muted hover:text-heading'">
                                {{ $cabinLabel }}
                            </span>
                        </label>
                    @endforeach
                </div>

                {{-- Main Form Grid --}}
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-12 sm:items-end">
                    {{-- Origin Airport (4 cols) --}}
                    <div class="lg:col-span-3">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="flight-origin">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                            <span>{{ __('messages.search.origin') }} ({{ __('hardcoded_search.flights.origin_hint') }})</span>
                        </label>
                        <select id="flight-origin" name="origin" x-model="origin" class="input mt-1.5 h-12 text-sm font-semibold" required>
                            @foreach ($airportsList as $code => $info)
                                <option value="{{ $code }}">{{ madar_field($info, 'city') }} — {{ $code }} ({{ madar_field($info, 'country') }})</option>
                            @endforeach
                        </select>
                        @error('origin')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Swap Button (1 col) --}}
                    <div class="hidden lg:flex lg:col-span-1 justify-center pb-2">
                        <button type="button"
                                x-on:click="swapAirports()"
                                class="flex size-10 items-center justify-center rounded-xl border border-border-card bg-surface hover:border-accent hover:text-accent shadow-sm transition-transform active:scale-95 cursor-pointer"
                                title="{{ __('hardcoded_search.flights.swap_airports') }}"
                                aria-label="{{ __('hardcoded_search.flights.swap_airports') }}">
                            <svg class="size-4 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m16 3 4 4-4 4"/><path d="M20 7H4"/><path d="m8 21-4-4 4-4"/><path d="M4 17h16"/></svg>
                        </button>
                    </div>

                    {{-- Destination Airport (3 cols) --}}
                    <div class="lg:col-span-3">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="flight-destination">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                            <span>{{ __('messages.common.destination') }} ({{ __('hardcoded_search.flights.destination_hint') }})</span>
                        </label>
                        <select id="flight-destination" name="destination" x-model="destination" class="input mt-1.5 h-12 text-sm font-semibold" required>
                            @foreach ($airportsList as $code => $info)
                                <option value="{{ $code }}">{{ madar_field($info, 'city') }} — {{ $code }} ({{ madar_field($info, 'country') }})</option>
                            @endforeach
                        </select>
                        @error('destination')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Departure Date (2 cols) --}}
                    <div class="lg:col-span-2">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="flight-departure">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>{{ __('messages.search.departure_date') }}</span>
                        </label>
                        <input id="flight-departure" type="date" name="departure_date" value="{{ $old('departure_date', $defaultDepDate) }}" min="{{ now()->format('Y-m-d') }}" class="input mt-1.5 h-12 text-sm font-semibold" required>
                        @error('departure_date')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Return Date (3 cols or dynamic) --}}
                    <div class="lg:col-span-3" x-cloak x-show="tripType === 'return'">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="flight-return">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>{{ __('messages.search.return_date') }}</span>
                        </label>
                        <input id="flight-return" type="date" name="return_date" value="{{ $old('return_date', $defaultRetDate) }}" min="{{ now()->addDay()->format('Y-m-d') }}" class="input mt-1.5 h-12 text-sm font-semibold">
                        @error('return_date')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Passengers Counter Cluster --}}
                <div class="mt-5 pt-5 border-t border-border-subtle grid gap-4 sm:grid-cols-3 lg:grid-cols-6 items-center">
                    <div class="sm:col-span-3 lg:col-span-2">
                        <p class="text-xs font-bold text-heading">{{ __('hardcoded_search.flights.passengers.title') }}</p>
                        <p class="text-[11px] text-muted">{{ __('hardcoded_search.flights.passengers.subtitle') }}</p>
                    </div>

                    <div>
                        <label class="control-label text-[11px] font-bold text-heading" for="adults">
                            <span>{{ __('hardcoded_search.flights.ages', ['age' => '12']) }}</span>
                        </label>
                        <input id="adults" name="adults" type="number" min="1" max="9" value="{{ $old('adults', 1) }}" class="input mt-1 h-11 text-center text-sm font-bold" required>
                        @error('adults')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="control-label text-[11px] font-bold text-heading" for="children">
                            <span>{{ __('hardcoded_search.flights.children_ages', ['from' => '2', 'to' => '11']) }}</span>
                        </label>
                        <input id="children" name="children" type="number" min="0" max="9" value="{{ $old('children', 0) }}" class="input mt-1 h-11 text-center text-sm font-bold">
                        @error('children')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="control-label text-[11px] font-bold text-heading" for="infants">
                            <span>{{ __('hardcoded_search.flights.infant_ages') }}</span>
                        </label>
                        <input id="infants" name="infants" type="number" min="0" max="9" value="{{ $old('infants', 0) }}" class="input mt-1 h-11 text-center text-sm font-bold">
                        @error('infants')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                </div>

                {{-- Action Bar --}}
                <div class="mt-8 pt-6 border-t border-border-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" class="btn-primary h-12 px-8 text-sm font-bold shadow-lg shadow-accent/25 hover:shadow-accent/40">
                            <span>{{ __('hardcoded_search.flights.search_submit') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </button>

                        @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                            <a class="btn border border-border-card bg-surface-elevated px-5 h-12 inline-flex items-center text-xs font-bold text-heading hover:border-accent hover:text-accent transition-all"
                               href="{{ route('booking.create', ['service_type' => 'flight']) }}">
                                <span>{{ __('hardcoded_search.flights.private_charter_cta') }}</span>
                            </a>
                        @endif
                    </div>

                    {{-- Reassurance Badges --}}
                    <div class="flex items-center gap-4 text-[11px] font-medium text-muted">
                        <span class="flex items-center gap-1">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>{{ __('hardcoded_search.flights.badge.iata') }}</span>
                        </span>
                        <span class="hidden sm:inline text-border-subtle">|</span>
                        <span class="flex items-center gap-1">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                            <span>{{ __('hardcoded_search.flights.badge.e_ticket') }}</span>
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================
         03 — FEATURED ACTIVE FLIGHT ROUTES (LIVE FLIGHT BOARD)
         ======================================================== --}}
    @if (($curatedFlights ?? collect())->count() > 0)
        <section class="editorial-section py-10 sm:py-14" aria-labelledby="curated-flights-title">
            <div class="container-madar">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="section-index">01 · FLIGHT SCHEDULES</span>
                        <h2 id="curated-flights-title" class="type-section mt-2 text-heading">
                            {{ __('hardcoded_search.flights.curated.title') }}
                        </h2>
                        <p class="section-lede mt-2 text-muted max-w-2xl">
                            {{ __('hardcoded_search.flights.curated.lede') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-accent/15 border border-accent/30 px-3 py-1 text-xs font-bold text-accent">
                            {{ __('hardcoded_search.flights.route_count', ['count' => $curatedFlights->count()]) }}
                        </span>
                    </div>
                </div>

                {{-- Flights Board Grid --}}
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($curatedFlights as $flight)
                        @php
                            $seg = $flight->segments->first();
                            $carrier = $seg?->carrier ?? __('hardcoded_search.flights.default_carrier');
                            $originCode = $seg?->origin ?? 'SAH';
                            $destCode = $seg?->destination ?? 'JED';
                            $flightNo = $seg?->flight_no ?? 'IY-640';
                            $cabinClass = $seg?->cabin ?? 'economy';
                            $cabinLabel = match($cabinClass) {
                                'business' => __('hardcoded_search.flights.cabin_short.business'),
                                'first' => __('hardcoded_search.flights.cabin_short.first'),
                                'premium_economy' => __('hardcoded_search.flights.cabin_short.premium_economy'),
                                default => __('hardcoded_search.flights.cabin_short.economy'),
                            };
                            $convertedPrice = madar_convert_for_display($flight->price ?? 120, data_get($flight, 'currency.code', 'USD'));
                            $currencyCode = $convertedPrice['currency'];
                            $priceAmount = $convertedPrice['amount'];
                        @endphp
                        <article class="group editorial-stack overflow-hidden rounded-2xl border border-border-card bg-surface p-5 shadow-sm transition-all duration-300 hover:border-accent hover:shadow-xl hover:-translate-y-1">
                            {{-- Flight Header: Carrier & Flight No --}}
                            <div class="flex items-center justify-between pb-3 border-b border-border-subtle">
                                <div class="flex items-center gap-2.5">
                                    <span class="flex size-8 items-center justify-center rounded-lg bg-accent/15 text-accent font-mono text-xs font-bold">
                                        ✈
                                    </span>
                                    <div>
                                        <h3 class="text-xs font-bold text-heading">{{ $carrier }}</h3>
                                        <p class="font-mono text-[10px] text-muted">{{ $flightNo }}</p>
                                    </div>
                                </div>
                                <span class="rounded-full bg-surface-elevated border border-border-subtle px-2.5 py-0.5 text-[10px] font-bold text-accent">
                                    {{ $cabinLabel }}
                                </span>
                            </div>

                            {{-- Route Visualizer --}}
                            <div class="my-5 flex items-center justify-between gap-4">
                                <div class="text-center">
                                    <span class="font-mono text-2xl font-bold text-heading block">{{ $originCode }}</span>
                                    <span class="text-[11px] text-muted block mt-0.5">
                                        {{ madar_field($airportsList[$originCode] ?? [], 'city', app()->getLocale(), $originCode) }}
                                    </span>
                                </div>

                                <div class="flex flex-1 flex-col items-center">
                                    <span class="text-[10px] font-mono text-accent font-semibold">{{ __('hardcoded_search.flights.direct_badge') }}</span>
                                    <div class="relative w-full my-1.5 flex items-center">
                                        <div class="h-0.5 w-full bg-border-card"></div>
                                        <svg class="size-4 text-accent absolute inset-x-0 mx-auto transform -rotate-45" viewBox="0 0 24 24" fill="currentColor"><path d="M21 16v-2l-8-5V3.5c0-.83-.67-1.5-1.5-1.5S10 2.67 10 3.5V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                                    </div>
                                    <span class="text-[10px] text-muted">2h 30m</span>
                                </div>

                                <div class="text-center">
                                    <span class="font-mono text-2xl font-bold text-heading block">{{ $destCode }}</span>
                                    <span class="text-[11px] text-muted block mt-0.5">
                                        {{ madar_field($airportsList[$destCode] ?? [], 'city', app()->getLocale(), $destCode) }}
                                    </span>
                                </div>
                            </div>

                            {{-- Flight Features --}}
                            <div class="flex flex-wrap items-center gap-2 text-[10px] text-muted pb-4 border-b border-border-subtle">
                                <span class="flex items-center gap-1">
                                    <span>🧳</span>
                                    <span>{{ __('hardcoded_search.flights.feature.baggage') }}</span>
                                </span>
                                <span>·</span>
                                <span class="flex items-center gap-1">
                                    <span>🍽️</span>
                                    <span>{{ __('hardcoded_search.flights.feature.meal') }}</span>
                                </span>
                                <span>·</span>
                                <span class="flex items-center gap-1">
                                    <span>⚡</span>
                                    <span>{{ __('hardcoded_search.flights.feature.instant') }}</span>
                                </span>
                            </div>

                            {{-- Price & CTA --}}
                            <div class="mt-4 flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] text-muted block">{{ __('hardcoded_search.flights.price_per_person') }}</span>
                                    <span class="font-mono text-lg font-bold text-heading">
                                        {{ madar_display_money($priceAmount, $currencyCode) }}
                                        <span class="text-xs font-sans font-normal text-muted">{{ $currencyCode }}</span>
                                    </span>
                                </div>

                                @if (\Illuminate\Support\Facades\Route::has('flight-offers.show'))
                                    <a href="{{ route('flight-offers.show', $flight) }}"
                                       class="btn-primary !py-2 !px-4 text-xs font-bold">
                                        <span>{{ __('hardcoded_search.flights.details_cta') }}</span>
                                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                    </a>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================
         04 — THE 4 AVIATION PILLARS (EDITORIAL EXPERIENCES)
         ======================================================== --}}
    <section class="editorial-section relative overflow-hidden bg-carbon text-white border-y border-border-card py-14 sm:py-20" aria-labelledby="aviation-pillars-title">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-40 -top-40 size-[36rem] rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-40 bottom-0 size-[32rem] rounded-full border border-tech/20 bg-tech/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative">
            <div class="max-w-2xl">
                <span class="section-index !text-accent">02 · PRIVATE AVIATION SPECTRUM</span>
                <h2 id="aviation-pillars-title" class="type-section mt-2 !text-white">
                    {{ __('hardcoded_search.flights.pillars.title') }}
                </h2>
                <p class="section-lede mt-2 !text-white/75">
                    {{ __('hardcoded_search.flights.pillars.lede') }}
                </p>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Pillar 1 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        ✈️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.flights.pillar.commercial.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.flights.pillar.commercial.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.flights.pillar.commercial.highlight') }}
                    </div>
                </div>

                {{-- Pillar 2 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🛩️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.flights.pillar.charter.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.flights.pillar.charter.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.flights.pillar.charter.highlight') }}
                    </div>
                </div>

                {{-- Pillar 3 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🛂
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.flights.pillar.fast_track.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.flights.pillar.fast_track.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.flights.pillar.fast_track.highlight') }}
                    </div>
                </div>

                {{-- Pillar 4 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🌐
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.flights.pillar.multi_city.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.flights.pillar.multi_city.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.flights.pillar.multi_city.highlight') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         05 — THE MADAR AVIATION PRIVILEGE (EXCLUSIVE ADVANTAGES)
         ======================================================== --}}
    <section class="editorial-section py-14 sm:py-20" aria-labelledby="aviation-privileges-title">
        <div class="container-madar">
            <div class="text-center max-w-2xl mx-auto">
                <span class="section-index">03 · AIR TRAVEL PRIVILEGES</span>
                <h2 id="aviation-privileges-title" class="type-section mt-2 text-heading">
                    {{ __('hardcoded_search.flights.privileges.title') }}
                </h2>
                <p class="section-lede mt-2 text-muted">
                    {{ __('hardcoded_search.flights.privileges.lede') }}
                </p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Privilege 1 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        🛋️
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.flights.privilege.lounge.title') }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.flights.privilege.lounge.copy') }}
                    </p>
                </div>

                {{-- Privilege 2 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        🧳
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.flights.privilege.baggage.title') }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.flights.privilege.baggage.copy') }}
                    </p>
                </div>

                {{-- Privilege 3 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        🔄
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.flights.privilege.flexibility.title') }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.flights.privilege.flexibility.copy') }}
                    </p>
                </div>

                {{-- Privilege 4 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        👨‍✈️
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.flights.privilege.advisor.title') }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.flights.privilege.advisor.copy') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         06 — PRIVATE JET CHARTER & VIP CALLOUT BANNER
         ======================================================== --}}
    <section class="container-madar mb-16">
        <div class="relative overflow-hidden rounded-3xl bg-carbon text-white border border-border-card p-8 sm:p-12 lg:p-16">
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <x-responsive-image image="flight-above-clouds" :alt="''" sizes="50vw" class="absolute -end-20 inset-y-0 w-1/2 object-cover opacity-25 hidden lg:block" />
                <div class="absolute inset-0 bg-gradient-to-r from-carbon via-carbon/90 to-transparent [dir=rtl]:bg-gradient-to-l"></div>
                <div class="absolute -start-32 -top-32 size-80 rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            </div>

            <div class="relative z-10 max-w-2xl">
                <span class="section-index !text-accent">04 · PRIVATE JET CHARTERS</span>
                <h2 class="type-section mt-3 !text-white !text-2xl sm:!text-3xl">
                    {{ __('hardcoded_search.flights.charter.title') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/80">
                    {{ __('hardcoded_search.flights.charter.copy') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary">
                            <span>{{ __('hardcoded_search.flights.charter.quote_cta') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                        <a href="{{ route('booking.create', ['service_type' => 'flight']) }}" class="btn border border-white/30 bg-white/5 px-6 py-3 text-sm font-bold text-white hover:border-accent hover:text-accent transition-all">
                            <span>{{ __('hardcoded_search.flights.charter.group_cta') }}</span>
                        </a>
                    @endif
                </div>

                <div class="mt-6 flex items-center gap-3 text-xs text-white/60">
                    <span class="flex items-center gap-1">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        <span>{{ __('hardcoded_search.flights.charter.ready') }}</span>
                    </span>
                    <span>·</span>
                    <span>{{ __('hardcoded_search.flights.charter.permits') }}</span>
                </div>
            </div>
        </div>
    </section>
@endsection
