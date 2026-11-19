@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.customer.notifications.title'))

@section('content')
    <x-customer-shell :title="__('messages.customer.notifications.title')" :eyebrow="__('messages.nav.dashboard')">
        @if ($notifications->isEmpty())
            <x-empty-state :message="__('messages.customer.notifications.empty')" />
        @else
            <div class="card divide-y divide-sand reveal">
                @foreach ($notifications as $notification)
                    @php $unread = empty($notification->read_at); @endphp
                    <article class="flex flex-wrap items-start justify-between gap-4 p-5 {{ $unread ? 'bg-secondary/[0.03]' : '' }}">
                        <div class="min-w-0">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-sm font-bold text-primary">{{ $notification->title }}</h2>
                                @if ($unread)
                                    <span class="pill-info">{{ __('messages.customer.notifications.unread') }}</span>
                                @endif
                            </div>
                            @if ($notification->body)
                                <p class="muted mt-1.5 whitespace-pre-line text-sm">{{ $notification->body }}</p>
                            @endif
                            <p class="mt-2 text-xs text-muted">{{ madar_date_label($notification->created_at, true) }}</p>
                            @if ($notification->link)
                                <a class="link mt-2 inline-block text-xs" href="{{ $notification->link }}">{{ __('messages.common.view_details') }}</a>
                            @endif
                        </div>
                        @if ($unread)
                            <form method="POST" action="{{ route('customer.notifications.read', $notification) }}">
                                @csrf
                                @method('PATCH')
                                <button class="btn-ghost btn-sm" type="submit">{{ __('messages.customer.notifications.mark_read') }}</button>
                            </form>
                        @endif
                    </article>
                @endforeach
            </div>
            <x-pagination :paginator="$notifications" />
        @endif
    </x-customer-shell>
@endsection
