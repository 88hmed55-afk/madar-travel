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

        {{-- EDITORIAL REASSURANCE BAND --}}
        <section class="relative isolate mb-8 overflow-hidden rounded-3xl border border-border-card bg-carbon text-ivory" aria-labelledby="hotels-reassurance-title">
            <div class="grid lg:grid-cols-12">
                <div class="relative min-h-[220px] overflow-hidden bg-canvas lg:col-span-5">
                    <x-responsive-image image="hotel-grand-lobby" :alt="''" sizes="(max-width: 1024px) 100vw, 42vw" class="absolute inset-0 size-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-carbon/50 to-transparent" aria-hidden="true"></div>
                </div>
                <div class="px-6 py-9 sm:px-9 sm:py-11 lg:col-span-7">
                    <p class="eyebrow !text-brass">{{ __('messages.hotels.results.eyebrow') }}</p>
                    <h2 id="hotels-reassurance-title" class="type-section mt-2 !text-ivory">{{ __('messages.editorial.hotels.title') }}</h2>
                    <p class="mt-4 text-sm leading-relaxed text-ivory/70">{{ __('messages.hotels.results.subtitle') }}</p>
                    <p class="type-meta mt-7 !text-brass">{{ __('messages.hotels.results.next') }}</p>
                    <ol class="mt-3 space-y-2 border-t border-ivory/15 pt-4">
                        @foreach (['hotels.results.next1', 'hotels.results.next2', 'hotels.results.next3'] as $nextKey)
                            <li class="flex gap-3 text-xs leading-relaxed text-ivory/70">
                                <span class="font-mono text-brass">0{{ $loop->iteration }}</span>
                                <span>{{ __('messages.'.$nextKey) }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            </div>
        </section>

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
