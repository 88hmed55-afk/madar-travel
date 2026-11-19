@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.notifications.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.notifications.title')"
                       actionRoute="admin.notifications.create"
                       :actionLabel="__('messages.admin.notifications.create') . ' →'" />

    <form method="GET" action="{{ route('admin.notifications.index') }}" class="card-pad mb-6">
        <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
            'unread' => 'unread', 'read' => 'read',
        ]" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.notifications.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    @if ($notifications->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.subject') }}</th>
                        <th>{{ __('messages.admin.notifications.event') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notifications as $notification)
                        <tr>
                            <td class="font-semibold text-primary">{{ $notification->title }}</td>
                            <td class="font-mono text-xs text-muted" dir="ltr">{{ $notification->event_key }}</td>
                            <td><x-status-pill :status="$notification->status" /></td>
                            <td>{{ madar_date_label($notification->created_at, true) }}</td>
                            <td class="text-end">
                                @if ($notification->status !== 'read')
                                    <form method="POST" action="{{ route('admin.notifications.read', $notification) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn-ghost btn-sm" type="submit">{{ __('messages.admin.notifications.mark_read') }}</button>
                                    </form>
                                @else
                                    {{ __('messages.common.not_available') }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$notifications" />
    @endif
@endsection
