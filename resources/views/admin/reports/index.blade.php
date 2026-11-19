@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.reports.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.reports.title')" />

    <form method="GET" action="{{ route('admin.reports.index') }}" class="card-pad mb-6">
        <div class="grid gap-4 sm:grid-cols-3">
            <x-field name="type" type="select" :label="__('messages.admin.reports.type')" :value="data_get($filters, 'type', 'bookings')" :options="[
                'bookings' => __('messages.admin.reports.types.bookings'),
                'revenue' => __('messages.admin.reports.types.revenue'),
                'payments' => __('messages.admin.reports.types.payments'),
                'occupancy' => __('messages.admin.reports.types.occupancy'),
                'suppliers' => __('messages.admin.reports.types.suppliers'),
            ]" />
            <x-field name="from" type="date" :label="__('messages.common.from')" :value="data_get($filters, 'from')" />
            <x-field name="to" type="date" :label="__('messages.common.to')" :value="data_get($filters, 'to')" />
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.admin.reports.run') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.reports.export', request()->only(['type', 'from', 'to'])) }}">{{ __('messages.common.export') }}</a>
        </div>
    </form>

    <section class="card-pad">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.reports.rows') }}</h2>
            <span class="pill-neutral">{{ count(data_get($report, 'rows', [])) }}</span>
        </div>

        @if (empty(data_get($report, 'rows')))
            <div class="mt-4"><x-empty-state :message="__('messages.common.no_data')" /></div>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead>
                        <tr>
                            @foreach (data_get($report, 'columns', []) as $column)
                                <th>{{ $column }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach (data_get($report, 'rows', []) as $row)
                            <tr>
                                @foreach ($row as $cell)
                                    <td>{{ is_scalar($cell) ? $cell : __('messages.common.not_available') }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
