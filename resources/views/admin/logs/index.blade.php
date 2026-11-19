@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.logs.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.logs.title')" />

    <form method="GET" action="{{ route('admin.logs.index') }}" class="card-pad mb-6">
        <div class="grid gap-4 sm:grid-cols-2">
            <x-field name="action" :label="__('messages.admin.logs.action')" :value="data_get($filters, 'action')" />
            <x-field name="correlation" :label="__('messages.common.correlation')" :value="data_get($filters, 'correlation')" />
        </div>
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.logs.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    <section class="card-pad">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.logs.activity') }}</h2>
        @if ($logs->isEmpty())
            <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead>
                        <tr>
                            <th>{{ __('messages.common.date') }}</th>
                            <th>{{ __('messages.admin.logs.action') }}</th>
                            <th>{{ __('messages.admin.logs.actor') }}</th>
                            <th>{{ __('messages.common.correlation') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($logs as $log)
                            <tr>
                                <td>{{ madar_date_label($log->occurred_at, true) }}</td>
                                <td class="font-mono text-xs text-primary" dir="ltr">{{ $log->action }}</td>
                                <td>{{ data_get($log, 'actor.name', __('messages.common.not_available')) }}</td>
                                <td class="font-mono text-xs text-muted" dir="ltr">{{ $log->correlation_id ?? __('messages.common.not_available') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <x-pagination :paginator="$logs" />
        @endif
    </section>

    <section class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.logs.integrations') }}</h2>
        @if ($integrations->isEmpty())
            <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead>
                        <tr>
                            <th>{{ __('messages.admin.logs.operation') }}</th>
                            <th>{{ __('messages.common.status') }}</th>
                            <th>{{ __('messages.common.correlation') }}</th>
                            <th>{{ __('messages.admin.logs.duration') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($integrations as $integration)
                            <tr>
                                <td class="font-mono text-xs text-primary" dir="ltr">{{ $integration->operation }}</td>
                                <td><x-status-pill :status="$integration->status" /></td>
                                <td class="font-mono text-xs text-muted" dir="ltr">{{ $integration->correlation_id ?? __('messages.common.not_available') }}</td>
                                <td>{{ $integration->duration_ms ?? __('messages.common.not_available') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
