@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.customers.title').' '.$customer->name)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.customers.index') }}">{{ __('messages.admin.customers.title') }}</a>
        <span aria-hidden="true">/</span>
        <span>{{ $customer->name }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-primary">{{ $customer->name }}</h1>
                <p class="muted mt-1 font-mono text-xs" dir="ltr">{{ $customer->customer_no }}</p>
            </div>
            <x-status-pill :status="$customer->status ?? 'active'" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.common.email') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $customer->email }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.phone') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $customer->phone ?? __('messages.common.not_available') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.branch') }}</dt><dd class="font-semibold text-primary">{{ data_get($customer, 'branch.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.date') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($customer->created_at) }}</dd></div>
        </dl>

        @if ($customer->user)
            <p class="muted mt-4 border-t border-sand pt-4 text-sm">
                {{ __('messages.admin.customers.linked_user') }}:
                <span dir="ltr">{{ $customer->user->email }}</span>
            </p>
        @endif
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.bookings.title') }}</h2>
            @if ($customer->bookings->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($customer->bookings as $booking)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                            <a class="link font-mono text-xs" href="{{ route('admin.bookings.show', $booking) }}" dir="ltr">{{ $booking->booking_no }}</a>
                            <span class="font-semibold text-primary">{{ madar_money($booking->total, data_get($booking, 'currency.code')) }}</span>
                            <x-status-pill :status="$booking->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.requests.title') }}</h2>
            @if ($customer->bookingRequests->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($customer->bookingRequests as $requestItem)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                            <a class="link font-mono text-xs" href="{{ route('admin.requests.show', $requestItem) }}" dir="ltr">{{ $requestItem->public_reference }}</a>
                            <span class="text-xs text-muted">{{ madar_date_label($requestItem->created_at) }}</span>
                            <x-status-pill :status="$requestItem->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.travelers.title') }}</h2>
        @if ($customer->travelers->isEmpty())
            <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead>
                        <tr>
                            <th>{{ __('messages.common.name') }}</th>
                            <th>{{ __('messages.common.nationality') }}</th>
                            <th>{{ __('messages.common.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($customer->travelers as $traveler)
                            <tr>
                                <td class="font-semibold text-primary">{{ trim($traveler->first_name.' '.$traveler->last_name) }}</td>
                                <td>{{ $traveler->nationality ?? __('messages.common.not_available') }}</td>
                                <td>{{ madar_date_label($traveler->created_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
