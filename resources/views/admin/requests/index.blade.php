@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.requests.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.requests.title')" />

    <form method="GET" action="{{ route('admin.requests.index') }}" class="card-pad mb-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-field name="q" :label="__('messages.common.search')" :value="data_get($filters, 'q')" :placeholder="__('messages.common.reference')" />
            <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
                'new_request', 'under_review', 'quoted', 'converted', 'rejected',
            ]" />
            <div class="flex items-end gap-2">
                <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
                <a class="btn-ghost btn-sm" href="{{ route('admin.requests.index') }}">{{ __('messages.common.clear_filters') }}</a>
            </div>
        </div>
    </form>

    @if ($requests->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead><tr>
                    <th>{{ __('messages.common.reference') }}</th>
                    <th>{{ __('messages.admin.bookings.customer') }}</th>
                    <th>{{ __('messages.booking.service_type') }}</th>
                    <th>{{ __('messages.common.status') }}</th>
                    <th>{{ __('messages.common.date') }}</th>
                    <th class="text-end">{{ __('messages.common.actions') }}</th>
                </tr></thead>
                <tbody>
                    @foreach ($requests as $requestItem)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $requestItem->public_reference }}</td>
                            <td>{{ data_get($requestItem, 'customer.name', __('messages.common.not_available')) }}</td>
                            <td>{{ $requestItem->service_type }}</td>
                            <td><x-status-pill :status="$requestItem->status" /></td>
                            <td>{{ madar_date_label($requestItem->created_at) }}</td>
                            <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.requests.show', $requestItem) }}">{{ __('messages.common.view_details') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$requests" />
    @endif
@endsection
