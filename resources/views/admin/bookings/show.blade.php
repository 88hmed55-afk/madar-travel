@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.bookings.title').' '.$booking->booking_no)

@section('content')
    @php
        $history = ($booking->statusHistory ?? collect())->map(fn ($entry) => [
            'title' => str_replace('_', ' ', ucfirst($entry->to_status)),
            'time' => $entry->occurred_at,
            'description' => $entry->reason,
            'badge' => $entry->to_status,
        ])->values()->all();
    @endphp

    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.bookings.index') }}">{{ __('messages.admin.bookings.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">{{ $booking->booking_no }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-mono text-2xl font-bold text-primary" dir="ltr">{{ $booking->booking_no }}</h1>
                <p class="muted mt-1">{{ madar_date_label($booking->created_at, true) }}</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <x-status-pill :status="$booking->status" />
                <x-status-pill :status="$booking->payment_status" />
                <x-status-pill :status="$booking->supplier_status" />
            </div>
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.customer') }}</dt><dd class="font-semibold text-primary">{{ data_get($booking, 'customer.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.assigned') }}</dt><dd class="font-semibold text-primary">{{ data_get($booking, 'assignee.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.branch') }}</dt><dd class="font-semibold text-primary">{{ data_get($booking, 'branch.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.total') }}</dt><dd class="font-semibold text-primary">{{ madar_money($booking->total, data_get($booking, 'currency.code')) }}</dd></div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-2 border-t border-sand pt-5">
            <details class="w-full sm:w-auto">
                <summary class="btn-ghost btn-sm cursor-pointer list-none">{{ __('messages.admin.bookings.status_update') }}</summary>
                <form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="mt-3 grid gap-3 rounded-sm border border-sand p-4 sm:grid-cols-2">
                    @csrf
                    <x-field name="status" type="select" :label="__('messages.admin.bookings.new_status')" :options="[
                        'quote_pending', 'quote_sent', 'awaiting_payment', 'payment_review', 'confirmed', 'in_progress', 'completed', 'cancelled', 'rejected',
                    ]" required />
                    <x-field name="reason" :label="__('messages.common.reason')" />
                    <button class="btn-primary btn-sm sm:col-span-2" type="submit">{{ __('messages.common.save') }}</button>
                </form>
            </details>

            @if (\Illuminate\Support\Facades\Route::has('admin.quotes.create'))
                <a class="btn-ghost btn-sm" href="{{ route('admin.quotes.create', $booking) }}">{{ __('messages.admin.bookings.create_quote') }}</a>
            @endif
            @if (\Illuminate\Support\Facades\Route::has('admin.invoices.store'))
                <form method="POST" action="{{ route('admin.invoices.store', $booking) }}">
                    @csrf
                    <button class="btn-ghost btn-sm" type="submit">{{ __('messages.admin.bookings.issue_invoice') }}</button>
                </form>
            @endif
            <details class="w-full sm:w-auto">
                <summary class="btn-danger btn-sm cursor-pointer list-none">{{ __('messages.admin.bookings.cancel') }}</summary>
                <form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" class="mt-3 grid gap-3 rounded-sm border border-clay-deep/30 p-4">
                    @csrf
                    <x-field name="reason" type="textarea" :label="__('messages.common.reason')" required />
                    <button class="btn-danger btn-sm" type="submit">{{ __('messages.common.confirm') }}</button>
                </form>
            </details>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.items') }}</h2>
            @if (($booking->items ?? collect())->isEmpty())
                <p class="muted mt-3">{{ __('messages.customer.bookings.no_items') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand text-sm">
                    @foreach ($booking->items as $item)
                        <li class="flex justify-between gap-3 py-2.5">
                            <span>{{ $item->description_snapshot }} <span class="text-xs text-muted">×{{ $item->qty }}</span></span>
                            <span class="font-semibold text-primary">{{ madar_money($item->total, data_get($booking, 'currency.code')) }}</span>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.common.history') }}</h2>
            <div class="mt-5"><x-timeline :items="$history" /></div>
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.quotes') }}</h2>
            @if (($booking->quotes ?? collect())->isEmpty())
                <p class="muted mt-3">{{ __('messages.customer.bookings.no_quotes') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($booking->quotes as $quote)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-2.5 text-sm">
                            <a class="link font-mono text-xs" href="{{ route('admin.quotes.show', $quote) }}" dir="ltr">{{ $quote->quote_no }} · v{{ $quote->version }}</a>
                            <span>{{ madar_money($quote->total, data_get($quote, 'currency.code')) }}</span>
                            <x-status-pill :status="$quote->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.payments') }}</h2>
            @if (($booking->payments ?? collect())->isEmpty())
                <p class="muted mt-3">{{ __('messages.customer.bookings.no_payments') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($booking->payments as $payment)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-2.5 text-sm">
                            <a class="link font-mono text-xs" href="{{ route('admin.payments.show', $payment) }}" dir="ltr">{{ $payment->payment_no }}</a>
                            <span>{{ madar_money($payment->amount, data_get($payment, 'currency.code')) }}</span>
                            <x-status-pill :status="$payment->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.invoices') }}</h2>
            @if (($booking->invoices ?? collect())->isEmpty())
                <p class="muted mt-3">{{ __('messages.customer.bookings.no_documents') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($booking->invoices as $invoice)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-2.5 text-sm">
                            <a class="link font-mono text-xs" href="{{ route('admin.invoices.show', $invoice) }}" dir="ltr">{{ $invoice->invoice_no }}</a>
                            <span>{{ madar_money($invoice->total, data_get($invoice, 'currency.code')) }}</span>
                            <x-status-pill :status="$invoice->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.refunds') }}</h2>
            @if (($booking->refunds ?? collect())->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($booking->refunds as $refund)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-2.5 text-sm">
                            <span class="font-mono text-xs" dir="ltr">{{ $refund->refund_no }}</span>
                            <span>{{ madar_money($refund->amount, data_get($refund, 'currency.code')) }}</span>
                            <x-status-pill :status="$refund->status" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
