@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.hotels.search.title') . ' — ' . __('messages.brand.live_atelier'))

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
        $defaultCheckIn = now()->addDays(3)->format('Y-m-d');
        $defaultCheckOut = now()->addDays(7)->format('Y-m-d');
    @endphp

    {{-- ========================================================
         01 — GRAND CINEMATIC HERO & ATELIER SANCTUARIES SHOWCASE
         ======================================================== --}}
    <section class="relative isolate overflow-hidden bg-carbon text-white py-14 sm:py-20 lg:py-24 border-b border-border-card" aria-labelledby="hotels-hero-title">
        {{-- High-Resolution Background Photography --}}
        <div class="pointer-events-none absolute inset-0 -z-20 overflow-hidden" aria-hidden="true">
            <x-responsive-image image="hotel-grand-lobby"
                                :alt="''"
                                sizes="100vw"
                                class="size-full object-cover opacity-35 scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/80 to-carbon/40"></div>
            <div class="absolute inset-0 bg-radial at-center from-transparent via-carbon/50 to-carbon/90"></div>
        </div>

        {{-- Ambient Orbit Background Glows --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-32 -top-32 size-[32rem] rounded-full border border-accent/15 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-32 bottom-0 size-[28rem] rounded-full border border-forest/20 bg-forest/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative z-10">
            <div class="max-w-3xl">
                {{-- Live Telemetry Beacon Badge --}}
                <div class="inline-flex items-center gap-2.5 rounded-full border border-accent/40 bg-carbon/85 px-4 py-1.5 backdrop-blur-md shadow-xl">
                    <span class="relative flex size-2.5">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex size-2.5 rounded-full bg-accent"></span>
                    </span>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-accent">
                        MADAR PRIVATE SANCTUARIES · 2026 COLLECTION
                    </p>
                </div>

                {{-- Grand Editorial Headline --}}
                <h1 id="hotels-hero-title" class="hero-title mt-5">
                    {{ __('messages.editorial.hotels.title') }}
                </h1>

                {{-- Persuasive Editorial Copy --}}
                <p class="hero-subtitle max-w-2xl text-white/85">
                    {{ __('hardcoded_search.hotels.hero_copy') }}
                </p>

                {{-- Atelier Reassurance Privileges Tags --}}
                <div class="mt-6 flex flex-wrap items-center gap-3 text-xs font-semibold text-white/80">
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.hotels.privilege.hotels') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.hotels.privilege.upgrades') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.hotels.privilege.breakfast') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_search.hotels.privilege.concierge') }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         02 — THE ATELIER STAY BOOKING CONSOLE (FLOATING DOCK)
         ======================================================== --}}
    <div class="container-madar relative z-20 -mt-10 sm:-mt-14 mb-14">
        <div class="rounded-3xl border border-border-card bg-surface/95 p-6 shadow-2xl backdrop-blur-xl sm:p-8 lg:p-10 transition-all">
            {{-- Console Header --}}
            <div class="flex flex-col gap-2 pb-6 border-b border-border-subtle sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3">
                    <span class="inline-flex size-10 items-center justify-center rounded-2xl bg-accent/15 text-accent shadow-inner">
                        <svg class="size-5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16M9 7h1M9 11h1M9 15h1M14 7h1M14 11h1M14 15h1"/></svg>
                    </span>
                    <div>
                        <h2 class="font-display text-lg font-bold text-heading sm:text-xl">{{ __('messages.hotels.search.portal_title') }}</h2>
                        <p class="text-xs text-muted">{{ __('messages.hotels.search.portal_subtitle') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-2 text-xs font-mono font-bold text-accent">
                    <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>ATELIER DESK READY</span>
                </div>
            </div>

            {{-- Booking Form --}}
            <form method="POST" action="{{ route('hotels.results') }}" class="mt-6">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-12">
                    {{-- Destination Selection (5 cols) --}}
                    <div class="sm:col-span-2 lg:col-span-5">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="hotel-destination">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8zm0 11a3 3 0 1 1 0-6 3 3 0 0 1 0 6z"/></svg>
                            <span>{{ __('messages.search.destination') }}</span>
                        </label>
                        <select id="hotel-destination" name="destination_id" class="input mt-1.5 h-12 text-sm font-semibold" required>
                            <option value="">{{ __('messages.admin.form.select') }} — {{ __('hardcoded_search.hotels.destination_hint') }}</option>
                            @foreach (($destinations ?? collect()) as $option)
                                <option value="{{ $option->id }}" @selected((string) $old('destination_id') === (string) $option->id)>
                                    {{ madar_field($option, 'title') }} @if($option->country) · {{ madar_field($option->country, 'name') }} @endif
                                </option>
                            @endforeach
                        </select>
                        @error('destination_id')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Check-in Date (2 cols) --}}
                    <div class="lg:col-span-2">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="check_in">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>{{ __('messages.search.check_in') }}</span>
                        </label>
                        <input id="check_in" name="check_in" type="date" value="{{ $old('check_in', $defaultCheckIn) }}" min="{{ now()->format('Y-m-d') }}" class="input mt-1.5 h-12 text-sm font-semibold" required>
                        @error('check_in')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Check-out Date (2 cols) --}}
                    <div class="lg:col-span-2">
                        <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="check_out">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>{{ __('messages.search.check_out') }}</span>
                        </label>
                        <input id="check_out" name="check_out" type="date" value="{{ $old('check_out', $defaultCheckOut) }}" min="{{ now()->addDay()->format('Y-m-d') }}" class="input mt-1.5 h-12 text-sm font-semibold" required>
                        @error('check_out')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    {{-- Rooms & Guests (3 cols) --}}
                    <div class="lg:col-span-3 grid grid-cols-3 gap-2">
                        <div>
                            <label class="control-label text-[11px] font-bold text-heading" for="rooms">
                                <span>{{ __('messages.search.rooms') }}</span>
                            </label>
                            <input id="rooms" name="rooms" type="number" min="1" max="10" value="{{ $old('rooms', 1) }}" class="input mt-1.5 h-12 text-center text-sm font-bold" required>
                            @error('rooms')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="control-label text-[11px] font-bold text-heading" for="adults">
                                <span>{{ __('messages.common.adults') }}</span>
                            </label>
                            <input id="adults" name="adults" type="number" min="1" max="20" value="{{ $old('adults', 2) }}" class="input mt-1.5 h-12 text-center text-sm font-bold" required>
                            @error('adults')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="control-label text-[11px] font-bold text-heading" for="children">
                                <span>{{ __('messages.common.children') }}</span>
                            </label>
                            <input id="children" name="children" type="number" min="0" max="20" value="{{ $old('children', 0) }}" class="input mt-1.5 h-12 text-center text-sm font-bold">
                            @error('children')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Actions Bar --}}
                <div class="mt-8 pt-6 border-t border-border-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" class="btn-primary h-12 px-8 text-sm font-bold shadow-lg shadow-accent/25 hover:shadow-accent/40">
                            <span>{{ __('hardcoded_search.hotels.search_submit') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </button>
                        @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                            <a class="btn border border-border-card bg-surface-elevated px-5 h-12 inline-flex items-center text-xs font-bold text-heading hover:border-accent hover:text-accent transition-all"
                               href="{{ route('booking.create', ['service_type' => 'hotel']) }}">
                                <span>{{ __('hardcoded_search.hotels.concierge_cta') }}</span>
                            </a>
                        @endif
                    </div>

                    {{-- Reassurance Tags --}}
                    <div class="flex items-center gap-4 text-[11px] font-medium text-muted">
                        <span class="flex items-center gap-1">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                            <span>{{ __('hardcoded_search.hotels.badge.secure') }}</span>
                        </span>
                        <span class="hidden sm:inline text-border-subtle">|</span>
                        <span class="flex items-center gap-1">
                            <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                            <span>{{ __('hardcoded_search.hotels.badge.flexible') }}</span>
                        </span>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- ========================================================
         03 — CURATED SANCTUARIES (FEATURED DATABASE HOTELS)
         ======================================================== --}}
    @if (($featuredHotels ?? collect())->count() > 0)
        <section class="editorial-section py-10 sm:py-14" aria-labelledby="curated-hotels-title">
            <div class="container-madar">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="section-index">01 · PRIVATE RESIDENCES</span>
                        <h2 id="curated-hotels-title" class="type-section mt-2 text-heading">
                            {{ __('hardcoded_search.hotels.curated.title') }}
                        </h2>
                        <p class="section-lede mt-2 text-muted max-w-2xl">
                            {{ __('hardcoded_search.hotels.curated.lede') }}
                        </p>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="rounded-full bg-accent/15 border border-accent/30 px-3 py-1 text-xs font-bold text-accent">
                            {{ __('hardcoded_search.hotels.retreat_count', ['count' => $featuredHotels->count()]) }}
                        </span>
                    </div>
                </div>

                {{-- Hotels Grid --}}
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featuredHotels as $hotel)
                        <x-stay-card :hotel="$hotel" variant="grid" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ========================================================
         04 — THE 4 SANCTUARIES ARCHETYPES (EDITORIAL PILLARS)
         ======================================================== --}}
    <section class="editorial-section relative overflow-hidden bg-carbon text-white border-y border-border-card py-14 sm:py-20" aria-labelledby="archetypes-title">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-40 -top-40 size-[36rem] rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-40 bottom-0 size-[32rem] rounded-full border border-forest/20 bg-forest/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative">
            <div class="max-w-2xl">
                <span class="section-index !text-accent">02 · CURATED PHILOSOPHY</span>
                <h2 id="archetypes-title" class="type-section mt-2 !text-white">
                    {{ __('hardcoded_search.hotels.archetypes.title') }}
                </h2>
                <p class="section-lede mt-2 !text-white/75">
                    {{ __('hardcoded_search.hotels.archetypes.lede') }}
                </p>
            </div>

            <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Archetype 1 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏛️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.hotels.archetype.heritage.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.hotels.archetype.heritage.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.hotels.archetype.heritage.highlight') }}
                    </div>
                </div>

                {{-- Archetype 2 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏝️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.hotels.archetype.island.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.hotels.archetype.island.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.hotels.archetype.island.highlight') }}
                    </div>
                </div>

                {{-- Archetype 3 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏙️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.hotels.archetype.skyline.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.hotels.archetype.skyline.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.hotels.archetype.skyline.highlight') }}
                    </div>
                </div>

                {{-- Archetype 4 --}}
                <div class="rounded-2xl border border-white/10 bg-white/5 p-6 backdrop-blur-md transition-all hover:border-accent hover:bg-white/10">
                    <div class="inline-flex size-12 items-center justify-center rounded-xl bg-accent/20 text-accent font-mono text-xl font-bold">
                        🏔️
                    </div>
                    <h3 class="font-display text-lg font-bold text-white mt-4">{{ __('hardcoded_search.hotels.archetype.spa.title') }}</h3>
                    <p class="mt-2 text-xs leading-relaxed text-white/70">
                        {{ __('hardcoded_search.hotels.archetype.spa.copy') }}
                    </p>
                    <div class="mt-4 text-[11px] font-bold text-accent">
                        {{ __('hardcoded_search.hotels.archetype.spa.highlight') }}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         05 — THE MADAR ATELIER PRIVILEGE (EXCLUSIVE BENEFITS)
         ======================================================== --}}
    <section class="editorial-section py-14 sm:py-20" aria-labelledby="privileges-title">
        <div class="container-madar">
            <div class="text-center max-w-2xl mx-auto">
                <span class="section-index">03 · EXCLUSIVE PRIVILEGES</span>
                <h2 id="privileges-title" class="type-section mt-2 text-heading">
                    {{ __('hardcoded_search.hotels.privileges.title') }}
                </h2>
                <p class="section-lede mt-2 text-muted">
                    {{ __('hardcoded_search.hotels.privileges.lede') }}
                </p>
            </div>

            <div class="mt-12 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                {{-- Benefit 1 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        👑
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.hotels.privilege.upgrade.title') }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.hotels.privilege.upgrade.copy') }}
                    </p>
                </div>

                {{-- Benefit 2 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        🥐
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.hotels.privilege.breakfast.title') }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.hotels.privilege.breakfast.copy') }}
                    </p>
                </div>

                {{-- Benefit 3 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        💎
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.hotels.privilege.credit.title', ['amount' => madar_display_money(100, 'USD')]) }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.hotels.privilege.credit.copy') }}
                    </p>
                </div>

                {{-- Benefit 4 --}}
                <div class="card p-6 rounded-2xl border border-border-card text-center hover:border-accent hover:shadow-xl transition-all">
                    <div class="size-14 mx-auto rounded-2xl bg-accent/15 border border-accent/30 flex items-center justify-center text-2xl text-accent">
                        🕒
                    </div>
                    <h3 class="font-display text-base font-bold text-heading mt-4">{{ __('hardcoded_search.hotels.privilege.flexible.title') }}</h3>
                    <p class="mt-2 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_search.hotels.privilege.flexible.copy') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         06 — BESPOKE STAY INQUIRY & PRIVATE CONCIERGE CALLOUT
         ======================================================== --}}
    <section class="container-madar mb-16">
        <div class="relative overflow-hidden rounded-3xl bg-carbon text-white border border-border-card p-8 sm:p-12 lg:p-16">
            <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
                <x-responsive-image image="hero-cta" :alt="''" sizes="50vw" class="absolute -end-20 inset-y-0 w-1/2 object-cover opacity-20 hidden lg:block" />
                <div class="absolute inset-0 bg-gradient-to-r from-carbon via-carbon/90 to-transparent [dir=rtl]:bg-gradient-to-l"></div>
                <div class="absolute -start-32 -top-32 size-80 rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            </div>

            <div class="relative z-10 max-w-2xl">
                <span class="section-index !text-accent">04 · BESPOKE ACCOMMODATION</span>
                <h2 class="type-section mt-3 !text-white !text-2xl sm:!text-3xl">
                    {{ __('hardcoded_search.hotels.inquiry.title') }}
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-white/80">
                    {{ __('hardcoded_search.hotels.inquiry.copy') }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary">
                            <span>{{ __('hardcoded_search.hotels.inquiry.advisor_cta') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                        <a href="{{ route('booking.create', ['service_type' => 'hotel']) }}" class="btn border border-white/30 bg-white/5 px-6 py-3 text-sm font-bold text-white hover:border-accent hover:text-accent transition-all">
                            <span>{{ __('hardcoded_search.hotels.inquiry.request_cta') }}</span>
                        </a>
                    @endif
                </div>

                <div class="mt-6 flex items-center gap-3 text-xs text-white/60">
                    <span class="flex items-center gap-1">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        <span>{{ __('hardcoded_search.hotels.inquiry.response') }}</span>
                    </span>
                    <span>·</span>
                    <span>{{ __('hardcoded_search.hotels.inquiry.consultation') }}</span>
                </div>
            </div>
        </div>
    </section>
@endsection
