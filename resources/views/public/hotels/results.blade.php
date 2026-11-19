@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.hotels.results.title'))

@section('content')
    @php
        $searchData = is_object($search) ? (method_exists($search, 'toArray') ? $search->toArray() : get_object_vars($search)) : (array) ($search ?? []);
        $nights = null;
        try {
            if (data_get($searchData, 'check_in') && data_get($searchData, 'check_out')) {
                $nights = \Illuminate\Support\Carbon::parse($searchData['check_in'])->diffInDays($searchData['check_out']);
            }
        } catch (\Throwable $e) {
            $nights = null;
        }
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <x-section-heading :title="__('messages.hotels.results.title')" />

        <div class="mb-6 grid gap-3 sm:grid-cols-4">
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.common.check_in') }}</p><p class="font-semibold text-primary">{{ madar_date_label(data_get($searchData, 'check_in')) }}</p></div>
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.common.check_out') }}</p><p class="font-semibold text-primary">{{ madar_date_label(data_get($searchData, 'check_out')) }}</p></div>
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.common.nights') }}</p><p class="font-semibold text-primary">{{ $nights ?? __('messages.common.not_available') }}</p></div>
            <div class="card p-4"><p class="text-xs text-muted">{{ __('messages.search.rooms') }}</p><p class="font-semibold text-primary">{{ data_get($searchData, 'rooms_count', __('messages.common.not_available')) }}</p></div>
        </div>

        @if (! ($providerEnabled ?? false))
            <x-alert tone="warning" :title="__('messages.common.request_quote')">{{ __('messages.hotels.manual_notice') }}</x-alert>
        @endif

        @forelse ($offers ?? [] as $offer)
            <div class="card mb-4 flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-base font-bold text-primary">{{ $offer->property_name }}</h2>
                    <p class="muted text-xs">{{ $offer->room_type }} · {{ $offer->room_capacity }} {{ __('messages.common.travelers') }}</p>
                    <p class="mt-1 text-xs text-muted">{{ __('messages.hotels.show.source') }}: {{ madar_date_label($offer->queried_at, true) }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <x-price :amount="$offer->total_price" :currency="data_get($offer, 'currency.code')" />
                    <x-status-pill :status="$offer->status ?? 'quoted'" />
                    @if (\Illuminate\Support\Facades\Route::has('hotels.show'))
                        <a class="btn-primary" href="{{ route('hotels.show', $offer) }}">{{ __('messages.common.view_details') }}</a>
                    @endif
                </div>
            </div>
        @empty
            <div class="space-y-4">
                <x-empty-state :message="__('messages.hotels.results.empty')" />
                @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                    <div class="text-center">
                        <a class="btn-primary" href="{{ route('booking.create', ['service_type' => 'hotel']) }}">{{ __('messages.hotels.results.manual_cta') }}</a>
                    </div>
                @endif
            </div>
        @endforelse
    </div>
@endsection
