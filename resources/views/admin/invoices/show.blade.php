@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.invoices.title').' '.$invoice->invoice_no)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.invoices.index') }}">{{ __('messages.admin.invoices.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">{{ $invoice->invoice_no }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-mono text-2xl font-bold text-primary" dir="ltr">{{ $invoice->invoice_no }}</h1>
                <p class="muted mt-1">{{ madar_date_label($invoice->issued_at ?? $invoice->created_at, true) }}</p>
            </div>
            <x-status-pill :status="$invoice->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-3">
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.title') }}</dt><dd class="font-mono font-semibold text-primary" dir="ltr">{{ data_get($invoice, 'booking.booking_no', '—') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.subtotal') }}</dt><dd class="font-semibold text-primary">{{ madar_money($invoice->subtotal, data_get($invoice, 'currency.code')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.total') }}</dt><dd class="text-lg font-bold text-primary">{{ madar_money($invoice->total, data_get($invoice, 'currency.code')) }}</dd></div>
        </dl>
    </div>

    <div class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.items') }}</h2>
        @if (($invoice->items ?? collect())->isEmpty())
            <p class="muted mt-3">{{ __('messages.customer.bookings.no_items') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead><tr>
                        <th>{{ __('messages.common.details') }}</th>
                        <th>{{ __('messages.common.quantity') }}</th>
                        <th>{{ __('messages.common.unit_price') }}</th>
                        <th>{{ __('messages.common.taxes') }}</th>
                        <th>{{ __('messages.common.line_total') }}</th>
                    </tr></thead>
                    <tbody>
                        @foreach ($invoice->items as $item)
                            <tr>
                                <td>{{ $item->description }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ madar_money($item->unit_price, data_get($invoice, 'currency.code')) }}</td>
                                <td>{{ madar_money($item->tax, data_get($invoice, 'currency.code')) }}</td>
                                <td class="font-semibold text-primary">{{ madar_money($item->total, data_get($invoice, 'currency.code')) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
