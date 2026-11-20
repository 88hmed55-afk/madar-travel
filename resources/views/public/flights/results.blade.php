@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.flights.results.title'))

@section('content')
    @php
        $searchData = is_object($search) ? (method_exists($search, 'toArray') ? $search->toArray() : get_object_vars($search)) : (array) ($search ?? []);
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <x-section-heading :title="__('messages.flights.results.title')" />

        <div class="mb-6 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.search.origin') }}</p><p class="font-semibold text-primary">{{ data_get($searchData, 'origin', __('messages.common.not_available')) }}</p></div>
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.common.destination') }}</p><p class="font-semibold text-primary">{{ data_get($searchData, 'destination', __('messages.common.not_available')) }}</p></div>
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.search.departure_date') }}</p><p class="font-semibold text-primary">{{ madar_date_label(data_get($searchData, 'departure_date')) }}</p></div>
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.search.return_date') }}</p><p class="font-semibold text-primary">{{ madar_date_label(data_get($searchData, 'return_date')) }}</p></div>
        </div>

        @if (! ($providerEnabled ?? false))
            <x-alert tone="warning" :title="__('messages.common.request_quote')">{{ __('messages.flights.manual_notice') }}</x-alert>
        @endif

        @forelse ($offers ?? [] as $offer)
            <div class="card mb-4 flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="min-w-0">
                    <p class="text-xs text-muted">{{ __('messages.flights.offer.carrier') }}</p>
                    <p class="font-semibold text-primary">{{ $offer->supplier?->name ?? __('messages.common.not_available') }}</p>
                    <p class="muted mt-1 text-xs">{{ __('messages.flights.offer.source') }}: {{ madar_date_label($offer->queried_at, true) }}</p>
                    @if (madar_is_demo_offer($offer))
                        <span class="badge-demo mt-2">{{ __('messages.common.demo') }}</span>
                    @endif
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <div>
                        <p class="text-xs text-muted">{{ __('messages.common.total') }}</p>
                        <p class="text-lg font-bold text-primary">{{ madar_money($offer->price, data_get($offer, 'currency.code', config('madar.base_currency', 'YER'))) }}</p>
                    </div>
                    <x-status-pill :status="$offer->status ?? 'quoted'" />
                    <a class="btn-primary" href="{{ route('flight-offers.show', $offer) }}">{{ __('messages.common.view_details') }}</a>
                </div>
            </div>
        @empty
            <div class="space-y-4">
                <x-empty-state :message="__('messages.flights.results.empty')" />
                @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                    <div class="text-center">
                        <a class="btn-primary" href="{{ route('booking.create', ['service_type' => 'flight']) }}">{{ __('messages.flights.results.manual_cta') }}</a>
                    </div>
                @endif
            </div>
        @endforelse
    </div>
@endsection
