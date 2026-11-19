@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.services.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.services.title')" />

    <form method="GET" action="{{ route('admin.services.index') }}" class="card-pad mb-6">
        <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
            'requested' => 'requested', 'in_progress' => 'in_progress', 'awaiting_documents' => 'awaiting_documents',
            'submitted' => 'submitted', 'confirmed' => 'confirmed', 'rejected' => 'rejected', 'cancelled' => 'cancelled',
        ]" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.services.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    @if ($orders->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.reference') }}</th>
                        <th>{{ __('messages.admin.bookings.title') }}</th>
                        <th>{{ __('messages.services.title') }}</th>
                        <th>{{ __('messages.admin.suppliers.title') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($orders as $order)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">#{{ $order->id }}</td>
                            <td>
                                @if ($order->booking)
                                    <a class="link font-mono text-xs" href="{{ route('admin.bookings.show', $order->booking) }}" dir="ltr">{{ $order->booking->booking_no }}</a>
                                    <span class="block text-xs text-muted">{{ data_get($order, 'booking.customer.name', __('messages.common.not_available')) }}</span>
                                @else
                                    {{ __('messages.common.not_available') }}
                                @endif
                            </td>
                            <td>{{ madar_field($order->product ?? null, 'name', app()->getLocale(), __('messages.common.not_available')) }}</td>
                            <td>{{ data_get($order, 'supplier.name', __('messages.common.not_available')) }}</td>
                            <td><x-status-pill :status="$order->status" /></td>
                            <td>{{ madar_date_label($order->created_at) }}</td>
                            <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.services.show', $order) }}">{{ __('messages.common.view_details') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$orders" />
    @endif
@endsection
