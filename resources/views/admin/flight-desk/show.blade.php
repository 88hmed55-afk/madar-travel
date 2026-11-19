@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.flight_desk.title').' #'.$search->id)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.flight-desk.index') }}">{{ __('messages.admin.flight_desk.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">#{{ $search->id }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-mono text-2xl font-bold text-primary" dir="ltr">{{ $search->origin }} → {{ $search->destination }}</h1>
                <p class="muted mt-1">{{ madar_date_label($search->created_at, true) }}</p>
            </div>
            <x-status-pill :status="$search->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.admin.customers.title') }}</dt><dd class="font-semibold text-primary">{{ data_get($search, 'customer.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.flights.trip_type') }}</dt><dd class="font-semibold text-primary">{{ $search->trip_type ?? __('messages.common.not_available') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.flights.departure') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($search->departure_date) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.flights.return') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($search->return_date) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.flights.cabin') }}</dt><dd class="font-semibold text-primary">{{ $search->cabin ?? __('messages.common.not_available') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.title') }}</dt><dd class="font-mono font-semibold text-primary" dir="ltr">{{ data_get($search, 'booking.booking_no', __('messages.common.not_available')) }}</dd></div>
        </dl>

        @if (! empty($search->passenger_mix) && is_array($search->passenger_mix))
            <div class="mt-4 border-t border-sand pt-4">
                <p class="text-xs text-muted">{{ __('messages.common.travelers') }}</p>
                <div class="mt-2 flex flex-wrap gap-2">
                    @foreach ($search->passenger_mix as $type => $count)
                        <span class="pill-neutral">{{ $type }}: {{ $count }}</span>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <section class="mt-6 space-y-4">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.flight_desk.offers') }}</h2>
        @if ($search->offers->isEmpty())
            <x-empty-state :message="__('messages.common.no_data')" />
        @else
            @foreach ($search->offers as $offer)
                <article class="card-pad">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <h3 class="font-mono text-lg font-bold text-primary" dir="ltr">{{ $offer->offer_reference }}</h3>
                            <p class="muted mt-1 text-xs">{{ data_get($offer, 'supplier.name', __('messages.common.not_available')) }} · {{ madar_date_label($offer->queried_at, true) }}</p>
                        </div>
                        <div class="text-end">
                            <p class="font-bold text-primary">{{ madar_money($offer->price, data_get($offer, 'currency.code')) }}</p>
                            <x-status-pill :status="$offer->status" />
                        </div>
                    </div>

                    @if ($offer->segments->isNotEmpty())
                        <div class="table-wrap mt-5">
                            <table class="table-madar">
                                <thead>
                                    <tr>
                                        <th>{{ __('messages.common.reference') }}</th>
                                        <th>{{ __('messages.admin.flight_desk.carrier') }}</th>
                                        <th>{{ __('messages.flights.from') }}</th>
                                        <th>{{ __('messages.flights.to') }}</th>
                                        <th>{{ __('messages.common.date') }}</th>
                                        <th>{{ __('messages.flights.cabin') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($offer->segments as $segment)
                                        <tr>
                                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $segment->flight_no }}</td>
                                            <td>{{ $segment->carrier ?? __('messages.common.not_available') }}</td>
                                            <td dir="ltr">{{ $segment->origin }} <span class="text-xs text-muted">{{ madar_date_label($segment->departs_at, true) }}</span></td>
                                            <td dir="ltr">{{ $segment->destination }} <span class="text-xs text-muted">{{ madar_date_label($segment->arrives_at, true) }}</span></td>
                                            <td>{{ madar_date_label($segment->departs_at) }}</td>
                                            <td>{{ $segment->cabin ?? __('messages.common.not_available') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </article>
            @endforeach
        @endif
    </section>
@endsection
