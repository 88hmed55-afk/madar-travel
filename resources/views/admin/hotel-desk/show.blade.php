@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.hotel_desk.title').' #'.$search->id)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.hotel-desk.index') }}">{{ __('messages.admin.hotel_desk.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">#{{ $search->id }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-primary">{{ data_get($search, 'destination.title', __('messages.common.not_available')) }}</h1>
                <p class="muted mt-1">{{ madar_date_label($search->created_at, true) }}</p>
            </div>
            <x-status-pill :status="$search->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.common.check_in') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($search->check_in) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.check_out') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($search->check_out) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.rooms') }}</dt><dd class="font-semibold text-primary">{{ $search->rooms_count }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.title') }}</dt><dd class="font-mono font-semibold text-primary" dir="ltr">{{ data_get($search, 'booking.booking_no', __('messages.common.not_available')) }}</dd></div>
        </dl>

        @if (! empty($search->guest_mix) && is_array($search->guest_mix))
            <div class="mt-4 border-t border-sand pt-4">
                <p class="text-xs text-muted">{{ __('messages.common.travelers') }}</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($search->guest_mix as $type => $count)
                        <span class="pill-neutral">{{ $type }}: {{ $count }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <section class="mt-6 space-y-4">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.hotel_desk.offers') }}</h2>
        @if ($search->offers->isEmpty())
            <x-empty-state :message="__('messages.common.no_data')" />
        @else
            @foreach ($search->offers as $offer)
                <article class="card-pad">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-bold text-primary">{{ $offer->property_name }}</h3>
                            <p class="muted mt-1 text-xs">{{ data_get($offer, 'supplier.name', __('messages.common.not_available')) }} · {{ madar_date_label($offer->queried_at, true) }}</p>
                        </div>
                        <div class="text-end">
                            <p class="font-bold text-primary">{{ madar_money($offer->total_price, data_get($offer, 'currency.code')) }}</p>
                            <x-status-pill :status="$offer->status" />
                        </div>
                    </div>

                    <dl class="mt-5 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
                        <div><dt class="text-xs text-muted">{{ __('messages.hotels.room_type') }}</dt><dd class="font-semibold text-primary">{{ $offer->room_type ?? __('messages.common.not_available') }}</dd></div>
                        <div><dt class="text-xs text-muted">{{ __('messages.hotels.room_capacity') }}</dt><dd class="font-semibold text-primary">{{ $offer->room_capacity ?? __('messages.common.not_available') }}</dd></div>
                        <div><dt class="text-xs text-muted">{{ __('messages.hotels.meal_plan') }}</dt><dd class="font-semibold text-primary">{{ $offer->meal_plan ?? __('messages.common.not_available') }}</dd></div>
                        <div><dt class="text-xs text-muted">{{ __('messages.common.expires_at') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($offer->expires_at, true) }}</dd></div>
                    </dl>

                    @if ($offer->cancellation_terms)
                        <p class="muted mt-4 border-t border-sand pt-4 text-sm">{{ $offer->cancellation_terms }}</p>
                    @endif
                </article>
            @endforeach
        @endif
    </section>
@endsection
