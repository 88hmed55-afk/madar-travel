@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.customer.bookings.title'))

@section('content')
    <x-customer-shell :title="__('messages.customer.bookings.title')" :eyebrow="__('messages.nav.dashboard')">
        @if ($bookings->isEmpty())
            <x-empty-state :message="__('messages.customer.bookings.empty')" />
        @else
            <div class="table-wrap reveal">
                <table class="table-madar">
                    <thead>
                        <tr>
                            <th>{{ __('messages.common.reference') }}</th>
                            <th>{{ __('messages.common.date') }}</th>
                            <th>{{ __('messages.common.status') }}</th>
                            <th>{{ __('messages.common.payment_status') }}</th>
                            <th>{{ __('messages.common.total') }}</th>
                            <th class="text-end">{{ __('messages.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $booking)
                            <tr>
                                <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $booking->booking_no }}</td>
                                <td>{{ madar_date_label($booking->created_at) }}</td>
                                <td><x-status-pill :status="$booking->status" /></td>
                                <td><x-status-pill :status="$booking->payment_status" /></td>
                                <td class="font-semibold text-primary">{{ madar_money($booking->total, data_get($booking, 'currency.code')) }}</td>
                                <td class="text-end">
                                    <a class="btn-ghost btn-sm" href="{{ route('customer.bookings.show', $booking) }}">{{ __('messages.common.view_details') }}</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$bookings" />
        @endif
    </x-customer-shell>
@endsection
