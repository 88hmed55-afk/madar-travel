@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.invoices.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.invoices.title')" />

    @if ($invoices->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead><tr>
                    <th>{{ __('messages.common.reference') }}</th>
                    <th>{{ __('messages.admin.bookings.title') }}</th>
                    <th>{{ __('messages.common.amount') }}</th>
                    <th>{{ __('messages.common.status') }}</th>
                    <th>{{ __('messages.common.date') }}</th>
                    <th class="text-end">{{ __('messages.common.actions') }}</th>
                </tr></thead>
                <tbody>
                    @foreach ($invoices as $invoice)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $invoice->invoice_no }}</td>
                            <td class="font-mono text-xs" dir="ltr">{{ data_get($invoice, 'booking.booking_no', '—') }}</td>
                            <td class="font-semibold text-primary">{{ madar_money($invoice->total, data_get($invoice, 'currency.code')) }}</td>
                            <td><x-status-pill :status="$invoice->status" /></td>
                            <td>{{ madar_date_label($invoice->issued_at ?? $invoice->created_at) }}</td>
                            <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.invoices.show', $invoice) }}">{{ __('messages.common.view_details') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$invoices" />
    @endif
@endsection
