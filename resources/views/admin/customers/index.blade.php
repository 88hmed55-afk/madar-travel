@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.customers.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.customers.title')" />

    <form method="GET" action="{{ route('admin.customers.index') }}" class="card-pad mb-6">
        <x-field name="q" :label="__('messages.common.search')" :value="data_get($filters, 'q')" :placeholder="__('messages.admin.customers.search_placeholder')" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.customers.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    @if ($customers->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.reference') }}</th>
                        <th>{{ __('messages.common.name') }}</th>
                        <th>{{ __('messages.common.email') }}</th>
                        <th>{{ __('messages.common.phone') }}</th>
                        <th>{{ __('messages.common.branch') }}</th>
                        <th>{{ __('messages.admin.bookings.title') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($customers as $customer)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $customer->customer_no }}</td>
                            <td class="font-semibold text-primary">{{ $customer->name }}</td>
                            <td dir="ltr">{{ $customer->email }}</td>
                            <td dir="ltr">{{ $customer->phone ?? __('messages.common.not_available') }}</td>
                            <td>{{ data_get($customer, 'branch.name', __('messages.common.not_available')) }}</td>
                            <td>{{ $customer->bookings_count ?? $customer->bookings()->count() }}</td>
                            <td>{{ madar_date_label($customer->created_at) }}</td>
                            <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.customers.show', $customer) }}">{{ __('messages.common.view_details') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$customers" />
    @endif
@endsection
