@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.flights.offer.title'))

@section('content')
    @php
        $currencyCode = data_get($offer, 'currency.code', config('madar.base_currency', 'YER'));
        $segments = isset($offer->segments) && is_iterable($offer->segments) ? $offer->segments : collect();
        $expired = $offer->expires_at && \Illuminate\Support\Carbon::parse($offer->expires_at)->isPast();
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <x-section-heading :title="__('messages.flights.offer.title')" />
        @if ($isDemo ?? false)
            <div class="mb-6"><x-alert tone="warning">{{ __('messages.demo.flight_data_notice') }}</x-alert></div>
        @endif
        @if ($expired)
            <div class="mb-6"><x-alert tone="danger">{{ __('messages.flights.offer.expired') }}</x-alert></div>
        @endif

        {{-- EDITORIAL REASSURANCE BAND --}}
        <section class="mb-6 grid gap-6 rounded-2xl border border-border-card bg-surface p-6 sm:p-8 lg:grid-cols-12 lg:items-center" aria-labelledby="flight-offer-reassurance-title">
            <div class="lg:col-span-7">
                <p class="eyebrow">{{ __('messages.flights.results.eyebrow') }}</p>
                <h2 id="flight-offer-reassurance-title" class="type-card mt-2">{{ __('messages.flights.results.subtitle') }}</h2>
                <p class="type-meta mt-6">{{ __('messages.flights.results.next') }}</p>
                <ul class="mt-3 space-y-2 border-t border-border-card pt-4">
                    @foreach (['flights.results.next1', 'flights.results.next2', 'flights.results.next3'] as $nextKey)
                        <li class="flex gap-3 text-xs leading-relaxed text-body">
                            <span class="font-mono text-brass">0{{ $loop->iteration }}</span>
                            <span>{{ __('messages.'.$nextKey) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
            <div class="lg:col-span-5">
                <div class="frame aspect-[16/9] overflow-hidden rounded-xl border border-border-card bg-sand">
                    <x-responsive-image image="flight-terminal" :alt="''" sizes="(max-width: 1024px) 100vw, 40vw" class="size-full object-cover" />
                </div>
            </div>
        </section>

        <div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
            <div class="space-y-6">
                <section class="card-pad">
                    <h2 class="text-lg font-bold text-heading">{{ __('messages.flights.offer.segments') }}</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($segments as $segment)
                            <div class="rounded-sm border border-sand p-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <p class="text-sm font-bold text-heading">{{ $segment->origin }} &rarr; {{ $segment->destination }}</p>
                                    <span class="chip">{{ __('messages.flights.offer.flight_no') }}: {{ $segment->flight_no ?? __('messages.common.not_available') }}</span>
                                </div>
                                <div class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                                    <div><p class="text-xs text-muted">{{ __('messages.flights.offer.departs') }}</p><p class="font-medium text-heading">{{ madar_date_label($segment->departs_at, true) }} {{ $segment->timezone }}</p></div>
                                    <div><p class="text-xs text-muted">{{ __('messages.flights.offer.arrives') }}</p><p class="font-medium text-heading">{{ madar_date_label($segment->arrives_at, true) }}</p></div>
                                    <div><p class="text-xs text-muted">{{ __('messages.flights.offer.carrier') }}</p><p class="font-medium text-heading">{{ $segment->carrier ?? __('messages.common.not_available') }}</p></div>
                                    <div><p class="text-xs text-muted">{{ __('messages.search.cabin') }}</p><p class="font-medium text-heading">{{ $segment->cabin ?? __('messages.common.not_available') }}</p></div>
                                </div>
                                @if ($segment->baggage)
                                    <p class="mt-3 text-xs text-muted">{{ __('messages.flights.offer.baggage') }}: {{ $segment->baggage }}</p>
                                @endif
                            </div>
                        @empty
                            <x-empty-state :message="__('messages.common.no_data')" />
                        @endforelse
                    </div>
                </section>

                <section class="card-pad">
                    <h2 class="text-lg font-bold text-heading">{{ __('messages.flights.offer.fare_rules') }}</h2>
                    <p class="muted mt-2">{{ __('messages.flights.offer.recheck') }}</p>
                    @if ($offer->offer_reference)
                        <p class="mt-3 text-xs text-muted">{{ __('messages.common.reference') }}: <code class="font-mono text-heading">{{ $offer->offer_reference }}</code></p>
                    @endif
                </section>
            </div>

            <aside>
                <div class="card-pad lg:sticky sticky-below-header">
                    <p class="text-xs text-muted">{{ __('messages.common.subtotal') }}</p>
                    <p class="text-2xl font-bold text-heading">{{ madar_display_money($offer->price, $currencyCode) }}</p>
                    <div class="divider my-4"></div>
                    <dl class="space-y-2 text-sm">
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('messages.common.taxes') }}</dt><dd class="font-medium text-heading">{{ madar_display_money($offer->taxes ?? 0, $currencyCode) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('messages.common.total') }}</dt><dd class="font-semibold text-heading">{{ madar_display_money(($offer->price ?? 0) + ($offer->taxes ?? 0), $currencyCode) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('messages.flights.results.updated') }}</dt><dd class="text-heading">{{ madar_date_label($offer->queried_at, true) }}</dd></div>
                        <div class="flex justify-between gap-3"><dt class="text-muted">{{ __('messages.common.expires_at') }}</dt><dd class="text-heading">{{ madar_date_label($offer->expires_at, true) }}</dd></div>
                    </dl>
                    @if (! $expired && ! ($isDemo ?? false) && \Illuminate\Support\Facades\Route::has('booking.create'))
                        <a class="btn-primary mt-5 w-full" href="{{ route('booking.create', ['service_type' => 'flight', 'service_ref_id' => $offer->id]) }}">
                            {{ __('messages.flights.offer.book') }}
                        </a>
                    @elseif ($isDemo ?? false)
                        <p class="muted mt-5 text-xs">{{ __('messages.demo.flight_not_bookable') }}</p>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('flights.results'))
                        <a class="btn-ghost mt-2 w-full" href="{{ url()->previous() }}">{{ __('messages.flights.offer.back') }}</a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
