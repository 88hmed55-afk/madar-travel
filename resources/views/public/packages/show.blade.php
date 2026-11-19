@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($package, 'title'))

@section('content')
    @php
        $title = madar_field($package, 'title');
        $summary = madar_field($package, 'summary', app()->getLocale(), '');
        $description = madar_field($package, 'description', app()->getLocale(), '');

        $cover = '';
        $gallery = [];
        foreach (($package->media ?? collect()) as $pivot) {
            $url = madar_media_url($pivot->media ?? null);
            if ($url === '') { continue; }
            $gallery[] = $url;
            if ($cover === '' || $pivot->is_cover) { $cover = $url; }
        }
        if ($cover === '' && $package->destination) {
            $cover = madar_media_url($package->destination->coverMedia ?? null);
        }

        $departureList = is_iterable($departures ?? []) ? collect($departures) : collect();
        $firstDeparture = $departureList->first();
        $bookingUrl = route('booking.create', ['service_type' => 'package', 'service_ref_id' => $package->id]);

        $faqItems = [];
        foreach (($faq ?? []) as $faqItem) {
            $faqItems[] = [
                'question' => madar_field($faqItem, 'question'),
                'answer' => madar_field($faqItem, 'answer', app()->getLocale(), ''),
            ];
        }

        $availableFor = function ($departure): int {
            $rows = isset($departure->inventory) && is_iterable($departure->inventory)
                ? collect($departure->inventory)
                : (isset($departure->inventory) ? collect([$departure->inventory]) : collect());
            $total = (int) $rows->sum('total_capacity');
            $held = (int) $rows->sum('held_count');
            $confirmed = (int) $rows->sum('confirmed_count');

            return max(0, $total - $held - $confirmed);
        };
    @endphp

    <section class="relative overflow-hidden bg-obsidian text-white">
        <div class="absolute inset-0 opacity-25" aria-hidden="true">
            @if ($cover)<img src="{{ $cover }}" alt="" class="size-full object-cover">@endif
        </div>
        <div class="container-madar relative py-12 sm:py-16">
            <p class="eyebrow text-brass">{{ __('messages.nav.packages') }}</p>
            <h1 class="mt-3 max-w-3xl text-4xl font-bold text-white sm:text-5xl">{{ $title }}</h1>
            @if ($summary !== '')
                <p class="mt-4 max-w-2xl text-lg text-white/85">{{ $summary }}</p>
            @endif
            <div class="mt-6 flex flex-wrap gap-2">
                <span class="chip border-white/20 bg-ivory/10 text-white">{{ $package->duration_days }} {{ __('messages.common.days') }} / {{ $package->duration_nights }} {{ __('messages.packages.nights') }}</span>
                @if ($package->destination)
                    <span class="chip border-white/20 bg-ivory/10 text-white">{{ madar_field($package->destination, 'title') }}</span>
                @endif
                <span class="chip border-white/20 bg-ivory/10 text-white">{{ __('messages.packages.code') }}: {{ $package->code }}</span>
            </div>
        </div>
    </section>

    @if (count($gallery))
        <div class="container-madar -mt-6 relative">
            <div class="grid gap-3 sm:grid-cols-3">
                @foreach (array_slice($gallery, 0, 3) as $image)
                    <div class="h-40 overflow-hidden rounded-sm border-4 border-sand bg-canvas sm:h-52">
                        <img src="{{ $image }}" alt="{{ $title }}" loading="lazy" decoding="async" class="size-full object-cover">
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="container-madar grid gap-8 py-10 lg:grid-cols-[1fr_22rem] sm:py-14"
         x-data="{ departureId: {{ (int) ($firstDeparture->id ?? 0) }}, travelers: 1 }">
        <div class="min-w-0 space-y-10">

            @if ($description !== '')
                <section>
                    <h2 class="section-title">{{ __('messages.common.overview') }}</h2>
                    <div class="mt-4 whitespace-pre-line text-sm leading-7 text-muted sm:text-base">{{ $description }}</div>
                </section>
            @endif

            <section>
                <h2 class="section-title mb-5">{{ __('messages.packages.itinerary.title') }}</h2>
                @forelse ($itinerary ?? [] as $day)
                    <div class="relative border-sand ps-8 before:absolute before:start-0 before:top-2 before:size-4 before:rounded-full before:border-4 before:border-white before:bg-forest"
                         @class(['border-s' => ! $loop->last, 'pb-6' => ! $loop->last])>
                        <p class="text-xs font-bold uppercase tracking-wide text-forest">{{ __('messages.common.days') }} {{ $day->day_no }}</p>
                        <h3 class="mt-1 text-base font-bold text-primary">{{ madar_field($day, 'title') }}</h3>
                        @php $dayDescription = madar_field($day, 'description', app()->getLocale(), ''); @endphp
                        @if ($dayDescription !== '')
                            <p class="muted mt-1.5 whitespace-pre-line">{{ $dayDescription }}</p>
                        @endif
                        @if ($day->meals || $day->accommodation)
                            <div class="mt-2 flex flex-wrap gap-2 text-xs text-muted">
                                @if ($day->meals)<span class="chip">{{ $day->meals }}</span>@endif
                                @if ($day->accommodation)<span class="chip">{{ $day->accommodation }}</span>@endif
                            </div>
                        @endif
                    </div>
                @empty
                    <x-empty-state :message="__('messages.common.no_data')" />
                @endforelse
            </section>

            <div class="grid gap-5 sm:grid-cols-2">
                @foreach (['included' => $included ?? [], 'excluded' => $excluded ?? []] as $key => $features)
                    <section class="card-pad">
                        <h2 class="text-base font-bold text-primary">{{ __('messages.packages.'.$key.'.title') }}</h2>
                        <ul class="mt-3 space-y-2 text-sm text-muted">
                            @forelse ($features as $feature)
                                <li class="flex gap-2">
                                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full {{ $key === 'included' ? 'bg-forest' : 'bg-clay/15' }}" aria-hidden="true"></span>
                                    <span>{{ madar_field($feature, 'label') }}</span>
                                </li>
                            @empty
                                <li class="muted">{{ __('messages.common.no_data') }}</li>
                            @endforelse
                        </ul>
                    </section>
                @endforeach
            </div>

            <section>
                <h2 class="section-title mb-5">{{ __('messages.packages.departures.title') }}</h2>
                @forelse ($departureList as $departure)
                    @php
                        $available = $availableFor($departure);
                        $prices = isset($departure->prices) && is_iterable($departure->prices) ? collect($departure->prices)->where('is_active', true) : collect();
                    @endphp
                    <div class="card mb-3 overflow-hidden">
                        <label class="flex cursor-pointer flex-wrap items-center justify-between gap-3 p-5 hover:bg-canvas">
                            <span class="flex items-center gap-3">
                                <input type="radio" name="departure_id" value="{{ $departure->id }}"
                                       x-model.number="departureId" class="size-4 text-forest focus:ring-teal">
                                <span>
                                    <span class="block text-sm font-bold text-primary">{{ madar_date_label($departure->starts_at) }}</span>
                                    <span class="block text-xs text-muted">{{ $departure->code }}</span>
                                </span>
                            </span>
                            <span class="flex flex-wrap items-center gap-2">
                                @if ($departure->sale_open && $available > 0)
                                    <span class="pill-success">{{ $available }} {{ __('messages.packages.seats_left') }}</span>
                                @else
                                    <span class="pill-danger">{{ __('messages.packages.no_seats') }}</span>
                                @endif
                            </span>
                        </label>
                        <div x-cloak x-show="departureId === {{ (int) $departure->id }}" class="border-t border-sand px-5 py-4">
                            <h3 class="mb-3 text-sm font-bold text-primary">{{ __('messages.packages.prices.title') }}</h3>
                            @forelse ($prices as $price)
                                @php $currencyCode = data_get($price, 'currency.code'); @endphp
                                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-sand py-2 text-sm last:border-0">
                                    <span class="text-muted">{{ $price->passenger_type }}</span>
                                    <span class="font-semibold text-primary">
                                        @if ($currencyCode)
                                            {{ madar_money($price->price, $currencyCode) }}
                                            @if ((float) $price->fees > 0)
                                                <span class="text-xs font-normal text-muted">+ {{ madar_money($price->fees, $currencyCode) }} {{ __('messages.common.fees') }}</span>
                                            @endif
                                        @else
                                            {{ __('messages.common.price_on_request') }}
                                        @endif
                                    </span>
                                </div>
                            @empty
                                <p class="muted">{{ __('messages.packages.price_not_published') }}</p>
                            @endforelse
                        </div>
                    </div>
                @empty
                    <x-empty-state :message="__('messages.packages.no_departure')" />
                @endforelse
            </section>

            @if ($package->meeting_point)
                <section class="card-pad">
                    <h2 class="text-base font-bold text-primary">{{ __('messages.packages.meeting_point') }}</h2>
                    <p class="muted mt-2">{{ $package->meeting_point }}</p>
                </section>
            @endif

            <section class="card-pad">
                <h2 class="text-base font-bold text-primary">{{ __('messages.packages.policy.title') }}</h2>
                @if ($package->cancellationPolicy)
                    <p class="muted mt-2">{{ madar_field($package->cancellationPolicy, 'name') }}</p>
                @else
                    <p class="muted mt-2">{{ __('messages.common.not_available') }}</p>
                @endif
            </section>

            @if (count($faqItems))
                <section>
                    <h2 class="section-title mb-5">{{ __('messages.common.faq') }}</h2>
                    <x-accordion :items="$faqItems" />
                </section>
            @endif
        </div>

        <aside class="lg:sticky lg:top-24 lg:self-start">
            <div class="card-pad">
                <p class="text-xs font-semibold uppercase tracking-wide text-muted">{{ __('messages.packages.select_departure') }}</p>
                <div class="mt-3">
                    <label class="label" for="booking-travelers">{{ __('messages.packages.travelers_count') }}</label>
                    <input id="booking-travelers" type="number" min="1" max="20" x-model.number="travelers" class="input">
                </div>
                <p class="help-text">{{ __('messages.booking.draft_note') }}</p>
                <a class="btn-primary mt-4 w-full"
                   x-bind:href="'{{ $bookingUrl }}' + '&departure_id=' + (departureId || '') + '&travelers_count=' + travelers">
                    {{ __('messages.common.request_booking') }}
                </a>
                @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                    <a class="btn-ghost mt-2 w-full" href="{{ route('contact.create') }}">{{ __('messages.common.contact_us') }}</a>
                @endif
            </div>
        </aside>
    </div>
@endsection
