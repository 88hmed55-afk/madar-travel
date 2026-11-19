@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.quotes.title').' '.$quote->quote_no)

@section('content')
    <x-alert tone="warning">{{ __('messages.booking.confirmation.text') }}</x-alert>

    <div class="card-pad mt-6">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-mono text-2xl font-bold text-primary" dir="ltr">{{ $quote->quote_no }}</h1>
                <p class="muted mt-1">{{ __('messages.admin.quotes.version') }} {{ $quote->version }} · {{ madar_date_label($quote->created_at, true) }}</p>
            </div>
            <x-status-pill :status="$quote->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.title') }}</dt><dd class="font-mono font-semibold text-primary" dir="ltr">{{ data_get($quote, 'booking.booking_no', '—') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.customer') }}</dt><dd class="font-semibold text-primary">{{ data_get($quote, 'booking.customer.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.expires_at') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($quote->expires_at, true) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.total') }}</dt><dd class="font-semibold text-primary">{{ madar_money($quote->total, data_get($quote, 'currency.code')) }}</dd></div>
        </dl>

        @if ($quote->status === 'draft')
            <form method="POST" action="{{ route('admin.quotes.send', $quote) }}" class="mt-6 border-t border-sand pt-5">
                @csrf
                <button class="btn-primary btn-sm" type="submit">{{ __('messages.admin.quotes.send') }}</button>
            </form>
        @endif
    </div>

    <div class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.quotes.items') }}</h2>
        @if (($quote->items ?? collect())->isEmpty())
            <p class="muted mt-3">{{ __('messages.customer.bookings.no_items') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead><tr>
                        <th>{{ __('messages.common.details') }}</th>
                        <th>{{ __('messages.common.quantity') }}</th>
                        <th>{{ __('messages.common.unit_price') }}</th>
                        <th>{{ __('messages.common.taxes') }}</th>
                        <th>{{ __('messages.common.discount') }}</th>
                        <th>{{ __('messages.common.line_total') }}</th>
                    </tr></thead>
                    <tbody>
                        @foreach ($quote->items as $item)
                            <tr>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>{{ madar_money($item->unit_price, data_get($quote, 'currency.code')) }}</td>
                                <td>{{ madar_money($item->tax, data_get($quote, 'currency.code')) }}</td>
                                <td>{{ madar_money($item->discount, data_get($quote, 'currency.code')) }}</td>
                                <td class="font-semibold text-primary">{{ madar_money($item->total, data_get($quote, 'currency.code')) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif

        @if ($quote->terms_snapshot)
            <div class="mt-6 border-t border-sand pt-5">
                <p class="text-xs text-muted">{{ __('messages.common.terms') }}</p>
                <p class="muted mt-1 whitespace-pre-line">{{ $quote->terms_snapshot }}</p>
            </div>
        @endif
    </div>
@endsection
