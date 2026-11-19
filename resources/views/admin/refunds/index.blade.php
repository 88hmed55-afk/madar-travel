@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.refunds.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.refunds.title')" />

    <form method="GET" action="{{ route('admin.refunds.index') }}" class="card-pad mb-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="['requested', 'approved', 'processed', 'rejected', 'failed']" />
            <div class="flex items-end gap-2">
                <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
                <a class="btn-ghost btn-sm" href="{{ route('admin.refunds.index') }}">{{ __('messages.common.clear_filters') }}</a>
            </div>
        </div>
    </form>

    @if ($refunds->isEmpty())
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
                </tr></thead>
                <tbody>
                    @foreach ($refunds as $refund)
                        <tr>
                            <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $refund->refund_no }}</td>
                            <td class="font-mono text-xs" dir="ltr">{{ data_get($refund, 'booking.booking_no', '—') }}</td>
                            <td class="font-semibold text-primary">{{ madar_money($refund->amount, data_get($refund, 'currency.code')) }}</td>
                            <td><x-status-pill :status="$refund->status" /></td>
                            <td>{{ madar_date_label($refund->created_at) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$refunds" />
    @endif
@endsection
