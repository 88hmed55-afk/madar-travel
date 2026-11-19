@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.payments.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.payments.title')" />

    <form method="GET" action="{{ route('admin.payments.index') }}" class="card-pad mb-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
                'initiated', 'submitted', 'under_review', 'verified', 'partially_paid', 'failed', 'rejected', 'cancelled',
            ]" />
            <div class="flex items-end gap-2">
                <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
                <a class="btn-ghost btn-sm" href="{{ route('admin.payments.index') }}">{{ __('messages.common.clear_filters') }}</a>
            </div>
        </div>
    </form>

    @if ($payments->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead><tr>
                    <th>{{ __('messages.common.reference') }}</th>
                    <th>{{ __('messages.admin.bookings.title') }}</th>
                    <th>{{ __('messages.common.amount') }}</th>
                    <th>{{ __('messages.customer.payments.method') }}</th>
                    <th>{{ __('messages.common.status') }}</th>
                    <th>{{ __('messages.common.date') }}</th>
                    <th class="text-end">{{ __('messages.common.actions') }}</th>
                </tr></thead>
                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $payment->payment_no }}</td>
                            <td class="font-mono text-xs" dir="ltr">{{ data_get($payment, 'booking.booking_no', '—') }}</td>
                            <td class="font-semibold text-primary">{{ madar_money($payment->amount, data_get($payment, 'currency.code')) }}</td>
                            <td>{{ madar_field($payment->method ?? null, 'name', app()->getLocale(), __('messages.common.not_available')) }}</td>
                            <td><x-status-pill :status="$payment->status" /></td>
                            <td>{{ madar_date_label($payment->created_at) }}</td>
                            <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.payments.show', $payment) }}">{{ __('messages.admin.payments.review') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$payments" />
    @endif
@endsection
