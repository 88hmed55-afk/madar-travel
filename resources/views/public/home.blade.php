@extends('layouts.app')

@section('title', __('messages.tagline'))

@push('head')
    @if (function_exists('madar_image'))
        <link rel="preload" as="image" href="{{ madar_image('hero-main', 1440) }}"
              imagesrcset="{{ madar_image_srcset('hero-main') }}"
              imagesizes="100vw">
    @endif
@endpush

@section('content')
    @include('components.helpers')

    @php
        $destinations = ($featuredDestinations ?? collect())->values();
        $journeys = ($signaturePackages ?? collect())->values();
        $stays = ($featuredHotels ?? collect())->values();
        $stories = ($recentPosts ?? collect())->values();
        $whyIcons = ['compass', 'shield', 'wallet', 'headset'];
        $serviceIcons = ['visa', 'car', 'shield', 'compass', 'plane', 'ticket'];
        $heroSlides = [
            [
                'image' => 'hero-main',
                'location' => __('messages.hero.slide1.location'),
                'eyebrow' => __('messages.hero.slide1.eyebrow'),
                'title' => __('messages.hero.title'),
                'subtitle' => __('messages.hero.subtitle'),
            ],
            [
                'image' => 'hero-cta',
                'location' => __('messages.hero.slide2.location'),
                'eyebrow' => __('messages.hero.slide2.eyebrow'),
                'title' => __('messages.hero.slide2.title'),
                'subtitle' => __('messages.hero.slide2.subtitle'),
            ],
            [
                'image' => 'hero-secondary',
                'location' => __('messages.hero.slide3.location'),
                'eyebrow' => __('messages.hero.slide3.eyebrow'),
                'title' => __('messages.hero.slide3.title'),
                'subtitle' => __('messages.hero.slide3.subtitle'),
            ],
            [
                'image' => 'destination-santorini',
                'location' => __('messages.hero.slide4.location'),
                'eyebrow' => __('messages.hero.slide4.eyebrow'),
                'title' => __('messages.hero.slide4.title'),
                'subtitle' => __('messages.hero.slide4.subtitle'),
            ],
        ];
    @endphp

    {{-- 01 — SIGNATURE CINEMATIC HERO SLIDER --}}
    <section id="home"
             class="hero-shell relative isolate overflow-hidden text-white"
             aria-labelledby="home-hero-title"
             x-data="{
                active: 0,
                total: {{ count($heroSlides) }},
                timer: null,
                slides: {{ \Illuminate\Support\Js::from($heroSlides) }},
                start() {
                    this.timer = setInterval(() => { this.next(); }, 6000);
                },
                stop() {
                    if (this.timer) { clearInterval(this.timer); this.timer = null; }
                },
                next() {
                    this.active = (this.active + 1) % this.total;
                },
                prev() {
                    this.active = (this.active - 1 + this.total) % this.total;
                },
                goTo(idx) {
                    this.active = idx;
                }
             }"
             x-init="start()"
             x-on:mouseenter="stop()"
             x-on:mouseleave="start()">

        {{-- Cinematic Background Slides with Crossfade and Subtle Zoom --}}
        <div class="absolute inset-0 -z-20 overflow-hidden">
            @foreach ($heroSlides as $idx => $s)
                <div class="absolute inset-0 overflow-hidden transition-opacity duration-1000 ease-in-out"
                     :class="active === {{ $idx }} ? 'opacity-100 z-10' : 'opacity-0 z-0 pointer-events-none'">
                    <div class="size-full overflow-hidden transform transition-transform duration-[7000ms] ease-out"
                         :class="active === {{ $idx }} ? 'scale-105' : 'scale-100'">
                        <x-responsive-image :image="$s['image']"
                                            :alt="''"
                                            :priority="$idx === 0"
                                            sizes="100vw"
                                            class="size-full object-cover" />
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Layered Dark Cinema Overlays --}}
        <div class="absolute inset-0 -z-10 bg-gradient-to-t from-carbon via-carbon/75 to-carbon/40"></div>
        <div class="absolute inset-0 -z-10 bg-radial at-center from-transparent via-carbon/40 to-carbon/90"></div>

        <div class="container-madar relative z-10 flex min-h-[min(840px,calc(100svh-72px))] flex-col justify-between py-8 sm:py-12 lg:py-14">
            <div class="grid flex-1 items-center gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="max-w-3xl lg:col-span-7">
                    {{-- High-tech luxury beacon badge & Location Tag --}}
                    <div class="flex flex-wrap items-center gap-3">
                        <div class="inline-flex items-center gap-2.5 rounded-full border border-accent/40 bg-carbon/85 px-4 py-1.5 backdrop-blur-md shadow-xl">
                            <span class="relative flex size-2.5">
                                <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                                <span class="relative inline-flex size-2.5 rounded-full bg-accent"></span>
                            </span>
                            <p class="text-[11px] font-bold uppercase tracking-widest text-accent"
                               x-text="slides[active].eyebrow">
                                {{ __('messages.hero.slide1.eyebrow') }}
                            </p>
                        </div>

                        <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur-md">
                            <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                            <span x-text="slides[active].location">{{ __('messages.hero.slide1.location') }}</span>
                        </div>
                    </div>

                    {{-- Stable Editorial Title --}}
                    <h1 id="home-hero-title"
                        class="type-display mt-5 !text-white leading-[1.08] tracking-tight">
                        {{ __('messages.hero.title') }}
                    </h1>

                    {{-- Stable Editorial Subtitle --}}
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/85 sm:text-base">
                        {{ __('messages.hero.subtitle') }}
                    </p>

                    {{-- Action CTA Buttons --}}
                    <div class="mt-8 flex flex-wrap gap-4">
                        @if (\Illuminate\Support\Facades\Route::has('packages.index'))
                            <a href="{{ route('packages.index') }}" class="btn-primary">
                                {{ __('messages.hero.cta') }}
                                <span class="flip-icon" aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('destinations.index'))
                            <a href="{{ route('destinations.index') }}" class="btn border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-md transition-all hover:border-accent hover:text-accent hover:bg-white/20">
                                {{ __('messages.hero.secondary') }}
                            </a>
                        @endif
                    </div>

                    {{-- Live Atelier Metrics Cards (4 Rich, Balanced Luxury Cards) --}}
                    <div class="mt-8 grid grid-cols-2 gap-3.5 border-t border-white/15 pt-6 sm:grid-cols-4">
                        {{-- Card 1: Curated Destinations --}}
                        <div class="group relative overflow-hidden rounded-2xl border border-white/15 bg-white/[0.07] p-4 backdrop-blur-md transition-all duration-300 hover:border-accent/60 hover:bg-white/[0.12] hover:-translate-y-1 shadow-lg">
                            <div class="flex items-center justify-between">
                                <span class="flex size-8 items-center justify-center rounded-xl bg-accent/20 text-accent transition-transform group-hover:scale-110">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/></svg>
                                </span>
                                <span class="rounded-full bg-black/40 px-2 py-0.5 font-mono text-[9px] font-bold uppercase tracking-wider text-accent border border-white/10">01</span>
                            </div>
                            <span class="mt-3 block font-display text-2xl font-black text-white tracking-tight sm:text-3xl">{{ __('messages.hero.metric1') }}</span>
                            <p class="mt-1 text-xs font-bold text-white/90">{{ __('messages.destinations.title') }}</p>
                            <p class="mt-1 text-[10px] text-white/60 leading-tight">ملاذات مختارة بعناية فائقة</p>
                        </div>

                        {{-- Card 2: Signature Journeys --}}
                        <div class="group relative overflow-hidden rounded-2xl border border-white/15 bg-white/[0.07] p-4 backdrop-blur-md transition-all duration-300 hover:border-accent/60 hover:bg-white/[0.12] hover:-translate-y-1 shadow-lg">
                            <div class="flex items-center justify-between">
                                <span class="flex size-8 items-center justify-center rounded-xl bg-accent/20 text-accent transition-transform group-hover:scale-110">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="6" width="18" height="15" rx="2"/><path d="M16 6V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><path d="M3 13h18"/></svg>
                                </span>
                                <span class="rounded-full bg-black/40 px-2 py-0.5 font-mono text-[9px] font-bold uppercase tracking-wider text-accent border border-white/10">02</span>
                            </div>
                            <span class="mt-3 block font-display text-2xl font-black text-white tracking-tight sm:text-3xl">{{ __('messages.hero.metric2') }}</span>
                            <p class="mt-1 text-xs font-bold text-white/90">{{ __('messages.journeys.title') }}</p>
                            <p class="mt-1 text-[10px] text-white/60 leading-tight">مسارات حصرية وتجارب فريدة</p>
                        </div>

                        {{-- Card 3: Exceptional Stays --}}
                        <div class="group relative overflow-hidden rounded-2xl border border-white/15 bg-white/[0.07] p-4 backdrop-blur-md transition-all duration-300 hover:border-accent/60 hover:bg-white/[0.12] hover:-translate-y-1 shadow-lg">
                            <div class="flex items-center justify-between">
                                <span class="flex size-8 items-center justify-center rounded-xl bg-accent/20 text-accent transition-transform group-hover:scale-110">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 21h18M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/><path d="M9 9h1M9 13h1M9 17h1M14 9h1M14 13h1M14 17h1"/></svg>
                                </span>
                                <span class="rounded-full bg-black/40 px-2 py-0.5 font-mono text-[9px] font-bold uppercase tracking-wider text-accent border border-white/10">03</span>
                            </div>
                            <span class="mt-3 block font-display text-2xl font-black text-white tracking-tight sm:text-3xl">{{ __('messages.hero.metric3') }}</span>
                            <p class="mt-1 text-xs font-bold text-white/90">{{ __('messages.stays.title') }}</p>
                            <p class="mt-1 text-[10px] text-white/60 leading-tight">منتجعات وأجنحة 5 نجوم</p>
                        </div>

                        {{-- Card 4: Dedicated Concierge --}}
                        <div class="group relative overflow-hidden rounded-2xl border border-accent/30 bg-accent/15 p-4 backdrop-blur-md transition-all duration-300 hover:border-accent hover:bg-accent/25 hover:-translate-y-1 shadow-lg">
                            <div class="flex items-center justify-between">
                                <span class="flex size-8 items-center justify-center rounded-xl bg-accent text-carbon transition-transform group-hover:scale-110">
                                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M18 8a6 6 0 0 0-12 0c0 7 3 9 3 9h6s3-2 3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                                </span>
                                <span class="flex items-center gap-1 rounded-full bg-black/40 px-2 py-0.5 font-mono text-[9px] font-bold text-accent border border-accent/20">
                                    <span class="size-1.5 rounded-full bg-accent animate-ping"></span>
                                    <span>LIVE</span>
                                </span>
                            </div>
                            <span class="mt-3 block font-display text-2xl font-black text-accent tracking-tight sm:text-3xl">{{ __('messages.hero.metric4') }}</span>
                            <p class="mt-1 text-xs font-bold text-white">{{ __('messages.footer.help') }}</p>
                            <p class="mt-1 text-[10px] text-white/70 leading-tight">كونسيرج مباشر خطوة بخطوة</p>
                        </div>
                    </div>
                </div>

                {{-- Intelligent Search Pod: opens into an organised panel --}}
                <div class="lg:col-span-5">
                    <div class="hero-panel" x-data="madarSearch('packages')">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between p-2">
                            <div class="flex flex-1 gap-1" role="tablist" aria-label="{{ __('messages.search.title') }}">
                                @foreach (['packages', 'flights', 'hotels'] as $tab)
                                    <button type="button" role="tab" class="search-tab"
                                            x-on:click="select('{{ $tab }}')"
                                            x-bind:aria-selected="tab === '{{ $tab }}' ? 'true' : 'false'"
                                            x-bind:class="{ 'search-tab-active': tab === '{{ $tab }}' }">
                                        {{ __('messages.search.tab.'.$tab) }}
                                    </button>
                                @endforeach
                            </div>
                            <button type="button" class="btn-accent btn-sm shrink-0"
                                    x-on:click="toggle()"
                                    x-bind:aria-expanded="open ? 'true' : 'false'"
                                    x-text="open ? {{ \Illuminate\Support\Js::from(__('messages.common.close')) }} : {{ \Illuminate\Support\Js::from(__('messages.hero.search_open')) }}">
                            </button>
                        </div>

                        <div x-cloak x-show="open" x-transition.opacity.duration.200ms class="mt-3 border-t border-white/15 pt-3">
                            <p class="mb-3 px-2 text-[11px] text-white/60">{{ __('messages.hero.search_hint') }}</p>

                            <div class="search-panel" x-show="open && tab === 'packages'" role="tabpanel">
                                <form method="GET" action="{{ route('packages.index') }}" class="grid gap-3 sm:grid-cols-2">
                                    <div class="sm:col-span-2">
                                        <x-field name="q" :label="__('messages.search.where')" :placeholder="__('messages.search.placeholder.destination')" class="search-control" />
                                    </div>
                                    <div>
                                        <label class="label" for="hero-package-destination">{{ __('messages.search.destination') }}</label>
                                        <select id="hero-package-destination" name="destination" class="input search-control">
                                            <option value="">{{ __('messages.common.all') }}</option>
                                            @foreach ($destinations as $option)
                                                <option value="{{ $option->id }}">{{ madar_field($option, 'title') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="label" for="hero-package-duration">{{ __('messages.packages.filter.duration') }}</label>
                                        <select id="hero-package-duration" name="duration" class="input search-control">
                                            <option value="">{{ __('messages.packages.any_duration') }}</option>
                                            @foreach ([3, 5, 7, 10, 14] as $days)
                                                <option value="{{ $days }}">{{ $days }} {{ __('messages.common.days') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="sm:col-span-2">
                                        <button type="submit" class="btn-primary w-full">{{ __('messages.search.button') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="search-panel" x-cloak x-show="open && tab === 'flights'" role="tabpanel">
                                <form method="POST" action="{{ route('flights.search') }}" class="grid gap-3 sm:grid-cols-2">
                                    @csrf
                                    <div>
                                        <label class="label" for="hero-trip-type">{{ __('messages.search.trip_type') }}</label>
                                        <select id="hero-trip-type" name="trip_type" class="input search-control">
                                            <option value="one_way">{{ __('messages.search.one_way') }}</option>
                                            <option value="round_trip">{{ __('messages.search.round_trip') }}</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="label" for="hero-cabin">{{ __('messages.search.cabin') }}</label>
                                        <select id="hero-cabin" name="cabin" class="input search-control">
                                            <option value="economy">{{ __('messages.search.cabin.economy') }}</option>
                                            <option value="premium">{{ __('messages.search.cabin.premium') }}</option>
                                            <option value="business">{{ __('messages.search.cabin.business') }}</option>
                                            <option value="first">{{ __('messages.search.cabin.first') }}</option>
                                        </select>
                                    </div>
                                    <x-field name="origin" :label="__('messages.search.origin')" :placeholder="__('messages.search.placeholder.airport')" required class="search-control" />
                                    <x-field name="destination" :label="__('messages.common.destination')" :placeholder="__('messages.search.placeholder.airport')" required class="search-control" />
                                    <x-field name="departure_date" type="date" :label="__('messages.search.departure_date')" required class="search-control" />
                                    <x-field name="return_date" type="date" :label="__('messages.search.return_date')" class="search-control" />
                                    <div class="sm:col-span-2">
                                        <x-field name="passenger_mix[adults]" type="number" :label="__('messages.common.adults')" :value="1" min="1" required class="search-control" />
                                    </div>
                                    <div class="sm:col-span-2">
                                        <button type="submit" class="btn-primary w-full">{{ __('messages.search.button') }}</button>
                                    </div>
                                </form>
                            </div>

                            <div class="search-panel" x-cloak x-show="open && tab === 'hotels'" role="tabpanel">
                                <form method="POST" action="{{ route('hotels.search') }}" class="grid gap-3 sm:grid-cols-2">
                                    @csrf
                                    <div class="sm:col-span-2">
                                        <label class="label" for="hero-hotel-destination">{{ __('messages.search.destination') }}</label>
                                        <select id="hero-hotel-destination" name="destination_id" class="input search-control" required>
                                            <option value="">{{ __('messages.admin.form.select') }}</option>
                                            @foreach ($destinations as $option)
                                                <option value="{{ $option->id }}">{{ madar_field($option, 'title') }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <x-field name="check_in" type="date" :label="__('messages.search.check_in')" required class="search-control" />
                                    <x-field name="check_out" type="date" :label="__('messages.search.check_out')" required class="search-control" />
                                    <x-field name="rooms_count" type="number" :label="__('messages.search.rooms')" :value="1" min="1" required class="search-control" />
                                    <x-field name="guest_mix[adults]" type="number" :label="__('messages.common.adults')" :value="2" min="1" required class="search-control" />
                                    <div class="sm:col-span-2">
                                        <button type="submit" class="btn-primary w-full">{{ __('messages.search.button') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Slider Navigation Controls and Progress Indicators --}}
            <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-white/15 pt-4">
                {{-- Arrow buttons & Slide Index --}}
                <div class="flex items-center gap-3">
                    <button type="button"
                            x-on:click="prev()"
                            class="inline-flex size-9 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-md transition-all hover:border-accent hover:text-accent hover:bg-white/20 cursor-pointer"
                            aria-label="{{ __('messages.hero.prev') }}">
                        <span class="flip-icon text-sm" aria-hidden="true">&larr;</span>
                    </button>
                    <button type="button"
                            x-on:click="next()"
                            class="inline-flex size-9 items-center justify-center rounded-full border border-white/20 bg-white/10 text-white backdrop-blur-md transition-all hover:border-accent hover:text-accent hover:bg-white/20 cursor-pointer"
                            aria-label="{{ __('messages.hero.next') }}">
                        <span class="flip-icon text-sm" aria-hidden="true">&rarr;</span>
                    </button>
                    <span class="font-mono text-xs font-bold text-accent ms-2">
                        <span x-text="String(active + 1).padStart(2, '0')"></span> / <span x-text="String(total).padStart(2, '0')"></span>
                    </span>
                </div>

                {{-- Interactive Slide Progress Bars --}}
                <div class="flex items-center gap-2 flex-1 max-w-xs mx-4">
                    <template x-for="(s, i) in slides" :key="i">
                        <button type="button"
                                x-on:click="goTo(i)"
                                class="h-1.5 flex-1 rounded-full transition-all duration-300 cursor-pointer"
                                :class="active === i ? 'bg-accent shadow-glow' : 'bg-white/20 hover:bg-white/40'">
                        </button>
                    </template>
                </div>

                <p class="type-meta !text-accent">{{ __('messages.brand.live_atelier') }}</p>
            </div>
        </div>
    </section>

    {{-- 02 — CURATED DESTINATIONS ATELIER --}}
    <section id="curated-destinations" class="editorial-section relative overflow-hidden" aria-labelledby="curated-title">
        <div class="container-madar">
            <span class="section-index">02</span>
            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-3xl">
                    <p class="eyebrow">{{ __('messages.curated.eyebrow') }}</p>
                    <h2 id="curated-title" class="section-title mt-1.5">{{ __('messages.curated.title') }}</h2>
                    <p class="section-lede !mt-2">{{ __('messages.curated.subtitle') }}</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('destinations.index'))
                    <a href="{{ route('destinations.index') }}" class="link shrink-0 text-sm font-bold">
                        {{ __('messages.common.view_all') }} ({{ $destinations->count() }}) <span aria-hidden="true">&rarr;</span>
                    </a>
                @endif
            </div>

            @if ($destinations->count() > 0)
                {{-- Luxury Premier Duo Showcase (Top Tier, No Gaps) --}}
                <div class="mt-6 grid gap-6 lg:grid-cols-12">
                    {{-- Grand Showcase 1 --}}
                    @if ($destinations->get(0))
                        @php
                            $d1 = $destinations->get(0);
                            $d1Slug = madar_field($d1, 'slug', app()->getLocale(), (string) $d1->slug);
                            $d1Country = $d1->city?->country ? madar_field($d1->city->country, 'name') : '';
                        @endphp
                        <div class="group relative overflow-hidden rounded-2xl border border-border-card bg-surface shadow-lg transition-all duration-500 hover:border-accent hover:-translate-y-1 lg:col-span-7">
                            <a href="{{ route('destinations.show', $d1Slug) }}" class="block">
                                <div class="relative aspect-[16/10] sm:aspect-[16/9] w-full overflow-hidden bg-sand">
                                    <x-responsive-image :image="$d1->coverMedia ?? 'destination-sanaa'"
                                                        :alt="madar_field($d1, 'title')"
                                                        sizes="(max-width: 1024px) 100vw, 58vw"
                                                        class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/40 to-transparent"></div>

                                    <div class="absolute inset-x-0 top-0 flex items-center justify-between p-5">
                                        <span class="rounded-full bg-accent/20 border border-accent/40 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-accent backdrop-blur-md">
                                            {{ __('messages.hero.signature_label') }}
                                        </span>
                                        <span class="rounded-full bg-black/40 px-3 py-1 font-mono text-xs text-white/90 backdrop-blur-md">
                                            {{ __('messages.hero.coordinate_label') }}
                                        </span>
                                    </div>

                                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 text-white">
                                        @if ($d1Country)
                                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-accent">{{ $d1Country }}</p>
                                        @endif
                                        <h3 class="mt-1.5 font-display text-2xl font-black text-white sm:text-3xl">{{ madar_field($d1, 'title') }}</h3>
                                        <p class="mt-2 line-clamp-2 text-xs sm:text-sm text-white/80 leading-relaxed">{{ madar_field($d1, 'summary', app()->getLocale(), '') }}</p>
                                        <div class="mt-4 flex items-center justify-between">
                                            <span class="text-xs font-semibold text-accent flex items-center gap-1.5">
                                                <span>{{ __('messages.hero.best_time', ['period' => madar_field($d1, 'best_time', app()->getLocale(), __('messages.common.not_available'))]) }}</span>
                                            </span>
                                            <span class="btn-primary btn-sm">
                                                {{ __('messages.common.view_details') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endif

                    {{-- Grand Showcase 2 --}}
                    @if ($destinations->get(1))
                        @php
                            $d2 = $destinations->get(1);
                            $d2Slug = madar_field($d2, 'slug', app()->getLocale(), (string) $d2->slug);
                            $d2Country = $d2->city?->country ? madar_field($d2->city->country, 'name') : '';
                        @endphp
                        <div class="group relative overflow-hidden rounded-2xl border border-border-card bg-surface shadow-lg transition-all duration-500 hover:border-accent hover:-translate-y-1 lg:col-span-5">
                            <a href="{{ route('destinations.show', $d2Slug) }}" class="block">
                                <div class="relative aspect-[16/10] sm:aspect-[16/9] lg:aspect-auto lg:h-full w-full overflow-hidden bg-sand min-h-[320px]">
                                    <x-responsive-image :image="$d2->coverMedia ?? 'destination-maldives'"
                                                        :alt="madar_field($d2, 'title')"
                                                        sizes="(max-width: 1024px) 100vw, 42vw"
                                                        class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/40 to-transparent"></div>

                                    <div class="absolute inset-x-0 top-0 flex items-center justify-between p-5">
                                        <span class="rounded-full bg-white/20 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-white backdrop-blur-md">
                                            {{ __('messages.hero.mood_label') }}
                                        </span>
                                        <span class="rounded-full bg-black/40 px-3 py-1 font-mono text-xs text-white/90 backdrop-blur-md">
                                            {{ __('messages.hero.coordinate_label') }}
                                        </span>
                                    </div>

                                    <div class="absolute inset-x-0 bottom-0 p-6 sm:p-8 text-white">
                                        @if ($d2Country)
                                            <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-accent">{{ $d2Country }}</p>
                                        @endif
                                        <h3 class="mt-1.5 font-display text-2xl font-black text-white">{{ madar_field($d2, 'title') }}</h3>
                                        <p class="mt-2 line-clamp-2 text-xs text-white/80 leading-relaxed">{{ madar_field($d2, 'summary', app()->getLocale(), '') }}</p>
                                        <div class="mt-4 flex items-center justify-between">
                                            <span class="text-xs font-semibold text-white/90">
                                                {{ __('messages.hero.best_time', ['period' => madar_field($d2, 'best_time', app()->getLocale(), __('messages.common.not_available'))]) }}
                                            </span>
                                            <span class="inline-flex size-8 items-center justify-center rounded-full bg-accent text-carbon transition-transform group-hover:scale-110">
                                                <span class="flip-icon text-xs font-bold" aria-hidden="true">&rarr;</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endif
                </div>

                {{-- Secondary Seamless Mosaic Tier (4 Balanced Columns, No Empty Gaps) --}}
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($destinations->slice(2, 4) as $dest)
                        @php
                            $dSlug = madar_field($dest, 'slug', app()->getLocale(), (string) $dest->slug);
                            $dCountry = $dest->city?->country ? madar_field($dest->city->country, 'name') : '';
                        @endphp
                        <div class="group relative overflow-hidden rounded-2xl border border-border-card bg-surface shadow-sm transition-all duration-300 hover:border-accent hover:-translate-y-1">
                            <a href="{{ route('destinations.show', $dSlug) }}" class="block">
                                <div class="relative aspect-[4/3] w-full overflow-hidden bg-sand">
                                    <x-responsive-image :image="$dest->coverMedia ?? 'destination-santorini'"
                                                        :alt="madar_field($dest, 'title')"
                                                        sizes="(max-width: 640px) 100vw, 25vw"
                                                        class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/30 to-transparent"></div>

                                    <div class="absolute inset-x-0 bottom-0 p-5 text-white">
                                        @if ($dCountry)
                                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-accent">{{ $dCountry }}</p>
                                        @endif
                                        <h4 class="mt-1 font-display text-lg font-bold text-white group-hover:text-accent transition-colors">{{ madar_field($dest, 'title') }}</h4>
                                        <div class="mt-2.5 flex items-center justify-between text-xs text-white/80">
                                            <span>{{ madar_field($dest, 'best_time', app()->getLocale(), __('messages.common.not_available')) }}</span>
                                            <span class="text-accent flex items-center gap-1 font-semibold">
                                                <span>{{ __('messages.hero.explore') }}</span>
                                                <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            @else
                <x-empty-state :message="__('messages.home.empty')" />
            @endif
        </div>
    </section>

    {{-- 03 — MADAR PLANETARY ATELIER (Interactive 3D Three.js Globe & Flight Arcs) --}}
    <section id="planetary-atelier" class="editorial-section relative overflow-hidden bg-[var(--surface-elevated)] border-y border-[var(--border-card)]" aria-labelledby="globe-title">
        <div class="container-madar relative">
            <span class="section-index">03</span>
            <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-3xl">
                    <p class="eyebrow">{{ __('messages.globe.eyebrow') }}</p>
                    <h2 id="globe-title" class="type-editorial mt-1.5">{{ __('messages.globe.title') }}</h2>
                    <p class="section-lede !mt-2">{{ __('messages.globe.subtitle') }}</p>
                </div>
                <div class="inline-flex items-center gap-2 rounded-full border border-[var(--border-accent)] bg-[var(--surface)] px-4 py-1.5 text-xs font-bold text-[var(--accent-gold)] shadow-sm">
                    <span class="size-2 rounded-full bg-[var(--accent-gold)] animate-pulse"></span>
                    <span>{{ __('messages.globe.drag_hint') }}</span>
                </div>
            </div>

            <div class="mt-6 grid gap-6 lg:grid-cols-12 lg:items-center">
                {{-- Three.js Canvas Container (8 cols) --}}
                <div class="relative overflow-hidden rounded-3xl border border-[var(--border-card)] bg-[#121513] shadow-2xl lg:col-span-8 aspect-[16/11] sm:aspect-[16/10] flex items-center justify-center">
                    <canvas id="madar-globe-canvas" class="size-full cursor-grab active:cursor-grabbing"></canvas>

                    {{-- Subtle UI Overlay Controls --}}
                    <div class="absolute inset-x-0 bottom-4 flex items-center justify-between px-6 pointer-events-none">
                        <span class="font-mono text-[10px] tracking-widest text-white/50 uppercase">MADAR ORBITAL PROJECTION · EPSG:4326</span>
                        <span class="font-mono text-[10px] tracking-widest text-[var(--accent-gold)] font-bold">THREE.JS ENGINE</span>
                    </div>
                </div>

                {{-- Interactive Concierge HUD Panel (4 cols) --}}
                <div class="lg:col-span-4 flex flex-col gap-4">
                    <div id="madar-globe-hud" class="rounded-2xl border border-[var(--border-card)] bg-[var(--surface)] p-5 shadow-xl transition-all duration-300">
                        <div class="flex items-center justify-between border-b border-[var(--border-subtle)] pb-3">
                            <span class="type-meta">{{ __('messages.globe.coordinates') }}</span>
                            <span data-hud-coords class="font-mono text-xs font-bold text-[var(--accent-gold)]">36.3932° N, 25.4615° E</span>
                        </div>
                        <div class="mt-4">
                            <span data-hud-tag class="inline-block text-[11px] font-bold text-[var(--text-muted)] uppercase tracking-wider">ملاذ كلاسيكي · استرخاء</span>
                            <h3 data-hud-name class="mt-1 font-display text-xl font-bold text-[var(--text-heading)]">سانتوريني، اليونان</h3>
                            <div class="mt-3 flex items-baseline justify-between">
                                <span class="text-xs text-[var(--text-muted)]">{{ __('messages.globe.starting_from') }}</span>
                                <span data-hud-price class="font-display text-2xl font-extrabold text-[var(--accent-gold)]">$1,850</span>
                            </div>
                            <div class="mt-5">
                                <a data-hud-link href="{{ route('destinations.index') }}" class="btn-primary w-full text-center">
                                    <span>{{ __('messages.globe.explore_dest') }}</span>
                                    <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    {{-- Quick Hub Selection Rail --}}
                    <div class="rounded-2xl border border-[var(--border-subtle)] bg-[var(--surface)]/70 p-4 backdrop-blur-md">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[var(--text-muted)]">{{ __('messages.globe.hubs') }}</p>
                        <div class="mt-2.5 flex flex-wrap gap-1.5">
                            <span class="rounded-lg border border-[var(--border-card)] bg-[var(--surface-elevated)] px-2.5 py-1 text-[11px] font-bold text-[var(--text-heading)]">سانتوريني</span>
                            <span class="rounded-lg border border-[var(--border-card)] bg-[var(--surface-elevated)] px-2.5 py-1 text-[11px] font-bold text-[var(--text-heading)]">طوكيو</span>
                            <span class="rounded-lg border border-[var(--border-card)] bg-[var(--surface-elevated)] px-2.5 py-1 text-[11px] font-bold text-[var(--text-heading)]">الألب</span>
                            <span class="rounded-lg border border-[var(--border-card)] bg-[var(--surface-elevated)] px-2.5 py-1 text-[11px] font-bold text-[var(--text-heading)]">سقطرى</span>
                            <span class="rounded-lg border border-[var(--border-card)] bg-[var(--surface-elevated)] px-2.5 py-1 text-[11px] font-bold text-[var(--text-heading)]">البتراء</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 04 — DISCOVER BY MOOD (MADAR ORBIT, DB-linked) --}}
    <section id="discover-mood" class="editorial-section relative overflow-hidden bg-carbon text-white border-y border-border-card" aria-labelledby="mood-title">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -end-40 -top-40 size-[36rem] rounded-full border border-accent/15"></div>
        </div>
        <div class="container-madar relative">
            <div class="grid gap-6 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <span class="section-index !text-accent">04</span>
                    <p class="eyebrow mt-2 !text-accent">{{ __('messages.mood.eyebrow') }}</p>
                    <h2 id="mood-title" class="type-editorial mt-1.5 !text-white">{{ __('messages.mood.title') }}</h2>
                </div>
                <p class="section-lede !text-white/70 lg:col-span-5">{{ __('messages.mood.subtitle') }}</p>
            </div>

            @if (count($moods ?? []) > 0)
                <div class="mt-6" x-data="madarMood('{{ $moods[0]['slug'] }}')">
                    <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-7">
                        @foreach ($moods as $mood)
                            <button type="button"
                                    class="mood-tile group aspect-[3/4] text-start sm:aspect-[4/5] cursor-pointer"
                                    x-on:click="select('{{ $mood['slug'] }}')"
                                    x-bind:aria-pressed="mood === '{{ $mood['slug'] }}' ? 'true' : 'false'"
                                    x-bind:class="mood === '{{ $mood['slug'] }}' ? 'ring-2 ring-accent ring-offset-2 ring-offset-carbon' : 'opacity-85 hover:opacity-100'">
                                <x-responsive-image :image="$mood['image']"
                                                    :alt="__('messages.mood.'.$mood['slug'])"
                                                    sizes="(max-width: 640px) 50vw, 14vw"
                                                    class="size-full" />
                                <span class="absolute inset-x-0 bottom-0 z-10 p-3 sm:p-4">
                                    <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-accent">0{{ $loop->iteration }}</span>
                                    <span class="mt-1 block text-xs font-bold leading-tight text-white sm:text-sm">{{ __('messages.mood.'.$mood['slug']) }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <p class="mt-5 text-[11px] text-white/50">{{ __('messages.mood.hint') }}</p>

                    <div class="mt-6 rounded-2xl border border-white/15 bg-white/5 p-6 backdrop-blur-md">
                        @foreach ($moods as $mood)
                            @php
                                $moodPackage = $mood['package'];
                                $moodSlug = madar_field($moodPackage, 'slug', app()->getLocale(), (string) $moodPackage->slug);
                            @endphp
                            <div x-cloak x-show="mood === '{{ $mood['slug'] }}'"
                                 x-transition.opacity.duration.200ms>
                                <div class="grid gap-5 md:grid-cols-12 md:items-center">
                                    <div class="md:col-span-3">
                                        <p class="type-meta !text-accent">{{ __('messages.mood.'.$mood['slug']) }}</p>
                                        <p class="mt-1.5 text-xs text-white/70">{{ __('messages.mood.'.$mood['slug'].'.text') }}</p>
                                        <p class="mt-2 text-[11px] text-white/50">{{ $mood['count'] }} {{ __('messages.mood.count') }}</p>
                                    </div>
                                    <div class="md:col-span-6">
                                        <p class="type-card !text-white text-lg font-bold">{{ madar_field($moodPackage, 'title') }}</p>
                                        @if ($moodPackage->destination)
                                            <p class="mt-1 text-xs text-accent">{{ madar_field($moodPackage->destination, 'title') }}</p>
                                        @endif
                                    </div>
                                    <div class="md:col-span-3 md:text-end">
                                        <a href="{{ route('packages.show', $moodSlug) }}" class="btn-primary btn-sm">
                                            {{ __('messages.mood.open') }}
                                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="mt-8 text-white/60">{{ __('messages.home.empty') }}</p>
            @endif
        </div>
    </section>

    <div class="container-madar">
        {{-- 05 — SIGNATURE JOURNEYS --}}
        <section id="signature-journeys" class="editorial-section" aria-labelledby="journeys-title">
            <span class="section-index">05</span>
            <div class="mt-2 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('messages.journeys.eyebrow') }}</p>
                    <h2 id="journeys-title" class="section-title mt-1.5">{{ __('messages.journeys.title') }}</h2>
                    <p class="section-lede !mt-2">{{ __('messages.journeys.subtitle') }}</p>
                </div>

                {{-- High-Quality Visual Dispatch Pill in the empty space beside text --}}
                <div class="flex flex-wrap items-center gap-4">
                    <div class="flex items-center gap-3 rounded-2xl border border-[var(--border-card)] bg-[var(--surface)] p-2 pe-4 shadow-sm">
                        <div class="relative size-12 overflow-hidden rounded-xl bg-sand">
                            <x-responsive-image image="hero-secondary"
                                                :alt="''"
                                                sizes="48px"
                                                class="size-full object-cover" />
                        </div>
                        <div>
                            <span class="block text-[10px] font-bold uppercase tracking-wider text-[var(--accent-gold)]">موسم 2026 الحصري</span>
                            <span class="block text-xs font-bold text-[var(--text-heading)]">مسارات مدروسة بعناية</span>
                        </div>
                    </div>

                    @if (\Illuminate\Support\Facades\Route::has('packages.index'))
                        <a href="{{ route('packages.index') }}" class="link shrink-0 text-sm font-bold">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                    @endif
                </div>
            </div>

            @if ($journeys->count() > 0)
                @php $feature = $journeys->first(); @endphp
                <div class="journey-feature mt-6 lg:grid-cols-12 overflow-hidden rounded-3xl border border-border-card shadow-2xl">
                    {{-- Left: Main Journey Cinema Panorama (6 cols) --}}
                    <div class="relative aspect-[4/3] bg-sand reveal-image lg:col-span-6 lg:aspect-auto lg:min-h-[480px]" data-image-skeleton>
                        <x-responsive-image :image="$feature->media?->first()?->media ?? $feature->destination?->coverMedia ?? null"
                                            :alt="madar_field($feature, 'title')"
                                            sizes="(max-width: 1024px) 100vw, 50vw"
                                            class="size-full object-cover" />
                        <div class="absolute inset-0 bg-gradient-to-t from-carbon/70 via-transparent to-transparent lg:hidden"></div>
                        <div class="absolute top-4 start-4">
                            <span class="rounded-full bg-accent text-carbon px-3 py-1 font-mono text-[10px] font-black uppercase tracking-wider shadow-lg">
                                SIGNATURE JOURNEY
                            </span>
                        </div>
                    </div>

                    {{-- Right: Content Split into Text + High-Resolution Portrait Photo beside it (6 cols) --}}
                    <div class="relative z-10 flex flex-col justify-center bg-carbon p-6 text-white sm:p-8 lg:col-span-6 lg:p-10">
                        <div class="grid gap-6 sm:grid-cols-12 sm:items-center">
                            {{-- Text Column (7 cols) --}}
                            <div class="sm:col-span-7 flex flex-col justify-center">
                                <div class="flex items-center gap-2">
                                    <span class="rounded-full bg-accent/20 border border-accent/40 px-3 py-1 font-mono text-[10px] font-bold uppercase tracking-wider text-accent">
                                        {{ __('messages.journeys.feature_label') }} · 01
                                    </span>
                                    <span class="text-[11px] font-bold text-white/70">موسم 2026 الحصري</span>
                                </div>
                                <h3 class="type-editorial mt-3 !text-white !text-2xl sm:!text-3xl leading-snug">{{ madar_field($feature, 'title') }}</h3>
                                <p class="mt-3 text-xs sm:text-sm leading-relaxed text-white/75">{{ madar_field($feature, 'summary', app()->getLocale(), '') }}</p>

                                <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] text-white/70">
                                    @if ($feature->destination)
                                        <span class="chip !border-white/20 !bg-white/10 !text-white">{{ madar_field($feature->destination, 'title') }}</span>
                                    @endif
                                    <span class="chip !border-white/20 !bg-white/10 !text-white">{{ $feature->duration_days }} {{ __('messages.common.days') }}</span>
                                </div>

                                <div class="mt-6 flex flex-wrap items-center gap-3">
                                    <a href="{{ route('packages.show', madar_field($feature, 'slug', app()->getLocale(), (string) $feature->slug)) }}"
                                       class="btn-primary text-xs sm:text-sm">
                                        {{ __('messages.journeys.detail') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                    </a>
                                </div>
                            </div>

                            {{-- High-Resolution Experiential Photo directly beside the text (5 cols) --}}
                            <div class="sm:col-span-5 flex flex-col gap-2.5">
                                <div class="group relative overflow-hidden rounded-2xl border border-white/20 bg-sand aspect-[3/4] shadow-2xl">
                                    <x-responsive-image :image="$feature->media?->skip(1)?->first()?->media ?? $feature->destination?->coverMedia ?? 'hero-secondary'"
                                                        :alt="madar_field($feature, 'title')"
                                                        sizes="(max-width: 640px) 100vw, 25vw"
                                                        class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/20 to-transparent"></div>
                                    <div class="absolute inset-x-0 bottom-0 p-3 text-white">
                                        <span class="block text-[9px] font-bold uppercase tracking-wider text-accent">لقطة حصرية من المسار</span>
                                        <p class="text-xs font-bold text-white leading-tight">تجارب ضيافة خاصة وملاذات غير معلنة</p>
                                    </div>
                                </div>
                                <div class="rounded-xl border border-white/15 bg-white/5 p-2 text-center backdrop-blur-md">
                                    <p class="text-[10px] font-semibold text-accent">✦ شامل الطيران، الفندق 5★، والمرشد</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @if ($journeys->count() > 1)
                    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($journeys->slice(1, 3) as $package)
                            <x-package-card :package="$package" :variant="$loop->first ? 'wide' : 'standard'" />
                        @endforeach
                    </div>
                    @if ($journeys->count() > 4)
                        <div class="mt-5 grid gap-5 sm:grid-cols-2">
                            @foreach ($journeys->slice(4, 2) as $package)
                                <x-package-card :package="$package" variant="standard" />
                            @endforeach
                        </div>
                    @endif
                @endif
            @else
                <x-empty-state :message="__('messages.home.empty')" />
            @endif
        </section>
    </div>

    {{-- 06 — EXCEPTIONAL STAYS (SMART ATELIER LUXURY HOTEL SHOWCASE) --}}
    <section id="exceptional-stays" class="editorial-section bg-surface/50 border-y border-border-card" aria-labelledby="stays-title"
             x-data="{ activeCategory: 'all', selectedStay: 0 }">
        <div class="container-madar">
            <span class="section-index">06</span>

            <div class="mt-2 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="eyebrow">{{ __('messages.stays.eyebrow') }}</p>
                    <h2 id="stays-title" class="section-title mt-1.5">{{ __('messages.stays.title') }}</h2>
                    <p class="section-lede !mt-2">{{ __('messages.stays.subtitle') }}</p>
                </div>

                {{-- Smart Experience Filter Tabs --}}
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                            x-on:click="activeCategory = 'all'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition-all cursor-pointer"
                            :class="activeCategory === 'all' ? 'bg-[var(--accent-gold)] text-white shadow-md' : 'border border-[var(--border-card)] bg-[var(--surface)] text-[var(--text-muted)] hover:border-[var(--accent-gold)] hover:text-[var(--text-heading)]'">
                        ✦ الملاذات المختارة
                    </button>
                    <button type="button"
                            x-on:click="activeCategory = 'villas'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition-all cursor-pointer"
                            :class="activeCategory === 'villas' ? 'bg-[var(--accent-gold)] text-white shadow-md' : 'border border-[var(--border-card)] bg-[var(--surface)] text-[var(--text-muted)] hover:border-[var(--accent-gold)] hover:text-[var(--text-heading)]'">
                        🏖️ فيلات شاطئية
                    </button>
                    <button type="button"
                            x-on:click="activeCategory = 'alpine'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition-all cursor-pointer"
                            :class="activeCategory === 'alpine' ? 'bg-[var(--accent-gold)] text-white shadow-md' : 'border border-[var(--border-card)] bg-[var(--surface)] text-[var(--text-muted)] hover:border-[var(--accent-gold)] hover:text-[var(--text-heading)]'">
                        ⛰️ ملاذات جبلية
                    </button>
                    @if (\Illuminate\Support\Facades\Route::has('hotels.search'))
                        <a href="{{ route('hotels.search') }}" class="link ms-2 text-xs font-bold">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                    @endif
                </div>
            </div>

            @if ($stays->count() > 0)
                @php $leadStay = $stays->first(); @endphp
                {{-- Master Lead Stay Showcase (Grand Cinematic Atelier Feature) --}}
                <div class="mt-8 overflow-hidden rounded-3xl border border-border-card bg-surface shadow-xl grid lg:grid-cols-12">
                    {{-- Visual Cinema Column (7 cols) --}}
                    <div class="relative aspect-[16/10] sm:aspect-[16/9] lg:aspect-auto lg:h-full lg:col-span-7 bg-sand min-h-[380px] overflow-hidden group">
                        <x-responsive-image :image="$leadStay->coverMedia ?? 'destination-maldives'"
                                            :alt="madar_field($leadStay, 'name')"
                                            sizes="(max-width: 1024px) 100vw, 58vw"
                                            class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                        <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/30 to-transparent"></div>

                        {{-- Top Floating Meta Badges --}}
                        <div class="absolute inset-x-0 top-0 flex items-center justify-between p-5">
                            <span class="rounded-full bg-accent/90 px-3 py-1 font-mono text-[10px] font-black uppercase tracking-wider text-carbon shadow-md">
                                PREMIER 5-STAR SELECTION
                            </span>
                            @if ($leadStay->city)
                                <span class="rounded-full bg-black/50 border border-white/20 px-3 py-1 text-xs font-bold text-white backdrop-blur-md">
                                    {{ madar_field($leadStay->city, 'name') }}
                                </span>
                            @endif
                        </div>

                        {{-- Inset Suite Snapshot & Room Highlights --}}
                        <div class="absolute inset-x-0 bottom-0 p-6 text-white">
                            <div class="flex items-center gap-1.5 text-accent mb-2">
                                @for ($s = 0; $s < 5; $s++)
                                    <svg class="size-4 fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                @endfor
                                <span class="ms-1 font-mono text-xs font-bold">5.0 / 5.0 LUXURY RATING</span>
                            </div>
                            <h3 class="font-display text-2xl font-black text-white sm:text-3xl">{{ madar_field($leadStay, 'name') }}</h3>
                            <p class="mt-2 text-xs sm:text-sm text-white/80 line-clamp-2 leading-relaxed">أجنحة خاصة مصممة لتجربة استرخاء لا تُضاهى، متضمنة كافة الخدمات الفندقية الراقية.</p>
                        </div>
                    </div>

                    {{-- Concierge Privileges & Booking Column (5 cols) --}}
                    <div class="p-6 sm:p-8 lg:col-span-5 flex flex-col justify-between bg-surface">
                        <div>
                            <div class="flex items-center justify-between border-b border-border-subtle pb-4">
                                <span class="type-meta">مزايا كونسيرج مدار الفندقية</span>
                                <span class="rounded-full bg-[var(--accent-gold)]/15 px-2.5 py-0.5 font-mono text-[10px] font-bold text-[var(--accent-gold)]">GUARANTEED</span>
                            </div>

                            {{-- 4 Live Atelier Privileges Grid --}}
                            <div class="mt-5 grid grid-cols-2 gap-3 text-xs">
                                <div class="rounded-xl border border-border-card bg-[var(--surface-elevated)] p-3">
                                    <span class="text-base">🍳</span>
                                    <p class="mt-1 font-bold text-heading">إفطار يومي فاخر</p>
                                    <p class="text-[10px] text-muted">لشخصين طوال الإقامة</p>
                                </div>
                                <div class="rounded-xl border border-border-card bg-[var(--surface-elevated)] p-3">
                                    <span class="text-base">💎</span>
                                    <p class="mt-1 font-bold text-heading">ترقية مجانية</p>
                                    <p class="text-[10px] text-muted">حسب التوفر عند الوصول</p>
                                </div>
                                <div class="rounded-xl border border-border-card bg-[var(--surface-elevated)] p-3">
                                    <span class="text-base">🛎️</span>
                                    <p class="mt-1 font-bold text-heading">خدمة بتلر 24/7</p>
                                    <p class="text-[10px] text-muted">مساعد شخصي لراحتك</p>
                                </div>
                                <div class="rounded-xl border border-border-card bg-[var(--surface-elevated)] p-3">
                                    <span class="text-base">🕒</span>
                                    <p class="mt-1 font-bold text-heading">تسجيل وصول مرن</p>
                                    <p class="text-[10px] text-muted">تسجيل مبكر ومغادرة متأخرة</p>
                                </div>
                            </div>
                        </div>

                        {{-- Pricing and Action Section --}}
                        <div class="mt-8 border-t border-border-subtle pt-6">
                            <div class="flex items-baseline justify-between mb-4">
                                <div>
                                    <span class="text-xs text-muted block">{{ __('messages.common.per_night') }}</span>
                                    <x-price :amount="$leadStay->price_from" :currency="$leadStay->currency?->code ?? config('madar.base_currency', 'YER')" size="lg" />
                                </div>
                                <span class="text-[11px] font-semibold text-emerald-600 bg-emerald-500/10 px-2.5 py-1 rounded-full border border-emerald-500/20">
                                    ✓ شامل الضرائب والمزايا
                                </span>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3">
                                @if ($leadStay->offer && \Illuminate\Support\Facades\Route::has('hotels.show'))
                                    <a href="{{ route('hotels.show', $leadStay->offer->id) }}" class="btn-primary flex-1 text-center">
                                        {{ __('messages.cta.stay') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                    </a>
                                @else
                                    <a href="{{ route('contact.create') }}" class="btn-primary flex-1 text-center">
                                        {{ __('messages.cta.stay') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                    </a>
                                @endif
                                <a href="{{ route('contact.create') }}" class="btn border border-border-card text-heading hover:border-accent hover:text-accent px-4 py-2.5 text-xs font-bold text-center">
                                    طلب تخصيص جناح
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Secondary Handpicked Stays Gallery (Balanced 4-Column Grid) --}}
                @if ($stays->count() > 1)
                    <div class="mt-8">
                        <div class="flex items-center justify-between mb-4">
                            <h4 class="font-display text-base font-bold text-heading">ملاذات أخرى مرشحة لك</h4>
                            <span class="text-xs text-muted">{{ $stays->count() - 1 }} إقامات مختارة</span>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                            @foreach ($stays->slice(1, 4) as $stay)
                                @php
                                    $stayCurrency = $stay->currency?->code ?: config('madar.base_currency', 'YER');
                                    $stayOffer = $stay->offer ?? null;
                                    $stayCity = $stay->city ? madar_field($stay->city, 'name') : '';
                                @endphp
                                <div class="group relative overflow-hidden rounded-2xl border border-border-card bg-surface shadow-sm transition-all duration-300 hover:border-accent hover:-translate-y-1">
                                    <a href="{{ $stayOffer && \Illuminate\Support\Facades\Route::has('hotels.show') ? route('hotels.show', $stayOffer->id) : route('contact.create') }}" class="block">
                                        <div class="relative aspect-[16/10] w-full overflow-hidden bg-sand">
                                            <x-responsive-image :image="$stay->coverMedia ?? null"
                                                                :alt="madar_field($stay, 'name')"
                                                                sizes="(max-width: 640px) 100vw, 25vw"
                                                                class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                                            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/30 to-transparent"></div>

                                            <div class="absolute inset-x-0 top-0 p-3 flex items-center justify-between">
                                                @if ($stayCity)
                                                    <span class="rounded-full bg-black/60 px-2.5 py-0.5 text-[10px] font-bold text-white backdrop-blur-md">
                                                        {{ $stayCity }}
                                                    </span>
                                                @endif
                                                <div class="flex items-center gap-0.5 text-accent">
                                                    @for ($st = 0; $st < 5; $st++)
                                                        <svg class="size-3 fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                                    @endfor
                                                </div>
                                            </div>

                                            <div class="absolute inset-x-0 bottom-0 p-4 text-white">
                                                <h5 class="font-display text-sm font-bold text-white group-hover:text-accent transition-colors line-clamp-1">{{ madar_field($stay, 'name') }}</h5>
                                                <div class="mt-2 flex items-center justify-between border-t border-white/20 pt-2 text-xs">
                                                    <span class="font-bold text-accent">
                                                        {{ madar_money($stay->price_from, $stayCurrency) }}
                                                        <span class="text-[9px] text-white/70 font-normal">/ ليلة</span>
                                                    </span>
                                                    <span class="inline-flex size-6 items-center justify-center rounded-full bg-accent text-carbon group-hover:scale-110 transition-transform">
                                                        <span class="flip-icon text-[10px] font-bold" aria-hidden="true">&rarr;</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            @else
                <x-empty-state :message="__('messages.home.empty')" />
            @endif
        </div>
    </section>

    <div class="container-madar">
        {{-- 07 — TRAVEL YOUR WAY --}}
        <section id="travel-your-way" class="editorial-section" aria-labelledby="way-title">
            <span class="section-index">07</span>
            <x-section-heading :title="__('messages.way.title')"
                               :subtitle="__('messages.way.subtitle')"
                               :eyebrow="__('messages.way.eyebrow')"
                               class="!mt-2" />

            @if (($services ?? collect())->count() > 0)
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        @php
                            $serviceDescription = madar_field($service, 'description', app()->getLocale(), '');
                            $icon = $serviceIcons[$loop->index % count($serviceIcons)];
                        @endphp
                        <article class="card p-6 reveal hover:border-accent hover:-translate-y-1 transition-all duration-300" style="--stagger-index: {{ $loop->index }}">
                            <span class="inline-flex size-11 items-center justify-center rounded-xl bg-accent/15 text-accent shadow-sm" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                                    @if ($icon === 'visa')
                                        <rect x="3" y="5" width="18" height="14" rx="2"/><path d="M7 10h6M7 14h10M16 9.5c1.6 0 2.8 1.1 2.8 2.5s-1.2 2.5-2.8 2.5h-1v-5h1Z"/>
                                    @elseif ($icon === 'car')
                                        <path d="M5 16h14M7 16l1.2-5h7.6L17 16"/><circle cx="8" cy="17.5" r="1.5"/><circle cx="16" cy="17.5" r="1.5"/>
                                    @elseif ($icon === 'plane')
                                        <path d="m3 14 8-2 3-7 2 1-1.5 6.5 5 1.5v2l-5.5-.5L11 19l-2-.5 1-4.5-7 1Z"/>
                                    @elseif ($icon === 'ticket')
                                        <path d="M4 8a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v2a2 2 0 0 0 0 4v2a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-2a2 2 0 0 0 0-4V8Z"/><path d="M13 6v12" stroke-dasharray="2 2"/>
                                    @elseif ($icon === 'shield')
                                        <path d="M12 3 5 6v5c0 4.4 3 8.3 7 10 4-1.7 7-5.6 7-10V6l-7-3Z"/><path d="m9 12 2 2 4-4"/>
                                    @else
                                        <circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5 5-2Z"/>
                                    @endif
                                </svg>
                            </span>
                            <h3 class="type-card mt-4 text-heading">{{ madar_field($service, 'name') }}</h3>
                            @if ($serviceDescription !== '')
                                <p class="muted mt-2 line-clamp-3 text-xs leading-relaxed">{{ $serviceDescription }}</p>
                            @endif
                            @if (($service->default_fee ?? null) !== null)
                                <div class="mt-4 border-t border-border-card pt-4">
                                    <x-price :amount="$service->default_fee" :currency="$service->currency?->code" />
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            @if (($flightRoutes ?? collect())->count() > 0)
                <div class="mt-12 border-t border-border-card pt-8">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="type-meta !text-accent">{{ __('messages.way.flights.title') }}</p>
                            <p class="muted mt-1 max-w-2xl text-xs">{{ __('messages.way.flights.text') }}</p>
                        </div>
                        @if (\Illuminate\Support\Facades\Route::has('flights.search'))
                            <a href="{{ route('flights.search') }}" class="link text-sm font-bold">{{ __('messages.search.tab.flights') }} <span aria-hidden="true">&rarr;</span></a>
                        @endif
                    </div>
                    <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($flightRoutes as $route)
                            @php
                                $originLabel = app()->getLocale() === 'ar' ? ($route->origin_ar ?: $route->origin) : ($route->origin_en ?: $route->origin);
                                $destinationLabel = app()->getLocale() === 'ar' ? ($route->destination_ar ?: $route->destination) : ($route->destination_en ?: $route->destination);
                            @endphp
                            <div class="card p-5 reveal hover:border-accent hover:-translate-y-1 transition-all duration-300" style="--stagger-index: {{ $loop->index }}">
                                <div class="flex items-center justify-between">
                                    <span class="rounded-full bg-accent/15 px-2.5 py-0.5 font-mono text-[10px] font-bold text-accent">{{ $route->carrier }}</span>
                                    <span class="text-[10px] font-mono text-muted">{{ $route->flight_no }}</span>
                                </div>
                                <div class="mt-4 flex items-center justify-between gap-3">
                                    <p class="font-display text-base font-bold text-heading">{{ $originLabel }}</p>
                                    <div class="flex flex-1 items-center gap-1.5 text-accent" aria-hidden="true">
                                        <span class="h-px flex-1 bg-accent/40"></span>
                                        <svg class="size-4 flip-icon" viewBox="0 0 24 24" fill="currentColor"><path d="m3 14 8-2 3-7 2 1-1.5 6.5 5 1.5v2l-5.5-.5L11 19l-2-.5 1-4.5-7 1Z"/></svg>
                                        <span class="h-px flex-1 bg-accent/40"></span>
                                    </div>
                                    <p class="font-display text-base font-bold text-heading">{{ $destinationLabel }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="muted mt-4 text-[11px]">{{ __('messages.way.note') }}</p>
                </div>
            @endif
        </section>
    </div>

    {{-- 08 — WHY MADAR --}}
    <section id="why-madar" class="editorial-section bg-carbon text-white border-y border-border-card" aria-labelledby="why-title">
        <div class="container-madar grid gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-5">
                <span class="section-index !text-accent">08</span>
                <p class="eyebrow mt-4 !text-accent">{{ __('messages.why.eyebrow') }}</p>
                <h2 id="why-title" class="type-editorial mt-2 !text-white">{{ __('messages.why.title') }}</h2>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-white/70">{{ __('messages.why.subtitle') }}</p>
                <x-orbit-mark class="mt-8 size-20 text-accent/80" />
            </div>
            <div class="lg:col-span-7">
                <ul class="divide-y divide-white/10 border-y border-white/10">
                    @foreach ($whyIcons as $index => $icon)
                        @php $number = $loop->iteration; @endphp
                        <li class="grid gap-3 py-5 reveal sm:grid-cols-12 sm:items-start" style="--stagger-index: {{ $index }}">
                            <span class="type-meta !text-accent sm:col-span-2">0{{ $number }}</span>
                            <div class="sm:col-span-10">
                                <h3 class="type-card !text-white">{{ __('messages.home.why.'.$number.'.title') }}</h3>
                                <p class="mt-1.5 max-w-2xl text-xs leading-relaxed text-white/60">{{ __('messages.home.why.'.$number.'.text') }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <div class="container-madar">
        {{-- 09 — THE JOURNEY PROCESS --}}
        <section id="journey-process" class="editorial-section" aria-labelledby="process-title">
            <span class="section-index">09</span>
            <x-section-heading :title="__('messages.process.title')"
                               :subtitle="__('messages.process.subtitle')"
                               :eyebrow="__('messages.process.eyebrow')"
                               class="!mt-2" />

            <div class="process-rail mt-10">
                @for ($i = 1; $i <= 4; $i++)
                    <article class="process-step text-center reveal" style="--stagger-index: {{ $i }}">
                        <div class="mx-auto flex size-12 items-center justify-center border-2 border-accent bg-carbon text-sm font-black text-accent shadow-md" style="border-radius: 50%">0{{ $i }}</div>
                        <h3 class="type-card mt-4 text-heading">{{ __('messages.process.'.$i.'.title') }}</h3>
                        <p class="muted mx-auto mt-2 max-w-xs text-xs leading-relaxed">{{ __('messages.process.'.$i.'.text') }}</p>
                    </article>
                @endfor
            </div>
        </section>

        {{-- 10 — SPECIAL OFFERS --}}
        @if (($activeOffers ?? collect())->count() > 0)
            <section id="special-offers" class="editorial-section" aria-labelledby="offers-title">
                <span class="section-index">10</span>
                <x-section-heading :title="__('messages.offers.title')"
                                   :subtitle="__('messages.offers.subtitle')"
                                   :eyebrow="__('messages.offers.eyebrow')"
                                   route="offers.index"
                                   :actionLabel="__('messages.common.view_all')"
                                   class="!mt-2" />
                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-12">
                    @foreach ($activeOffers as $coupon)
                        <div class="reveal {{ $loop->first ? 'sm:col-span-2 lg:col-span-6' : 'lg:col-span-3' }}" style="--stagger-index: {{ $loop->index }}">
                            <x-offer-card :coupon="$coupon" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- 11 — TRAVEL STORIES (MADAR EDITORIAL JOURNAL & DISPATCH ATELIER) --}}
    <section id="travel-stories" class="editorial-section relative overflow-hidden bg-carbon text-white border-y border-border-card" aria-labelledby="stories-title"
             x-data="{ activeFilter: 'all', dossierRequested: false }">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-40 -top-40 size-[36rem] rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-40 bottom-0 size-[32rem] rounded-full border border-forest/20 bg-forest/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative">
            <span class="section-index !text-accent">11</span>

            <div class="mt-2 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="eyebrow !text-accent">{{ __('messages.stories.eyebrow') }}</p>
                    <h2 id="stories-title" class="type-editorial mt-1.5 !text-white">{{ __('messages.stories.title') }}</h2>
                    <p class="section-lede !text-white/70 !mt-2">{{ __('messages.stories.subtitle') }}</p>
                </div>

                {{-- Interactive Reading Category Filters --}}
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button"
                            x-on:click="activeFilter = 'all'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition-all cursor-pointer"
                            :class="activeFilter === 'all' ? 'bg-accent text-carbon font-black shadow-md' : 'border border-white/20 bg-white/5 text-white/80 hover:border-accent hover:text-white'">
                        ✦ كافة المقالات
                    </button>
                    <button type="button"
                            x-on:click="activeFilter = 'heritage'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition-all cursor-pointer"
                            :class="activeFilter === 'heritage' ? 'bg-accent text-carbon font-black shadow-md' : 'border border-white/20 bg-white/5 text-white/80 hover:border-accent hover:text-white'">
                        🏛️ تراث واستكشاف
                    </button>
                    <button type="button"
                            x-on:click="activeFilter = 'guides'"
                            class="rounded-full px-4 py-1.5 text-xs font-bold transition-all cursor-pointer"
                            :class="activeFilter === 'guides' ? 'bg-accent text-carbon font-black shadow-md' : 'border border-white/20 bg-white/5 text-white/80 hover:border-accent hover:text-white'">
                        🧭 أدلة السفر
                    </button>
                    @if (\Illuminate\Support\Facades\Route::has('blog.index'))
                        <a href="{{ route('blog.index') }}" class="link ms-2 text-xs font-bold !text-accent hover:underline">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                    @endif
                </div>
            </div>

            @if ($stories->count() > 0)
                {{-- Master Magazine Lead Cover Feature (Grand Cinematic Spread) --}}
                @if ($stories->get(0))
                    @php
                        $leadStory = $stories->get(0);
                        $leadSlug = madar_field($leadStory, 'slug', app()->getLocale(), (string) $leadStory->slug);
                    @endphp
                    <article class="mt-8 group relative overflow-hidden rounded-3xl border border-white/15 bg-surface-glass shadow-2xl transition-all duration-500 hover:border-accent">
                        <a href="{{ route('blog.show', $leadSlug) }}" class="block">
                            <div class="relative aspect-[16/9] sm:aspect-[21/9] w-full overflow-hidden bg-sand min-h-[340px]">
                                <x-responsive-image :image="$leadStory->coverMedia ?? 'hero-secondary'"
                                                    :alt="madar_field($leadStory, 'title')"
                                                    sizes="(max-width: 1024px) 100vw, 100vw"
                                                    class="size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                                <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/50 to-transparent"></div>

                                {{-- Floating Editorial Badge & Reading Metadata --}}
                                <div class="absolute inset-x-0 top-0 p-5 sm:p-6 flex items-center justify-between">
                                    <div class="flex items-center gap-2">
                                        <span class="rounded-full bg-accent text-carbon px-3 py-1 font-mono text-[10px] font-black uppercase tracking-wider shadow-md">
                                            قصة الغلاف التحريرية
                                        </span>
                                        <span class="rounded-full bg-black/50 border border-white/20 px-3 py-1 font-mono text-[10px] text-white/90 backdrop-blur-md">
                                            العدد الفصلي 2026
                                        </span>
                                    </div>
                                    <span class="flex items-center gap-1.5 rounded-full bg-black/50 border border-white/20 px-3 py-1 text-xs text-accent backdrop-blur-md">
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                                        <span>5 دقائق قراءة</span>
                                    </span>
                                </div>

                                {{-- Editorial Story Details & Pull-Quote --}}
                                <div class="absolute inset-x-0 bottom-0 p-6 sm:p-10 text-white">
                                    <div class="max-w-3xl">
                                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-accent">تقرير استكشافي ميداني</p>
                                        <h3 class="mt-2 font-display text-2xl font-black text-white sm:text-4xl group-hover:text-accent transition-colors leading-tight">
                                            {{ madar_field($leadStory, 'title') }}
                                        </h3>
                                        <p class="mt-3 text-xs sm:text-sm text-white/80 line-clamp-2 max-w-2xl leading-relaxed">
                                            تحليلات وتجارب ميدانية توثق روح الوجهة، من عادات الضيافة الأصيلة إلى مسارات الاستكشاف غير المطروقة.
                                        </p>
                                        <div class="mt-5 flex flex-wrap items-center gap-4">
                                            <span class="btn-primary btn-sm">
                                                قراءة القصة الكاملة <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                            </span>
                                            <span class="text-xs text-white/60 font-mono">
                                                {{ $leadStory->published_at ? madar_date_label($leadStory->published_at) : 'تحديث حصري' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </article>
                @endif

                {{-- Smart 3-Column Magazine Stack (Secondary Stories + Exclusive Dossier Download Widget) --}}
                <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    {{-- Secondary Story 1 --}}
                    @if ($stories->get(1))
                        @php
                            $s1 = $stories->get(1);
                            $s1Slug = madar_field($s1, 'slug', app()->getLocale(), (string) $s1->slug);
                        @endphp
                        <article class="group relative overflow-hidden rounded-2xl border border-white/15 bg-white/5 p-4 backdrop-blur-md transition-all duration-300 hover:border-accent hover:-translate-y-1 shadow-lg flex flex-col justify-between">
                            <a href="{{ route('blog.show', $s1Slug) }}" class="block">
                                <div class="relative aspect-[16/10] w-full overflow-hidden rounded-xl bg-sand mb-4">
                                    <x-responsive-image :image="$s1->coverMedia ?? 'blog-travel-planning'"
                                                        :alt="madar_field($s1, 'title')"
                                                        sizes="(max-width: 640px) 100vw, 33vw"
                                                        class="size-full object-cover transition-transform duration-700 group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-carbon/80 via-transparent to-transparent"></div>
                                    <span class="absolute top-3 start-3 rounded-full bg-accent/90 px-2.5 py-0.5 text-[10px] font-bold text-carbon">
                                        دليل استكشاف
                                    </span>
                                </div>
                                <h4 class="font-display text-base font-bold text-white group-hover:text-accent transition-colors line-clamp-2">
                                    {{ madar_field($s1, 'title') }}
                                </h4>
                                <p class="mt-2 text-xs text-white/70 line-clamp-2 leading-relaxed">
                                    رؤى عملية وتوصيات حصرية من استشاريي مدار لضمان الاستمتاع بأدق تفاصيل وجهتك.
                                </p>
                            </a>
                            <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-3 text-xs text-white/60">
                                <span>{{ $s1->published_at ? madar_date_label($s1->published_at) : 'مقال حصري' }}</span>
                                <span class="text-accent flex items-center gap-1 font-semibold group-hover:underline">
                                    <span>قراءة</span> <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                </span>
                            </div>
                        </article>
                    @endif

                    {{-- Secondary Story 2 --}}
                    @if ($stories->get(2))
                        @php
                            $s2 = $stories->get(2);
                            $s2Slug = madar_field($s2, 'slug', app()->getLocale(), (string) $s2->slug);
                        @endphp
                        <article class="group relative overflow-hidden rounded-2xl border border-white/15 bg-white/5 p-4 backdrop-blur-md transition-all duration-300 hover:border-accent hover:-translate-y-1 shadow-lg flex flex-col justify-between">
                            <a href="{{ route('blog.show', $s2Slug) }}" class="block">
                                <div class="relative aspect-[16/10] w-full overflow-hidden rounded-xl bg-sand mb-4">
                                    <x-responsive-image :image="$s2->coverMedia ?? 'destination-tokyo'"
                                                        :alt="madar_field($s2, 'title')"
                                                        sizes="(max-width: 640px) 100vw, 33vw"
                                                        class="size-full object-cover transition-transform duration-700 group-hover:scale-105" />
                                    <div class="absolute inset-0 bg-gradient-to-t from-carbon/80 via-transparent to-transparent"></div>
                                    <span class="absolute top-3 start-3 rounded-full bg-accent/90 px-2.5 py-0.5 text-[10px] font-bold text-carbon">
                                        أسرار الضيافة
                                    </span>
                                </div>
                                <h4 class="font-display text-base font-bold text-white group-hover:text-accent transition-colors line-clamp-2">
                                    {{ madar_field($s2, 'title') }}
                                </h4>
                                <p class="mt-2 text-xs text-white/70 line-clamp-2 leading-relaxed">
                                    تجارب ملهمة تستعرض أسرار الفنادق التاريخية وقوائم التذوق العالمية المختارة.
                                </p>
                            </a>
                            <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-3 text-xs text-white/60">
                                <span>{{ $s2->published_at ? madar_date_label($s2->published_at) : 'مقال حصري' }}</span>
                                <span class="text-accent flex items-center gap-1 font-semibold group-hover:underline">
                                    <span>قراءة</span> <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                </span>
                            </div>
                        </article>
                    @endif

                    {{-- Smart Creative Innovation: Exclusive Madar Travel Dossier Download Card --}}
                    <div class="relative overflow-hidden rounded-2xl border border-accent/40 bg-gradient-to-br from-carbon via-carbon/95 to-accent/15 p-5 shadow-2xl flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between">
                                <span class="rounded-full bg-accent/20 border border-accent/40 px-3 py-1 font-mono text-[10px] font-bold text-accent">
                                    إصدار رقمي حصري
                                </span>
                                <span class="text-xs">📖 PDF</span>
                            </div>

                            <div class="mt-4 relative aspect-[16/8] overflow-hidden rounded-xl border border-white/15 bg-sand">
                                <x-responsive-image image="blog-packing-tips"
                                                    :alt="''"
                                                    sizes="(max-width: 640px) 100vw, 33vw"
                                                    class="size-full object-cover" />
                                <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/40 to-transparent"></div>
                                <div class="absolute inset-x-0 bottom-0 p-3 text-white">
                                    <p class="font-display text-xs font-bold text-accent">دليل مدار النخبوي للمسافر 2026</p>
                                    <p class="text-[10px] text-white/80">50 وجهة سرية غير معلنة وتجارب استثنائية</p>
                                </div>
                            </div>

                            <p class="mt-3 text-xs text-white/75 leading-relaxed">
                                كتيّب تحريري شامل أعده خبراؤنا يجمع أدلة الوجهات، مواسم السفر المثالية، وكيفية حجز أفضل الأجنحة دون وسيط.
                            </p>
                        </div>

                        <div class="mt-5 border-t border-white/15 pt-4">
                            <template x-if="!dossierRequested">
                                <button type="button"
                                        x-on:click="dossierRequested = true"
                                        class="btn-primary w-full text-center text-xs !py-2.5 cursor-pointer">
                                    <span>تحميل الدليل التحريري المجاني</span>
                                    <span class="flip-icon" aria-hidden="true">&darr;</span>
                                </button>
                            </template>
                            <template x-if="dossierRequested">
                                <div class="rounded-xl border border-emerald-500/40 bg-emerald-500/15 p-2.5 text-center text-xs font-bold text-emerald-400">
                                    ✓ تم إرسال رابط تحميل الدليل بنجاح
                                </div>
                            </template>
                            <div class="mt-2.5 flex items-center justify-center gap-1.5 text-[10px] text-white/50">
                                <span>🎙️ متاح أيضاً كبودكاست صوتي (12 دقيقة)</span>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <div class="container-madar">
        {{-- 12 — REAL CUSTOMER EXPERIENCES --}}
        @if (($testimonials ?? collect())->count() > 0)
            <section id="customer-experiences" class="editorial-section" aria-labelledby="experiences-title">
                <span class="section-index">12</span>
                <x-section-heading :title="__('messages.experiences.title')"
                                   :subtitle="__('messages.experiences.subtitle')"
                                   :eyebrow="__('messages.experiences.eyebrow')"
                                   class="!mt-3" />
                <div class="mt-10 grid gap-6 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="card p-6 sm:p-8 reveal flex flex-col justify-between hover:border-accent hover:-translate-y-1 transition-all duration-300" style="--stagger-index: {{ $loop->index }}">
                            <div>
                                <div class="flex items-center gap-1 text-accent mb-4">
                                    @for ($st = 0; $st < 5; $st++)
                                        <svg class="size-4 fill-current" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                                    @endfor
                                </div>
                                <blockquote class="text-sm leading-relaxed text-body">
                                    &ldquo;{{ madar_field($testimonial, 'quote', app()->getLocale(), '') }}&rdquo;
                                </blockquote>
                            </div>
                            <figcaption class="mt-6 flex items-center gap-3 border-t border-border-card pt-4">
                                <span class="inline-flex size-10 items-center justify-center rounded-full bg-accent/15 text-sm font-bold text-accent shadow-sm" aria-hidden="true">
                                    {{ mb_substr(madar_field($testimonial, 'name'), 0, 1) }}
                                </span>
                                <div>
                                    <span class="block text-sm font-bold text-heading">{{ madar_field($testimonial, 'name') }}</span>
                                    <span class="block text-[11px] text-muted">{{ madar_field($testimonial, 'role', app()->getLocale(), '') }}</span>
                                </div>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
                <p class="muted mt-5 text-[11px]">{{ __('messages.experiences.note') }}</p>
            </section>
        @endif

        {{-- 13 — PERSONALIZED TRIP REQUEST --}}
        <section id="personalized-request" class="relative overflow-hidden bg-carbon py-10 text-white rounded-3xl border border-border-card sm:py-14 my-6" aria-labelledby="trip-title">
            <div class="pointer-events-none absolute inset-y-0 end-0 hidden w-1/3 opacity-30 lg:block" aria-hidden="true">
                <x-responsive-image image="hero-cta" :alt="''" sizes="33vw" class="size-full object-cover" />
            </div>
            <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-carbon via-carbon/90 to-transparent [dir=rtl]:bg-gradient-to-l lg:bg-none" aria-hidden="true"></div>
            <div class="container-madar relative grid gap-8 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="section-index !text-accent">13</span>
                    <p class="eyebrow mt-4 !text-accent">{{ __('messages.trip.eyebrow') }}</p>
                    <h2 id="trip-title" class="type-editorial mt-2 !text-white">{{ __('messages.trip.title') }}</h2>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/75">{{ __('messages.trip.subtitle') }}</p>
                    <ul class="mt-6 grid gap-2.5 sm:grid-cols-2">
                        @foreach (['bullet1', 'bullet2', 'bullet3'] as $bullet)
                            <li class="flex items-start gap-2.5 text-xs text-white/75">
                                <svg class="mt-0.5 size-4 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
                                {{ __('messages.trip.'.$bullet) }}
                            </li>
                        @endforeach
                    </ul>
                    <div class="mt-7 flex flex-wrap gap-4">
                        @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                            <a href="{{ route('contact.create') }}" class="btn-primary">{{ __('messages.cta.quote') }} <span class="flip-icon" aria-hidden="true">&rarr;</span></a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('track.create'))
                            <a href="{{ route('track.create') }}" class="btn border border-white/30 bg-white/5 px-6 py-3 text-sm font-bold text-white backdrop-blur-sm hover:border-accent hover:text-accent">{{ __('messages.cta.track') }}</a>
                        @endif
                    </div>
                </div>
                <div class="hidden items-center justify-center lg:col-span-5 lg:flex">
                    <x-orbit-mark animated class="size-56 text-accent/60" />
                </div>
            </div>
        </section>

        {{-- 14 — EDITORIAL JOURNAL --}}
        @if ($stories->count() > 0)
            <section id="editorial-journal" class="editorial-section" aria-labelledby="journal-title">
                <span class="section-index">14</span>
                <x-section-heading :title="__('messages.journal.title')"
                                   :subtitle="__('messages.journal.subtitle')"
                                   :eyebrow="__('messages.journal.eyebrow')"
                                   route="blog.index"
                                   :actionLabel="__('messages.common.view_all')"
                                   class="!mt-2" />
                <ol class="mt-6 divide-y divide-border-subtle border-y border-border-subtle">
                    @foreach ($stories as $post)
                        <li class="reveal" style="--stagger-index: {{ $loop->index }}">
                            <a href="{{ route('blog.show', madar_field($post, 'slug', app()->getLocale(), (string) $post->slug)) }}"
                               class="group grid gap-2 py-4 sm:grid-cols-12 sm:items-center hover:bg-surface/50 px-2 rounded-lg transition-colors duration-200">
                                <span class="type-meta !text-accent sm:col-span-2">{{ $post->published_at ? madar_date_label($post->published_at) : '—' }}</span>
                                <span class="type-card text-heading group-hover:text-accent sm:col-span-8 transition-colors duration-200">{{ madar_field($post, 'title') }}</span>
                                <span class="flip-icon text-accent sm:col-span-2 sm:text-end transition-transform duration-200 group-hover:translate-x-1" aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif
    </div>

    {{-- 15 — FINAL CONVERSION --}}
    <section id="final-conversion" class="relative overflow-hidden bg-carbon py-12 text-white sm:py-16 border-t border-border-card" aria-labelledby="final-title">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-32 -top-32 size-[32rem] rounded-full border border-accent/10 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-32 bottom-0 size-[28rem] rounded-full border border-forest/20 bg-forest/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-8">
                    <span class="section-index !text-accent">15</span>
                    <p class="eyebrow mt-3 !text-accent">{{ __('messages.final.eyebrow') }}</p>
                    <h2 id="final-title" class="type-display mt-2 !text-white">{{ __('messages.final.title') }}</h2>
                    <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/75 sm:text-base">{{ __('messages.final.subtitle') }}</p>
                    <div class="mt-7 flex flex-wrap gap-4">
                        @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                            <a href="{{ route('contact.create') }}" class="btn-primary">{{ __('messages.final.cta') }} <span class="flip-icon" aria-hidden="true">&rarr;</span></a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('destinations.index'))
                            <a href="{{ route('destinations.index') }}" class="btn border border-white/30 bg-white/5 px-6 py-3 text-sm font-bold text-white hover:border-accent hover:text-accent">{{ __('messages.hero.secondary') }}</a>
                        @endif
                    </div>
                    <p class="mt-4 text-[11px] text-white/50">{{ __('messages.final.note') }}</p>
                </div>
                <div class="lg:col-span-4">
                    <div class="rounded-2xl border border-white/15 bg-white/5 p-6 backdrop-blur-md">
                        <p class="type-meta !text-accent">MADAR ATELIER — BEYOND THE ORDINARY</p>
                        <div class="orbit-rule mt-3 opacity-60"></div>
                        <p class="type-editorial mt-3 !text-2xl !text-white">{{ __('messages.tagline') }}</p>
                        <p class="mt-3 text-xs text-white/70 leading-relaxed">دار متخصصة في تنسيق الرحلات الاستثنائية والوجهات العالمية بمعايير شخصية رفيعة.</p>
                    </div>
                </div>
            </div>

            {{-- Developed Section 14 Bottom: Atelier Assurance & Direct Concierge Banner --}}
            <div class="mt-10 border-t border-white/15 pt-8">
                <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent/20 text-accent font-bold">🛡️</span>
                        <div>
                            <h4 class="text-xs font-bold text-white">استشارة خاصة مصممة لك</h4>
                            <p class="mt-1 text-[11px] text-white/65 leading-snug">جلسة تخطيط شخصية مع استشاري سفر متمرس لتفصيل مسارك.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent/20 text-accent font-bold">⚡</span>
                        <div>
                            <h4 class="text-xs font-bold text-white">تأكيد فوري وحجز مباشر</h4>
                            <p class="mt-1 text-[11px] text-white/65 leading-snug">شراكات مع خطوط الطيران والفنادق تضمن سرعة الإصدار والمقاعد.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent/20 text-accent font-bold">💎</span>
                        <div>
                            <h4 class="text-xs font-bold text-white">شفافية سعرية مطلقة</h4>
                            <p class="mt-1 text-[11px] text-white/65 leading-snug">تسعير مفصل بدقة دون أي رسوم إضافية مخفية أو مفاجآت.</p>
                        </div>
                    </div>
                    <div class="flex items-start gap-3 rounded-xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
                        <span class="flex size-9 shrink-0 items-center justify-center rounded-lg bg-accent/20 text-accent font-bold">🌍</span>
                        <div>
                            <h4 class="text-xs font-bold text-white">مرافقة حية على مدار 24/7</h4>
                            <p class="mt-1 text-[11px] text-white/65 leading-snug">فريق كونسيرج طوارئ ومتابعة مستمرة طوال أيام رحلتك.</p>
                        </div>
                    </div>
                </div>

                {{-- Direct Concierge Fast-Connect Bar --}}
                <div class="mt-6 flex flex-col gap-4 rounded-2xl border border-accent/30 bg-accent/10 p-5 backdrop-blur-md sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-3.5">
                        <span class="relative flex size-3">
                            <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                            <span class="relative inline-flex size-3 rounded-full bg-accent"></span>
                        </span>
                        <div>
                            <p class="text-sm font-bold text-white">هل تفضل التخطيط المباشر عبر المحادثة الفورية؟</p>
                            <p class="text-xs text-white/70">مستشارو مدار متواجدون الآن لمساعدتك في تنسيق رحلتك خطوة بخطوة.</p>
                        </div>
                    </div>
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary shrink-0 self-start sm:self-auto !px-5 !py-2.5 text-xs">
                            <span>تحدث مع المستشار الآن</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- 15 — PREMIUM FOOTER is rendered by layouts.app after this section. --}}
@endsection
