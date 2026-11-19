@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.hotel_desk.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.hotel_desk.title')" />

    <form method="GET" action="{{ route('admin.hotel-desk.index') }}" class="card-pad mb-6">
        <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
            'pending' => 'pending', 'searching' => 'searching', 'offered' => 'offered',
            'booked' => 'booked', 'cancelled' => 'cancelled',
        ]" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.hotel-desk.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    <section class="card-pad">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.hotel_desk.searches') }}</h2>
        @if ($searches->isEmpty())
            <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead>
                        <tr>
                            <th>{{ __('messages.common.reference') }}</th>
                            <th>{{ __('messages.admin.destinations.title') }}</th>
                            <th>{{ __('messages.common.check_in') }}</th>
                            <th>{{ __('messages.common.check_out') }}</th>
                            <th>{{ __('messages.common.rooms') }}</th>
                            <th>{{ __('messages.common.status') }}</th>
                            <th class="text-end">{{ __('messages.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($searches as $search)
                            <tr>
                                <td class="font-mono text-xs font-semibold text-primary" dir="ltr">#{{ $search->id }}</td>
                                <td>{{ data_get($search, 'destination.title', __('messages.common.not_available')) }}</td>
                                <td>{{ madar_date_label($search->check_in) }}</td>
                                <td>{{ madar_date_label($search->check_out) }}</td>
                                <td>{{ $search->rooms_count }}</td>
                                <td><x-status-pill :status="$search->status" /></td>
                                <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.hotel-desk.show', $search) }}">{{ __('messages.common.view_details') }}</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$searches" />
        @endif
    </section>

    <section class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.hotel_desk.offers') }}</h2>
        @if ($offers->isEmpty())
            <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead>
                        <tr>
                            <th>{{ __('messages.hotels.property') }}</th>
                            <th>{{ __('messages.admin.suppliers.title') }}</th>
                            <th>{{ __('messages.common.total') }}</th>
                            <th>{{ __('messages.common.expires_at') }}</th>
                            <th>{{ __('messages.common.status') }}</th>
                            <th class="text-end">{{ __('messages.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($offers as $offer)
                            <tr>
                                <td class="font-semibold text-primary">{{ $offer->property_name }}</td>
                                <td>{{ data_get($offer, 'supplier.name', __('messages.common.not_available')) }}</td>
                                <td class="font-semibold text-primary">{{ madar_money($offer->total_price, data_get($offer, 'currency.code')) }}</td>
                                <td>{{ madar_date_label($offer->expires_at, true) }}</td>
                                <td><x-status-pill :status="$offer->status" /></td>
                                <td class="text-end">
                                    @if ($offer->searchRequest)
                                        <a class="btn-ghost btn-sm" href="{{ route('admin.hotel-desk.show', $offer->searchRequest) }}">{{ __('messages.common.view_details') }}</a>
                                    @else
                                        {{ __('messages.common.not_available') }}
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
