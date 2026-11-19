@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.quotes.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.quotes.title')" />

    <form method="GET" action="{{ route('admin.quotes.index') }}" class="card-pad mb-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="['draft', 'sent', 'accepted', 'expired', 'rejected']" />
            <div class="flex items-end gap-2">
                <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
                <a class="btn-ghost btn-sm" href="{{ route('admin.quotes.index') }}">{{ __('messages.common.clear_filters') }}</a>
            </div>
        </div>
    </form>

    @if ($quotes->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead><tr>
                    <th>{{ __('messages.common.reference') }}</th>
                    <th>{{ __('messages.admin.bookings.title') }}</th>
                    <th>{{ __('messages.admin.quotes.version') }}</th>
                    <th>{{ __('messages.common.total') }}</th>
                    <th>{{ __('messages.common.status') }}</th>
                    <th>{{ __('messages.common.date') }}</th>
                    <th class="text-end">{{ __('messages.common.actions') }}</th>
                </tr></thead>
                <tbody>
                    @foreach ($quotes as $quote)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $quote->quote_no }}</td>
                            <td class="font-mono text-xs" dir="ltr">{{ data_get($quote, 'booking.booking_no', '—') }}</td>
                            <td>v{{ $quote->version }}</td>
                            <td class="font-semibold text-primary">{{ madar_money($quote->total, data_get($quote, 'currency.code')) }}</td>
                            <td><x-status-pill :status="$quote->status" /></td>
                            <td>{{ madar_date_label($quote->created_at) }}</td>
                            <td class="text-end">
                                <a class="btn-ghost btn-sm" href="{{ route('admin.quotes.show', $quote) }}">{{ __('messages.common.view_details') }}</a>
                                @if ($quote->status === 'draft')
                                    <form method="POST" action="{{ route('admin.quotes.send', $quote) }}" class="mt-1">
                                        @csrf
                                        <button class="btn-primary btn-sm" type="submit">{{ __('messages.admin.quotes.send') }}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$quotes" />
    @endif
@endsection
