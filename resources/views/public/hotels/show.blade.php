@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.hotels.show.title'))

@section('content')
    @php
        $currencyCode = data_get($offer, 'currency.code', config('madar.base_currency', 'YER'));
        $expired = $offer->expires_at && \Illuminate\Support\Carbon::parse($offer->expires_at)->isPast();
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <x-section-heading :title="$offer->property_name" :subtitle="__('messages.hotels.show.title')" />

        @if ($expired)
            <div class="mb-6"><x-alert tone="danger">{{ __('messages.hotels.show.expired') }}</x-alert></div>
        @endif

        <div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
            <div class="space-y-6">
                <section class="card-pad">
                    <h2 class="text-lg font-bold text-primary">{{ __('messages.common.details') }}</h2>
                    <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                        <div><dt class="text-xs text-muted">{{ __('messages.hotels.show.room_type') }}</dt><dd class="font-medium text-primary">{{ $offer->room_type ?? __('messages.common.not_available') }}</dd></div>
                        <div><dt class="text-xs text-muted">{{ __('messages.hotels.show.capacity') }}</dt><dd class="font-medium text-primary">{{ $offer->room_capacity }} {{ __('messages.common.travelers') }}</dd></div>
                        <div><dt class="text-xs text-muted">{{ __('messages.hotels.show.meal_plan') }}</dt><dd class="font-medium text-primary">{{ $offer->meal_plan ?? __('messages.common.not_available') }}</dd></div>
                        <div><dt class="text-xs text-muted">{{ __('messages.common.currency') }}</dt><dd class="font-medium text-primary">{{ $currencyCode }}</dd></div>
                    </dl>
                </section>

                <section class="card-pad">
                    <h2 class="text-lg font-bold text-primary">{{ __('messages.hotels.show.cancellation') }}</h2>
                    <p class="muted mt-2 whitespace-pre-line">{{ $offer->cancellation_terms ?? __('messages.common.not_available') }}</p>
                </section>

                <section class="card-pad">
                    <h2 class="text-lg font-bold text-primary">{{ __('messages.hotels.show.source') }}</h2>
                    <p class="muted mt-2">{{ __('messages.flights.results.updated') }}: {{ madar_date_label($offer->queried_at, true) }}</p>
                    @if ($offer->expires_at)
                        <p class="muted">{{ __('messages.common.expires_at') }}: {{ madar_date_label($offer->expires_at, true) }}</p>
                    @endif
                </section>
            </div>

            <aside>
                <div class="card-pad lg:sticky lg:top-24">
                    <p class="text-xs text-muted">{{ __('messages.common.total') }}</p>
                    <p class="text-2xl font-bold text-primary">{{ madar_money($offer->total_price, $currencyCode) }}</p>
                    <p class="help-text">{{ __('messages.flights.offer.recheck') }}</p>
                    @if (! $expired && \Illuminate\Support\Facades\Route::has('booking.create'))
                        <a class="btn-primary mt-4 w-full" href="{{ route('booking.create', ['service_type' => 'hotel', 'service_ref_id' => $offer->id]) }}">
                            {{ __('messages.hotels.show.book') }}
                        </a>
                    @endif
                    <a class="btn-ghost mt-2 w-full" href="{{ url()->previous() }}">{{ __('messages.hotels.show.back') }}</a>
                </div>
            </aside>
        </div>
    </div>
@endsection
