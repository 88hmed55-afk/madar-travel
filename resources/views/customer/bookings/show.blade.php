@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.customer.bookings.show.title').' '.$booking->booking_no)

@section('content')
    @php
        $tabs = [
            'items' => __('messages.customer.bookings.items'),
            'quotes' => __('messages.customer.bookings.quotes'),
            'payments' => __('messages.customer.bookings.payments'),
            'documents' => __('messages.customer.bookings.invoices'),
            'history' => __('messages.common.history'),
        ];

        $historyItems = ($booking->statusHistory ?? collect())->map(fn ($entry) => [
            'title' => str_replace('_', ' ', ucfirst($entry->to_status)),
            'time' => $entry->occurred_at,
            'description' => $entry->reason,
            'badge' => $entry->to_status,
        ])->values()->all();

        $payableQuotes = ($booking->quotes ?? collect())->whereIn('status', ['sent', 'accepted']);
        $acceptedQuote = ($booking->quotes ?? collect())->firstWhere('status', 'accepted');
    @endphp

    <x-customer-shell :title="__('messages.customer.bookings.show.title').' '.$booking->booking_no"
                      :eyebrow="__('messages.customer.bookings.title')">
        <div x-data="{ tab: 'items' }">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted" aria-label="{{ __('messages.common.back') }}">
            <a class="link" href="{{ route('customer.bookings.index') }}">{{ __('messages.customer.bookings.title') }}</a>
            <span aria-hidden="true">/</span>
            <span dir="ltr">{{ $booking->booking_no }}</span>
        </nav>

        <div class="surface-card">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div>
                    <p class="eyebrow">{{ __('messages.customer.bookings.show.title') }}</p>
                    <p class="mt-1 font-mono text-2xl font-bold text-primary" dir="ltr">{{ $booking->booking_no }}</p>
                    <p class="muted mt-1">{{ madar_date_label($booking->created_at, true) }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <x-status-pill :status="$booking->status" />
                    <x-status-pill :status="$booking->payment_status" />
                </div>
            </div>

            <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-3">
                <div><dt class="text-xs text-muted">{{ __('messages.common.subtotal') }}</dt><dd class="font-semibold text-primary">{{ madar_money($booking->subtotal, data_get($booking, 'currency.code')) }}</dd></div>
                <div><dt class="text-xs text-muted">{{ __('messages.common.total') }}</dt><dd class="text-lg font-bold text-primary">{{ madar_money($booking->total, data_get($booking, 'currency.code')) }}</dd></div>
                <div><dt class="text-xs text-muted">{{ __('messages.common.supplier_status') }}</dt><dd><x-status-pill :status="$booking->supplier_status" /></dd></div>
            </dl>

            @if ($acceptedQuote || $payableQuotes->isNotEmpty())
                <div class="mt-6 flex flex-wrap gap-2 border-t border-sand pt-5">
                    @if ($payableQuotes->isNotEmpty() && ! $acceptedQuote)
                        @foreach ($payableQuotes as $quote)
                            <form method="POST" action="{{ route('customer.quotes.accept', $quote) }}">
                                @csrf
                                <button class="btn-primary btn-sm" type="submit">{{ __('messages.customer.bookings.accept_quote') }} · {{ $quote->quote_no }}</button>
                            </form>
                        @endforeach
                        <p class="help-text w-full">{{ __('messages.customer.bookings.accept_help') }}</p>
                    @endif
                    @if ($acceptedQuote && \Illuminate\Support\Facades\Route::has('customer.payments.create'))
                        <a class="btn-primary btn-sm" href="{{ route('customer.payments.create', $booking) }}">{{ __('messages.customer.bookings.pay_now') }}</a>
                    @endif
                </div>
            @endif
        </div>

        <div class="mt-6">
            <div class="flex flex-wrap gap-2 border-b border-sand" role="tablist">
                @foreach ($tabs as $key => $label)
                    <button type="button" role="tab"
                            class="rounded-t-xl px-4 py-2.5 text-sm font-semibold transition"
                            :class="tab === '{{ $key }}' ? 'border-b-2 border-secondary text-secondary' : 'text-muted hover:text-primary'"
                            x-on:click="tab = '{{ $key }}'">
                        {{ $label }}
                    </button>
                @endforeach
            </div>

            <div class="surface-card mt-4" role="tabpanel" x-show="tab === 'items'">
                <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.items') }}</h2>
                @if (($booking->items ?? collect())->isEmpty())
                    <p class="muted mt-3">{{ __('messages.customer.bookings.no_items') }}</p>
                @else
                    <div class="table-wrap mt-4">
                        <table class="table-madar">
                            <thead><tr>
                                <th>{{ __('messages.common.details') }}</th>
                                <th>{{ __('messages.common.quantity') }}</th>
                                <th>{{ __('messages.common.unit_price') }}</th>
                                <th>{{ __('messages.common.line_total') }}</th>
                            </tr></thead>
                            <tbody>
                                @foreach ($booking->items as $item)
                                    <tr>
                                        <td>{{ $item->description_snapshot }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>{{ madar_money($item->unit_price, data_get($booking, 'currency.code')) }}</td>
                                        <td class="font-semibold text-primary">{{ madar_money($item->total, data_get($booking, 'currency.code')) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            <div class="surface-card mt-4" role="tabpanel" x-show="tab === 'quotes'">
                <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.quotes') }}</h2>
                @if (($booking->quotes ?? collect())->isEmpty())
                    <p class="muted mt-3">{{ __('messages.customer.bookings.no_quotes') }}</p>
                @else
                    <div class="mt-4 space-y-4">
                        @foreach ($booking->quotes as $quote)
                            <div class="rounded-sm border border-sand p-4">
                                <div class="flex flex-wrap items-center justify-between gap-2">
                                    <p class="font-semibold text-primary" dir="ltr">{{ $quote->quote_no }} <span class="text-xs font-normal text-muted">v{{ $quote->version }}</span></p>
                                    <x-status-pill :status="$quote->status" />
                                </div>
                                <dl class="mt-3 grid gap-3 text-xs sm:grid-cols-3">
                                    <div><dt class="text-muted">{{ __('messages.common.total') }}</dt><dd class="font-semibold text-primary">{{ madar_money($quote->total, data_get($quote, 'currency.code')) }}</dd></div>
                                    <div><dt class="text-muted">{{ __('messages.common.deposit') }}</dt><dd class="font-semibold text-primary">{{ $quote->deposit !== null ? madar_money($quote->deposit, data_get($quote, 'currency.code')) : __('messages.common.not_available') }}</dd></div>
                                    <div><dt class="text-muted">{{ __('messages.common.expires_at') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($quote->expires_at) }}</dd></div>
                                </dl>
                                @if (($quote->items ?? collect())->isNotEmpty())
                                    <ul class="mt-3 divide-y divide-sand border-t border-sand text-sm">
                                        @foreach ($quote->items as $item)
                                            <li class="flex justify-between gap-3 py-2"><span>{{ $item->description }}</span><span class="font-semibold text-primary">{{ madar_money($item->total, data_get($quote, 'currency.code')) }}</span></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="surface-card mt-4" role="tabpanel" x-show="tab === 'payments'">
                <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.payments') }}</h2>
                @if (($booking->payments ?? collect())->isEmpty())
                    <p class="muted mt-3">{{ __('messages.customer.bookings.no_payments') }}</p>
                @else
                    <ul class="mt-4 divide-y divide-sand">
                        @foreach ($booking->payments as $payment)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3">
                                <span class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $payment->payment_no }}</span>
                                <span class="text-sm">{{ madar_money($payment->amount, data_get($payment, 'currency.code')) }}</span>
                                <x-status-pill :status="$payment->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="surface-card mt-4" role="tabpanel" x-show="tab === 'documents'">
                <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.invoices') }}</h2>
                @if (($booking->invoices ?? collect())->isEmpty())
                    <p class="muted mt-3">{{ __('messages.customer.bookings.no_documents') }}</p>
                @else
                    <ul class="mt-4 divide-y divide-sand">
                        @foreach ($booking->invoices as $invoice)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 text-sm">
                                <span class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $invoice->invoice_no }}</span>
                                <span>{{ madar_money($invoice->total, data_get($invoice, 'currency.code')) }}</span>
                                <x-status-pill :status="$invoice->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
                @if (($booking->seatAllocations ?? collect())->isNotEmpty())
                    <h3 class="mt-6 text-sm font-bold text-primary">{{ __('messages.customer.bookings.seats') }}</h3>
                    <p class="muted mt-1">{{ ($booking->seatAllocations ?? collect())->pluck('seat_label')->filter()->implode(', ') }}</p>
                @endif
                @if (($booking->policyAcceptances ?? collect())->isNotEmpty())
                    <h3 class="mt-6 text-sm font-bold text-primary">{{ __('messages.customer.bookings.acceptances') }}</h3>
                    <p class="muted mt-1">{{ madar_date_label(($booking->policyAcceptances ?? collect())->first()?->accepted_at, true) }}</p>
                @endif
            </div>

            <div class="surface-card mt-4" role="tabpanel" x-show="tab === 'history'">
                <h2 class="text-base font-bold text-primary">{{ __('messages.common.history') }}</h2>
                <div class="mt-5"><x-timeline :items="$historyItems" /></div>
            </div>
        </div>

        <details class="surface-card mt-6">
            <summary class="cursor-pointer text-sm font-semibold text-clay-deep">{{ __('messages.customer.bookings.cancel') }}</summary>
            <p class="muted mt-3">{{ __('messages.customer.bookings.cancel_help') }}</p>
            <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" class="mt-4 space-y-4">
                @csrf
                <x-field name="reason" type="textarea" :label="__('messages.common.reason')" :value="old('reason')" required />
                <button class="btn-danger btn-sm" type="submit">{{ __('messages.customer.bookings.cancel') }}</button>
            </form>
        </details>
        </div>
    </x-customer-shell>
@endsection
