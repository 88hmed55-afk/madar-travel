@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($destination, 'title'))

@section('content')
    @php
        $title = madar_field($destination, 'title');
        $summary = madar_field($destination, 'summary', app()->getLocale(), '');
        $body = madar_field($destination, 'body', app()->getLocale(), '');
        $bestTime = madar_field($destination, 'best_time', app()->getLocale(), '');
        $cover = madar_media_url($destination->coverMedia ?? null);
        $country = $destination->city?->country ? madar_field($destination->city->country, 'name') : '';
        $imageSet = madar_destination_image_set((string) $destination->slug);
        $faqItems = [];
        foreach (($faqs ?? $destination->faqs ?? []) as $faq) {
            $faqItems[] = [
                'question' => madar_field($faq, 'question'),
                'answer' => madar_field($faq, 'answer', app()->getLocale(), ''),
            ];
        }
    @endphp

    {{-- Cinematic Destination Hero --}}
    <section class="relative isolate overflow-hidden bg-carbon text-white">
        <div class="absolute inset-0 -z-20 overflow-hidden" aria-hidden="true">
            @if ($cover)
                <img src="{{ $cover }}" alt="{{ $title }}" class="size-full object-cover opacity-45 scale-105 transition-transform duration-1000">
            @else
                <div class="size-full bg-gradient-to-br from-carbon via-surface to-carbon"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/75 to-carbon/30"></div>
        </div>

        <div class="container-madar relative z-10 py-16 sm:py-24">
            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex items-center gap-2 rounded-full border border-accent/40 bg-surface/60 px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest text-accent backdrop-blur-md">
                    <span class="relative flex size-2">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex size-2 rounded-full bg-accent"></span>
                    </span>
                    <span>{{ __('messages.nav.destinations') }}</span>
                </div>

                @if ($country)
                    <span class="rounded-full border border-white/20 bg-white/10 px-3.5 py-1 text-xs font-semibold text-white backdrop-blur-md">
                        {{ $country }}
                    </span>
                @endif
            </div>

            <h1 class="mt-4 max-w-4xl font-display text-3xl font-black text-white sm:text-5xl lg:text-6xl tracking-tight">
                {{ $title }}
            </h1>

            @if ($summary !== '')
                <p class="mt-4 max-w-3xl text-base leading-relaxed text-white/85 sm:text-lg">
                    {{ $summary }}
                </p>
            @endif

            <div class="mt-8 flex flex-wrap items-center gap-4">
                @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                    <a class="btn-primary"
                       href="{{ route('booking.create', ['service_type' => 'destination', 'service_ref_id' => $destination->id]) }}">
                        <span>{{ __('messages.destinations.inquiry') }}</span>
                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </a>
                @endif
                <a href="#packages-section" class="btn border border-white/30 bg-white/10 px-6 py-3.5 text-sm font-bold text-white backdrop-blur-md hover:border-accent hover:text-accent">
                    {{ __('messages.destinations.show.cta') }}
                </a>
            </div>
        </div>
    </section>

    {{-- Sense of Place — varied, semantic imagery for every destination --}}
    <section class="border-b border-border-card bg-surface py-10 sm:py-14" aria-labelledby="destination-place-title">
        <div class="container-madar grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-5">
                <span class="section-index">01</span>
                <p class="eyebrow mt-5">{{ __('messages.editorial.place.eyebrow') }}</p>
                <h2 id="destination-place-title" class="type-editorial mt-3">{{ __('messages.editorial.place.title') }}</h2>
                <p class="section-lede">{{ __('messages.editorial.place.text') }}</p>
                <div class="orbit-rule mt-7 max-w-xs opacity-70" aria-hidden="true"></div>
                <p class="mt-5 text-[11px] leading-relaxed text-muted">{{ __('messages.editorial.honesty') }}</p>
            </div>

            <div class="lg:col-span-7">
                <p class="type-meta mb-4 !text-brass">{{ __('messages.editorial.destination_gallery') }} · {{ $title }}</p>
                <div class="grid grid-cols-5 gap-3">
                    <div class="frame frame-shadow col-span-3 aspect-[4/3] overflow-hidden border border-border-card bg-sand">
                        <x-responsive-image :image="$imageSet[0]" sizes="(max-width: 1024px) 60vw, 34vw"
                                            class="size-full object-cover transition-transform duration-700 hover:scale-[1.03]" />
                    </div>
                    <div class="col-span-2 grid gap-3">
                        @foreach (array_slice($imageSet, 1, 2) as $galleryKey)
                            <div class="frame frame-shadow aspect-[4/3] overflow-hidden border border-border-card bg-sand">
                                <x-responsive-image :image="$galleryKey" sizes="(max-width: 1024px) 40vw, 22vw"
                                                    class="size-full object-cover transition-transform duration-700 hover:scale-[1.03]" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Editorial Content Layout --}}
    <div class="container-madar py-12 sm:py-16">
        <div class="grid gap-10 lg:grid-cols-[1fr_22rem]">
            <div class="min-w-0 space-y-12">
                {{-- Destination Story & Highlights --}}
                @if ($body !== '')
                    <section class="card p-7 sm:p-10 border border-border-card bg-surface shadow-sm">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="size-2 rounded-full bg-accent"></span>
                            <h2 class="font-display text-2xl font-black text-heading">{{ __('messages.common.overview') }}</h2>
                        </div>
                        <div class="prose max-w-none text-body leading-relaxed whitespace-pre-line text-sm sm:text-base">
                            {{ $body }}
                        </div>
                    </section>
                @endif

                {{-- Best Time & Seasonal Insight --}}
                @if ($bestTime !== '')
                    <section class="card p-6 sm:p-8 border border-border-card bg-surface shadow-sm">
                        <div class="flex items-center gap-3 mb-3">
                            <span class="inline-flex size-9 items-center justify-center rounded-xl bg-accent/15 text-accent">
                                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>
                            </span>
                            <h3 class="font-display text-xl font-bold text-heading">{{ __('messages.destinations.best_time') }}</h3>
                        </div>
                        <p class="text-sm leading-relaxed text-body mt-2">{{ $bestTime }}</p>
                    </section>
                @endif

                {{-- Entry Requirements Alert --}}
                <x-alert tone="warning" :title="__('messages.destinations.entry.title')">
                    {{ __('messages.destinations.entry.text') }}
                </x-alert>

                {{-- Curated Packages in this Destination --}}
                <section id="packages-section" class="space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="font-display text-2xl font-black text-heading">{{ __('messages.destinations.related') }}</h2>
                        <span class="text-xs font-bold text-accent">{{ __('messages.destinations.show.curated') }}</span>
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        @forelse ($packages ?? [] as $package)
                            <x-package-card :package="$package" />
                        @empty
                            <div class="sm:col-span-2">
                                <x-empty-state :message="__('messages.destinations.no_packages')" />
                            </div>
                        @endforelse
                    </div>
                </section>

                {{-- Destination FAQs --}}
                @if (count($faqItems))
                    <section class="space-y-6">
                        <h2 class="font-display text-2xl font-black text-heading">{{ __('messages.common.faq') }}</h2>
                        <x-accordion :items="$faqItems" />
                    </section>
                @endif
            </div>

            {{-- Sticky Concierge Sidebar --}}
            <aside class="space-y-6">
                {{-- Quick Inquiry Box --}}
                <div class="card p-6 border border-border-card bg-surface shadow-md sticky top-24">
                    <div class="flex items-center gap-3 pb-4 border-b border-border-subtle">
                        <span class="inline-flex size-10 items-center justify-center rounded-full bg-accent/15 text-accent font-bold">
                            ✦
                        </span>
                        <div>
                            <h3 class="font-display text-base font-bold text-heading">{{ __('messages.destinations.plan.title') }}</h3>
                            <p class="text-[11px] text-muted">{{ __('messages.destinations.plan.subtitle') }}</p>
                        </div>
                    </div>

                    <ul class="mt-5 space-y-3 text-xs text-body">
                        <li class="flex items-center gap-2">
                            <svg class="size-4 text-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>{{ __('messages.destinations.plan.b1') }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-4 text-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>{{ __('messages.destinations.plan.b2') }}</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="size-4 text-accent shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                            <span>{{ __('messages.destinations.plan.b3') }}</span>
                        </li>
                    </ul>

                    <div class="mt-6 pt-5 border-t border-border-subtle">
                        @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                            <a href="{{ route('booking.create', ['service_type' => 'destination', 'service_ref_id' => $destination->id]) }}"
                               class="btn-primary w-full text-center">
                                {{ __('messages.destinations.plan.quote') }}
                            </a>
                        @endif
                        <a href="{{ route('contact.create') }}" class="btn-ghost w-full text-center mt-3 text-xs">
                            {{ __('messages.destinations.plan.talk') }}
                        </a>
                    </div>

                    {{-- Nearby Destinations --}}
                    @if (count($nearby ?? []))
                        <div class="mt-8 pt-6 border-t border-border-subtle">
                            <h4 class="font-display text-sm font-bold text-heading mb-3">{{ __('messages.destinations.nearby') }}</h4>
                            <ul class="space-y-2">
                                @foreach ($nearby as $item)
                                    <li>
                                        <a class="flex items-center justify-between gap-2 rounded-lg p-2 text-xs font-semibold text-muted hover:bg-canvas hover:text-accent transition-colors"
                                           href="{{ route('destinations.show', madar_field($item, 'slug', app()->getLocale(), (string) $item->slug)) }}">
                                            <span>{{ madar_field($item, 'title') }}</span>
                                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
