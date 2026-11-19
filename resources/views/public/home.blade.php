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
    @endphp

    {{-- 01 — SIGNATURE HERO --}}
    <section id="home" class="hero-shell" aria-labelledby="home-hero-title">
        <div class="hero-media hero-scene" data-hero-parallax aria-hidden="true">
            <x-responsive-image image="hero-main" :alt="''" :priority="true"
                                sizes="100vw" class="hero-drift" />
        </div>
        <div class="hero-overlay" aria-hidden="true"></div>

        <div class="container-madar relative z-10 flex min-h-[min(880px,calc(100svh-72px))] flex-col justify-between py-12 sm:py-16 lg:py-20">
            <div class="grid flex-1 items-center gap-10 lg:grid-cols-12 lg:gap-14">
                <div class="max-w-3xl lg:col-span-7">
                    <div class="hero-step flex flex-wrap items-center gap-4" style="--hero-step: 0">
                        <x-orbit-mark animated class="size-14 text-brass" :showNodes="true" />
                        <div>
                            <p class="type-meta !text-brass">{{ __('messages.hero.eyebrow') }}</p>
                            @if ($demoMode)
                                <span class="badge-demo mt-2 bg-ivory/15 text-ivory">{{ __('messages.common.demo') }}</span>
                            @endif
                        </div>
                    </div>

                    <h1 id="home-hero-title" class="hero-step type-display mt-7 !text-ivory" style="--hero-step: 1">
                        {{ __('messages.hero.title') }}
                    </h1>

                    <p class="hero-step mt-6 max-w-2xl text-sm leading-relaxed text-ivory/80 sm:text-base" style="--hero-step: 2">
                        {{ __('messages.hero.subtitle') }}
                    </p>

                    <div class="hero-step mt-8 flex flex-wrap gap-3" style="--hero-step: 3">
                        @if (\Illuminate\Support\Facades\Route::has('packages.index'))
                            <a href="{{ route('packages.index') }}" class="btn-primary">
                                {{ __('messages.hero.cta') }}
                                <span class="flip-icon" aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                        @if (\Illuminate\Support\Facades\Route::has('destinations.index'))
                            <a href="{{ route('destinations.index') }}" class="btn border border-ivory/35 px-5 py-3 text-sm font-semibold text-ivory hover:border-brass hover:text-brass">
                                {{ __('messages.hero.secondary') }}
                            </a>
                        @endif
                    </div>

                    <p class="hero-step mt-6 max-w-xl text-[11px] leading-relaxed text-ivory/45" style="--hero-step: 4">
                        {{ __('messages.hero.note') }}
                    </p>
                </div>

                {{-- Elegant secondary search: opens into an organised panel. --}}
                <div class="hero-step lg:col-span-5" style="--hero-step: 4">
                    <div class="hero-panel" x-data="madarSearch('packages')">
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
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
                                    x-text="open ? @json(__('messages.common.close')) : @json(__('messages.hero.search_open'))">
                            </button>
                        </div>

                        <div x-cloak x-show="open" x-transition.opacity.duration.200ms class="mt-3 border-t border-ivory/15 pt-3">
                            <p class="mb-3 text-[11px] text-ivory/60">{{ __('messages.hero.search_hint') }}</p>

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
                                        <button type="submit" class="btn-secondary w-full">{{ __('messages.search.button') }}</button>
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
                                        <button type="submit" class="btn-secondary w-full">{{ __('messages.search.button') }}</button>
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
                                        <button type="submit" class="btn-secondary w-full">{{ __('messages.search.button') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="hero-step mt-12 flex flex-wrap items-end justify-between gap-4 border-t border-ivory/15 pt-6" style="--hero-step: 5">
                <p class="type-meta !text-ivory/45">{{ __('messages.hero.scroll') }}</p>
                <x-orbit-rule class="max-w-xs flex-1 opacity-40" />
                <p class="type-meta !text-brass">MADAR — 01</p>
            </div>
        </div>
    </section>

    <div class="container-madar">
        {{-- 02 — CURATED DESTINATIONS --}}
        <section id="curated-destinations" class="editorial-section relative" aria-labelledby="curated-title">
            <span class="vertical-label absolute -start-12 top-24 hidden text-muted xl:block" aria-hidden="true">MADAR / 02</span>
            <x-section-heading id="curated-title"
                               :index="'02'"
                               :title="__('messages.curated.title')"
                               :subtitle="__('messages.curated.subtitle')"
                               :eyebrow="__('messages.curated.eyebrow')"
                               route="destinations.index"
                               :actionLabel="__('messages.common.view_all')" />

            @if ($destinations->count() > 0)
                <div class="grid gap-3 lg:grid-cols-12">
                    @if ($destinations->get(0))
                        <div class="reveal lg:col-span-7">
                            <x-destination-card :destination="$destinations->get(0)"
                                                :count="$destinations->get(0)->packages_count ?? null"
                                                variant="tall" />
                        </div>
                    @endif
                    <div class="grid gap-3 sm:grid-cols-2 lg:col-span-5">
                        @foreach ($destinations->slice(1, 2) as $destination)
                            <div class="reveal" style="--stagger-index: {{ $loop->index }}">
                                <x-destination-card :destination="$destination"
                                                    :count="$destination->packages_count ?? null"
                                                    variant="wide" />
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
                    @foreach ($destinations->slice(3, 6) as $destination)
                        <div class="reveal" style="--stagger-index: {{ $loop->index }}">
                            <x-destination-card :destination="$destination" variant="compact" />
                        </div>
                    @endforeach
                </div>
                @if ($demoMode)
                    <p class="muted mt-5 text-[11px]">{{ __('messages.curated.note') }}</p>
                @endif
            @else
                <x-empty-state :message="__('messages.home.empty')" />
            @endif
        </section>
    </div>

    {{-- 03 — DISCOVER BY MOOD (MADAR ORBIT, DB-linked) --}}
    <section id="discover-mood" class="editorial-section relative overflow-hidden bg-forest text-ivory" aria-labelledby="mood-title">
        <div class="pointer-events-none absolute -end-40 -top-40 size-[36rem] rounded-full border border-brass/10" aria-hidden="true"></div>
        <div class="container-madar relative">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-7">
                    <span class="section-index !text-brass">03</span>
                    <p class="eyebrow mt-3 !text-brass">{{ __('messages.mood.eyebrow') }}</p>
                    <h2 id="mood-title" class="type-editorial mt-2 !text-ivory">{{ __('messages.mood.title') }}</h2>
                </div>
                <p class="section-lede !text-ivory/65 lg:col-span-5">{{ __('messages.mood.subtitle') }}</p>
            </div>

            @if (count($moods ?? []) > 0)
                <div class="mt-10" x-data="madarMood('{{ $moods[0]['slug'] }}')">
                    <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 lg:grid-cols-7">
                        @foreach ($moods as $mood)
                            <button type="button"
                                    class="mood-tile group aspect-[3/4] text-start sm:aspect-[4/5]"
                                    x-on:click="select('{{ $mood['slug'] }}')"
                                    x-bind:aria-pressed="mood === '{{ $mood['slug'] }}' ? 'true' : 'false'"
                                    x-bind:class="mood === '{{ $mood['slug'] }}' ? 'ring-2 ring-brass ring-offset-2 ring-offset-forest' : ''">
                                <x-responsive-image :image="$mood['image']"
                                                    :alt="__('messages.mood.'.$mood['slug'])"
                                                    sizes="(max-width: 640px) 50vw, 14vw"
                                                    class="size-full" />
                                <span class="absolute inset-x-0 bottom-0 z-10 p-3 sm:p-4">
                                    <span class="block text-[10px] font-bold uppercase tracking-[0.14em] text-brass">0{{ $loop->iteration }}</span>
                                    <span class="mt-1 block text-xs font-bold leading-tight text-ivory sm:text-sm">{{ __('messages.mood.'.$mood['slug']) }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <p class="mt-5 text-[11px] text-ivory/50">{{ __('messages.mood.hint') }}</p>

                    <div class="mt-5 grid gap-4 border-t border-ivory/15 pt-6 lg:grid-cols-12 lg:items-center">
                        @foreach ($moods as $mood)
                            @php
                                $moodPackage = $mood['package'];
                                $moodSlug = madar_field($moodPackage, 'slug', app()->getLocale(), (string) $moodPackage->slug);
                            @endphp
                            <div x-cloak x-show="mood === '{{ $mood['slug'] }}'"
                                 x-transition.opacity.duration.200ms
                                 class="lg:col-span-12">
                                <div class="grid gap-5 md:grid-cols-12 md:items-center">
                                    <div class="md:col-span-3">
                                        <p class="type-meta !text-brass">{{ __('messages.mood.'.$mood['slug']) }}</p>
                                        <p class="mt-2 text-xs text-ivory/60">{{ __('messages.mood.'.$mood['slug'].'.text') }}</p>
                                        <p class="mt-3 text-[11px] text-ivory/45">{{ $mood['count'] }} {{ __('messages.mood.count') }}</p>
                                    </div>
                                    <div class="md:col-span-6">
                                        <p class="type-card !text-ivory">{{ madar_field($moodPackage, 'title') }}</p>
                                        @if ($moodPackage->destination)
                                            <p class="mt-1 text-xs text-ivory/55">{{ madar_field($moodPackage->destination, 'title') }}</p>
                                        @endif
                                    </div>
                                    <div class="md:col-span-3 md:text-end">
                                        <a href="{{ route('packages.show', $moodSlug) }}" class="btn-accent btn-sm">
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
                <p class="mt-8 text-ivory/60">{{ __('messages.home.empty') }}</p>
            @endif
        </div>
    </section>

    <div class="container-madar">
        {{-- 04 — SIGNATURE JOURNEYS --}}
        <section id="signature-journeys" class="editorial-section" aria-labelledby="journeys-title">
            <span class="section-index">04</span>
            <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-3xl">
                    <p class="eyebrow">{{ __('messages.journeys.eyebrow') }}</p>
                    <h2 id="journeys-title" class="section-title mt-2">{{ __('messages.journeys.title') }}</h2>
                    <p class="section-lede">{{ __('messages.journeys.subtitle') }}</p>
                </div>
                @if (\Illuminate\Support\Facades\Route::has('packages.index'))
                    <a href="{{ route('packages.index') }}" class="link shrink-0 text-sm">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                @endif
            </div>

            @if ($journeys->count() > 0)
                @php $feature = $journeys->first(); @endphp
                <div class="journey-feature mt-10 lg:grid-cols-12">
                    <div class="relative aspect-[4/3] bg-sand reveal-image lg:col-span-7 lg:aspect-auto lg:min-h-[520px]" data-image-skeleton>
                        <x-responsive-image :image="$feature->media?->first()?->media ?? $feature->destination?->coverMedia ?? null"
                                            :alt="madar_field($feature, 'title')"
                                            sizes="(max-width: 1024px) 100vw, 58vw"
                                            class="size-full" />
                    </div>
                    <div class="relative z-10 flex flex-col justify-center bg-obsidian p-7 text-ivory sm:p-10 lg:col-span-6 lg:-ms-16 lg:my-10 lg:p-12">
                        <p class="type-meta !text-brass">{{ __('messages.journeys.feature_label') }} · 01</p>
                        <h3 class="type-editorial mt-4 !text-ivory">{{ madar_field($feature, 'title') }}</h3>
                        <p class="mt-4 text-sm leading-relaxed text-ivory/65">{{ madar_field($feature, 'summary', app()->getLocale(), '') }}</p>
                        <div class="mt-6 flex flex-wrap items-center gap-3 text-[11px] text-ivory/60">
                            @if ($feature->destination)
                                <span class="chip !border-ivory/20 !text-ivory/70">{{ madar_field($feature->destination, 'title') }}</span>
                            @endif
                            <span class="chip !border-ivory/20 !text-ivory/70">{{ $feature->duration_days }} {{ __('messages.common.days') }}</span>
                        </div>
                        <a href="{{ route('packages.show', madar_field($feature, 'slug', app()->getLocale(), (string) $feature->slug)) }}"
                           class="btn-primary mt-8 self-start">{{ __('messages.journeys.detail') }} <span class="flip-icon" aria-hidden="true">&rarr;</span></a>
                    </div>
                </div>

                @if ($journeys->count() > 1)
                    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($journeys->slice(1, 3) as $package)
                            <x-package-card :package="$package" :variant="$loop->first ? 'wide' : 'standard'" />
                        @endforeach
                    </div>
                    @if ($journeys->count() > 4)
                        <div class="mt-4 grid gap-4 sm:grid-cols-2">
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

    {{-- 05 — EXCEPTIONAL STAYS --}}
    <section id="exceptional-stays" class="editorial-section bg-sand/40" aria-labelledby="stays-title">
        <div class="container-madar">
            <span class="section-index">05</span>
            <x-section-heading :title="__('messages.stays.title')"
                               :subtitle="__('messages.stays.subtitle')"
                               :eyebrow="__('messages.stays.eyebrow')"
                               class="!mb-8" />

            @if ($stays->count() > 0)
                @php $leadStay = $stays->first(); @endphp
                <div class="grid gap-6 lg:grid-cols-12">
                    <div class="reveal-image lg:col-span-6">
                        <div class="frame frame-shadow aspect-[4/5] sm:aspect-[4/3]">
                            <x-responsive-image :image="$leadStay->coverMedia ?? null"
                                                :alt="madar_field($leadStay, 'name')"
                                                sizes="(max-width: 1024px) 100vw, 50vw"
                                                class="size-full" />
                        </div>
                    </div>
                    <div class="lg:col-span-6">
                        <div class="border-b border-obsidian/10 pb-5">
                            <p class="type-meta !text-brass">{{ __('messages.stays.eyebrow') }}</p>
                            <h3 class="type-section mt-2">{{ madar_field($leadStay, 'name') }}</h3>
                            @if ($leadStay->city)
                                <p class="muted mt-2 text-xs">{{ madar_field($leadStay->city, 'name') }}</p>
                            @endif
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                <x-price :amount="$leadStay->price_from" :currency="$leadStay->currency?->code ?? config('madar.base_currency', 'YER')" />
                                @if ($leadStay->offer && \Illuminate\Support\Facades\Route::has('hotels.show'))
                                    <a href="{{ route('hotels.show', $leadStay->offer->id) }}" class="btn-forest btn-sm">{{ __('messages.cta.stay') }}</a>
                                @endif
                            </div>
                        </div>

                        <ul class="divide-y divide-obsidian/10">
                            @foreach ($stays->slice(1, 4) as $stay)
                                @php
                                    $stayCurrency = $stay->currency?->code ?: config('madar.base_currency', 'YER');
                                    $stayOffer = $stay->offer ?? null;
                                @endphp
                                <li class="group flex items-center gap-4 py-4 reveal" style="--stagger-index: {{ $loop->index }}">
                                    <div class="size-20 shrink-0 overflow-hidden bg-sand frame sm:size-24">
                                        <x-responsive-image :image="$stay->coverMedia ?? null"
                                                            :alt="madar_field($stay, 'name')"
                                                            sizes="96px"
                                                            class="size-full" />
                                    </div>
                                    <div class="min-w-0 flex-1">
                                        @if ($stay->city)
                                            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-forest">{{ madar_field($stay->city, 'name') }}</p>
                                        @endif
                                        <p class="type-card mt-1 truncate">{{ madar_field($stay, 'name') }}</p>
                                        <div class="mt-1 flex items-center gap-2">
                                            <x-price :amount="$stay->price_from" :currency="$stayCurrency" />
                                            <span class="text-[10px] text-muted">{{ __('messages.common.per_night') }}</span>
                                        </div>
                                    </div>
                                    @if ($stayOffer && \Illuminate\Support\Facades\Route::has('hotels.show'))
                                        <a href="{{ route('hotels.show', $stayOffer->id) }}" class="btn-ghost btn-sm shrink-0" aria-label="{{ madar_field($stay, 'name') }}">
                                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                        </a>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                        @if ($demoMode)
                            <p class="muted mt-4 text-[11px]">{{ __('messages.stays.note') }}</p>
                        @endif
                    </div>
                </div>
            @else
                <x-empty-state :message="__('messages.home.empty')" />
            @endif
        </div>
    </section>

    <div class="container-madar">
        {{-- 06 — TRAVEL YOUR WAY --}}
        <section id="travel-your-way" class="editorial-section" aria-labelledby="way-title">
            <span class="section-index">06</span>
            <x-section-heading :title="__('messages.way.title')"
                               :subtitle="__('messages.way.subtitle')"
                               :eyebrow="__('messages.way.eyebrow')"
                               class="!mt-3" />

            @if (($services ?? collect())->count() > 0)
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        @php
                            $serviceDescription = madar_field($service, 'description', app()->getLocale(), '');
                            $icon = $serviceIcons[$loop->index % count($serviceIcons)];
                        @endphp
                        <article class="service-tile reveal" style="--stagger-index: {{ $loop->index }}">
                            <span class="inline-flex size-9 items-center justify-center text-forest" aria-hidden="true">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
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
                            <h3 class="type-card mt-4">{{ madar_field($service, 'name') }}</h3>
                            @if ($serviceDescription !== '')
                                <p class="muted mt-2 line-clamp-3 text-xs">{{ $serviceDescription }}</p>
                            @endif
                            @if (($service->default_fee ?? null) !== null)
                                <div class="mt-4 border-t border-obsidian/10 pt-4">
                                    <x-price :amount="$service->default_fee" :currency="$service->currency?->code" />
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            @if (($flightRoutes ?? collect())->count() > 0)
                <div class="mt-10 border-t border-obsidian/10 pt-8">
                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div>
                            <p class="type-meta !text-brass">{{ __('messages.way.flights.title') }}</p>
                            <p class="muted mt-2 max-w-2xl text-xs">{{ __('messages.way.flights.text') }}</p>
                        </div>
                        @if (\Illuminate\Support\Facades\Route::has('flights.search'))
                            <a href="{{ route('flights.search') }}" class="link text-sm">{{ __('messages.search.tab.flights') }} <span aria-hidden="true">&rarr;</span></a>
                        @endif
                    </div>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                        @foreach ($flightRoutes as $route)
                            @php
                                $originLabel = app()->getLocale() === 'ar' ? ($route->origin_ar ?: $route->origin) : ($route->origin_en ?: $route->origin);
                                $destinationLabel = app()->getLocale() === 'ar' ? ($route->destination_ar ?: $route->destination) : ($route->destination_en ?: $route->destination);
                            @endphp
                            <div class="border border-obsidian/10 bg-surface p-4 reveal" style="border-radius: var(--radius-card); --stagger-index: {{ $loop->index }}">
                                <p class="font-display text-base font-semibold text-primary">{{ $originLabel }}</p>
                                <div class="my-2 flex items-center gap-2 text-forest" aria-hidden="true">
                                    <span class="h-px flex-1 bg-brass/50"></span>
                                    <svg class="size-4 flip-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                                    <span class="h-px flex-1 bg-brass/50"></span>
                                </div>
                                <p class="font-display text-base font-semibold text-primary">{{ $destinationLabel }}</p>
                                <p class="mt-3 text-[10px] text-muted">{{ $route->carrier }} · {{ $route->flight_no }}</p>
                            </div>
                        @endforeach
                    </div>
                    <p class="muted mt-4 text-[11px]">{{ __('messages.way.note') }}</p>
                </div>
            @endif
        </section>
    </div>

    {{-- 07 — WHY MADAR --}}
    <section id="why-madar" class="editorial-section bg-obsidian text-ivory" aria-labelledby="why-title">
        <div class="container-madar grid gap-12 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <span class="section-index !text-brass">07</span>
                <p class="eyebrow mt-6 !text-brass">{{ __('messages.why.eyebrow') }}</p>
                <h2 id="why-title" class="type-editorial mt-3 !text-ivory">{{ __('messages.why.title') }}</h2>
                <p class="mt-5 max-w-lg text-sm leading-relaxed text-ivory/60">{{ __('messages.why.subtitle') }}</p>
                <x-orbit-mark class="mt-10 size-24 text-brass/70" />
            </div>
            <div class="lg:col-span-7">
                <ul class="divide-y divide-ivory/10 border-y border-ivory/10">
                    @foreach ($whyIcons as $index => $icon)
                        @php $number = $loop->iteration; @endphp
                        <li class="grid gap-4 py-6 reveal sm:grid-cols-12 sm:items-start" style="--stagger-index: {{ $index }}">
                            <span class="type-meta !text-brass sm:col-span-2">0{{ $number }}</span>
                            <div class="sm:col-span-10">
                                <h3 class="type-card !text-ivory">{{ __('messages.home.why.'.$number.'.title') }}</h3>
                                <p class="mt-2 max-w-2xl text-xs leading-relaxed text-ivory/55">{{ __('messages.home.why.'.$number.'.text') }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    <div class="container-madar">
        {{-- 08 — THE JOURNEY PROCESS --}}
        <section id="journey-process" class="editorial-section" aria-labelledby="process-title">
            <span class="section-index">08</span>
            <x-section-heading :title="__('messages.process.title')"
                               :subtitle="__('messages.process.subtitle')"
                               :eyebrow="__('messages.process.eyebrow')"
                               class="!mt-3" />

            <div class="process-rail mt-14">
                @for ($i = 1; $i <= 4; $i++)
                    <article class="process-step text-center reveal" style="--stagger-index: {{ $i }}">
                        <div class="mx-auto flex size-10 items-center justify-center border border-brass/50 bg-ivory text-xs font-bold text-forest" style="border-radius: 50%">0{{ $i }}</div>
                        <h3 class="type-card mt-6">{{ __('messages.process.'.$i.'.title') }}</h3>
                        <p class="muted mx-auto mt-2 max-w-xs text-xs">{{ __('messages.process.'.$i.'.text') }}</p>
                    </article>
                @endfor
            </div>
        </section>

        {{-- 09 — SPECIAL OFFERS --}}
        @if (($activeOffers ?? collect())->count() > 0)
            <section id="special-offers" class="editorial-section" aria-labelledby="offers-title">
                <span class="section-index">09</span>
                <x-section-heading :title="__('messages.offers.title')"
                                   :subtitle="__('messages.offers.subtitle')"
                                   :eyebrow="__('messages.offers.eyebrow')"
                                   route="offers.index"
                                   :actionLabel="__('messages.common.view_all')"
                                   class="!mt-3" />
                <div class="mt-8 grid gap-4 md:grid-cols-12">
                    @foreach ($activeOffers as $coupon)
                        <div class="reveal {{ $loop->first ? 'md:col-span-6' : 'md:col-span-3' }}" style="--stagger-index: {{ $loop->index }}">
                            <x-offer-card :coupon="$coupon" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- 10 — TRAVEL STORIES --}}
    <section id="travel-stories" class="editorial-section bg-obsidian text-ivory" aria-labelledby="stories-title">
        <div class="container-madar">
            <span class="section-index !text-brass">10</span>
            <x-section-heading :title="__('messages.stories.title')"
                               :subtitle="__('messages.stories.subtitle')"
                               :eyebrow="__('messages.stories.eyebrow')"
                               tone="dark"
                               class="!mt-3" />

            @if ($stories->count() > 0)
                <div class="mt-10 grid gap-6 lg:grid-cols-12">
                    @if ($stories->get(0))
                        <article class="group lg:col-span-7">
                            <a href="{{ route('blog.show', madar_field($stories->get(0), 'slug', app()->getLocale(), (string) $stories->get(0)->slug)) }}" class="block">
                                <div class="frame frame-shadow aspect-[16/10] reveal-image" data-image-skeleton>
                                    <x-responsive-image :image="$stories->get(0)->coverMedia ?? 'hero-secondary'"
                                                        :alt="madar_field($stories->get(0), 'title')"
                                                        sizes="(max-width: 1024px) 100vw, 58vw"
                                                        class="size-full transition-transform duration-500 group-hover:scale-[1.035] motion-reduce:transform-none" />
                                </div>
                                <p class="type-meta mt-5 !text-brass">{{ __('messages.stories.eyebrow') }}</p>
                                <h3 class="type-editorial mt-2 !text-ivory">{{ madar_field($stories->get(0), 'title') }}</h3>
                            </a>
                        </article>
                    @endif
                    <div class="divide-y divide-ivory/10 border-y border-ivory/10 lg:col-span-5">
                        @foreach ($stories->slice(1, 3) as $post)
                            <a href="{{ route('blog.show', madar_field($post, 'slug', app()->getLocale(), (string) $post->slug)) }}"
                               class="group flex items-center gap-4 py-5 reveal" style="--stagger-index: {{ $loop->index }}">
                                <div class="size-24 shrink-0 overflow-hidden bg-sand frame">
                                    <x-responsive-image :image="$post->coverMedia ?? 'blog-travel-planning'"
                                                        :alt="madar_field($post, 'title')"
                                                        sizes="96px"
                                                        class="size-full" />
                                </div>
                                <div class="min-w-0">
                                    <p class="type-card !text-ivory group-hover:!text-brass">{{ madar_field($post, 'title') }}</p>
                                    <span class="mt-2 inline-flex items-center gap-1 text-[11px] text-ivory/45">
                                        {{ __('messages.common.read_more') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                    </span>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    <div class="container-madar">
        {{-- 11 — REAL CUSTOMER EXPERIENCES --}}
        @if (($testimonials ?? collect())->count() > 0)
            <section id="customer-experiences" class="editorial-section" aria-labelledby="experiences-title">
                <span class="section-index">11</span>
                <x-section-heading :title="__('messages.experiences.title')"
                                   :subtitle="__('messages.experiences.subtitle')"
                                   :eyebrow="__('messages.experiences.eyebrow')"
                                   class="!mt-3" />
                <div class="mt-10 grid gap-4 lg:grid-cols-3">
                    @foreach ($testimonials as $testimonial)
                        <figure class="testimonial-card reveal" style="--stagger-index: {{ $loop->index }}">
                            <span class="quote-mark" aria-hidden="true">&ldquo;</span>
                            <blockquote class="mt-3 flex-1 text-sm leading-relaxed text-body">
                                {{ madar_field($testimonial, 'quote', app()->getLocale(), '') }}
                            </blockquote>
                            <figcaption class="mt-6 flex items-center gap-3 border-t border-obsidian/10 pt-4">
                                <span class="inline-flex size-9 items-center justify-center bg-forest/10 text-sm font-bold text-forest" aria-hidden="true">
                                    {{ mb_substr(madar_field($testimonial, 'name'), 0, 1) }}
                                </span>
                                <span>
                                    <span class="block text-sm font-bold text-primary">{{ madar_field($testimonial, 'name') }}</span>
                                    <span class="block text-[11px] text-muted">{{ madar_field($testimonial, 'role', app()->getLocale(), '') }}</span>
                                </span>
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
                <p class="muted mt-5 text-[11px]">{{ __('messages.experiences.note') }}</p>
            </section>
        @endif

    {{-- 12 — PERSONALIZED TRIP REQUEST --}}
    <section id="personalized-request" class="relative overflow-hidden bg-obsidian py-16 text-ivory sm:py-24" aria-labelledby="trip-title">
        <div class="pointer-events-none absolute inset-y-0 end-0 hidden w-1/3 opacity-30 lg:block" aria-hidden="true">
            <x-responsive-image image="hero-cta" :alt="''" sizes="33vw" class="size-full object-cover" />
        </div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-r from-obsidian via-obsidian/80 to-transparent [dir=rtl]:bg-gradient-to-l lg:bg-none" aria-hidden="true"></div>
        <div class="container-madar relative grid gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7">
                <span class="section-index !text-brass">12</span>
                <p class="eyebrow mt-6 !text-brass">{{ __('messages.trip.eyebrow') }}</p>
                <h2 id="trip-title" class="type-editorial mt-3 !text-ivory">{{ __('messages.trip.title') }}</h2>
                <p class="mt-5 max-w-2xl text-sm leading-relaxed text-ivory/65">{{ __('messages.trip.subtitle') }}</p>
                <ul class="mt-8 grid gap-3 sm:grid-cols-2">
                    @foreach (['bullet1', 'bullet2', 'bullet3'] as $bullet)
                        <li class="flex items-start gap-2 text-xs text-ivory/65">
                            <svg class="mt-0.5 size-4 shrink-0 text-brass" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="m5 13 4 4L19 7"/></svg>
                            {{ __('messages.trip.'.$bullet) }}
                        </li>
                    @endforeach
                </ul>
                <div class="mt-9 flex flex-wrap gap-3">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary">{{ __('messages.cta.quote') }} <span class="flip-icon" aria-hidden="true">&rarr;</span></a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('track.create'))
                        <a href="{{ route('track.create') }}" class="btn border border-ivory/30 px-5 py-3 text-sm font-semibold text-ivory hover:border-brass hover:text-brass">{{ __('messages.cta.track') }}</a>
                    @endif
                </div>
            </div>
            <div class="hidden items-center justify-center lg:col-span-5 lg:flex">
                <x-orbit-mark animated class="size-72 text-brass/50" />
            </div>
        </div>
    </section>

        {{-- 13 — EDITORIAL JOURNAL --}}
        @if ($stories->count() > 0)
            <section id="editorial-journal" class="editorial-section" aria-labelledby="journal-title">
                <span class="section-index">13</span>
                <x-section-heading :title="__('messages.journal.title')"
                                   :subtitle="__('messages.journal.subtitle')"
                                   :eyebrow="__('messages.journal.eyebrow')"
                                   route="blog.index"
                                   :actionLabel="__('messages.common.view_all')"
                                   class="!mt-3" />
                <ol class="mt-8 divide-y divide-obsidian/10 border-y border-obsidian/10">
                    @foreach ($stories as $post)
                        <li class="reveal" style="--stagger-index: {{ $loop->index }}">
                            <a href="{{ route('blog.show', madar_field($post, 'slug', app()->getLocale(), (string) $post->slug)) }}"
                               class="group grid gap-2 py-5 sm:grid-cols-12 sm:items-center">
                                <span class="type-meta !text-brass sm:col-span-2">{{ $post->published_at ? madar_date_label($post->published_at) : '—' }}</span>
                                <span class="type-card text-primary group-hover:text-forest sm:col-span-8">{{ madar_field($post, 'title') }}</span>
                                <span class="flip-icon text-forest sm:col-span-2 sm:text-end" aria-hidden="true">&rarr;</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif
    </div>

    {{-- 14 — FINAL CONVERSION --}}
    <section id="final-conversion" class="relative overflow-hidden bg-forest py-20 text-ivory sm:py-28" aria-labelledby="final-title">
        <div class="container-madar relative grid gap-10 lg:grid-cols-12 lg:items-center">
            <div class="lg:col-span-8">
                <span class="section-index !text-brass">14</span>
                <p class="eyebrow mt-6 !text-brass">{{ __('messages.final.eyebrow') }}</p>
                <h2 id="final-title" class="type-display mt-4 !text-ivory">{{ __('messages.final.title') }}</h2>
                <p class="mt-6 max-w-2xl text-sm leading-relaxed text-ivory/70 sm:text-base">{{ __('messages.final.subtitle') }}</p>
                <div class="mt-9 flex flex-wrap gap-3">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-accent">{{ __('messages.final.cta') }} <span class="flip-icon" aria-hidden="true">&rarr;</span></a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('destinations.index'))
                        <a href="{{ route('destinations.index') }}" class="btn border border-ivory/35 px-5 py-3 text-sm font-semibold text-ivory hover:border-brass hover:text-brass">{{ __('messages.hero.secondary') }}</a>
                    @endif
                </div>
                <p class="mt-6 text-[11px] text-ivory/45">{{ __('messages.final.note') }}</p>
            </div>
            <div class="lg:col-span-4">
                <div class="border-t border-ivory/25 pt-6">
                    <p class="type-meta !text-brass">MADAR — BEYOND THE ORDINARY</p>
                    <div class="orbit-rule mt-5 opacity-60"></div>
                    <p class="type-editorial mt-6 !text-2xl !text-ivory">{{ __('messages.tagline') }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 15 — PREMIUM FOOTER is rendered by layouts.app after this section. --}}
@endsection
