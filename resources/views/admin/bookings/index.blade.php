@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.bookings.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.bookings.title')" />

    <form method="GET" action="{{ route('admin.bookings.index') }}" class="card-pad mb-6">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-field name="q" :label="__('messages.common.search')" :value="data_get($filters, 'q')" :placeholder="__('messages.common.reference')" />
            <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
                'quote_pending' => 'quote_pending', 'quote_sent' => 'quote_sent', 'awaiting_payment' => 'awaiting_payment',
                'payment_review' => 'payment_review', 'confirmed' => 'confirmed', 'in_progress' => 'in_progress',
                'completed' => 'completed', 'cancelled' => 'cancelled', 'rejected' => 'rejected',
            ]" />
            <x-field name="payment_status" type="select" :label="__('messages.common.payment_status')" :value="data_get($filters, 'payment_status')" :options="[
                'initiated' => 'initiated', 'submitted' => 'submitted', 'under_review' => 'under_review',
                'verified' => 'verified', 'partially_paid' => 'partially_paid', 'failed' => 'failed',
            ]" />
            <x-field name="supplier_status" type="select" :label="__('messages.common.supplier_status')" :value="data_get($filters, 'supplier_status')" :options="[
                'not_required' => 'not_required', 'pending' => 'pending', 'confirmed' => 'confirmed', 'rejected' => 'rejected',
            ]" />
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.bookings.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    @if ($bookings->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.reference') }}</th>
                        <th>{{ __('messages.admin.bookings.customer') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th>{{ __('messages.common.payment_status') }}</th>
                        <th>{{ __('messages.common.total') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $booking)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $booking->booking_no }}</td>
                            <td>{{ data_get($booking, 'customer.name', __('messages.common.not_available')) }}</td>
                            <td><x-status-pill :status="$booking->status" /></td>
                            <td><x-status-pill :status="$booking->payment_status" /></td>
                            <td class="font-semibold text-primary">{{ madar_money($booking->total, data_get($booking, 'currency.code')) }}</td>
                            <td>{{ madar_date_label($booking->created_at) }}</td>
                            <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.bookings.show', $booking) }}">{{ __('messages.common.view_details') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$bookings" />
    @endif
@endsection
