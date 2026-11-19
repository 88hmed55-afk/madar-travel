@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.customer.dashboard.title'))

@section('content')
    @php
        $profileScore = 0;
        $profileFields = [$customer?->name, $customer?->email, $customer?->phone, $customer?->preferred_locale];
        foreach ($profileFields as $field) { if (! empty($field)) { $profileScore += 25; } }
    @endphp

    <x-customer-shell :title="__('messages.customer.dashboard.welcome').', '.($customer?->name ?? auth()->user()?->name)"
                      :subtitle="__('messages.customer.dashboard.title')"
                      :eyebrow="__('messages.nav.dashboard')">
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <x-stat-card :label="__('messages.customer.dashboard.bookings')" :value="(string) ($bookings->count())" icon="booking" :stagger="0" />
            <x-stat-card :label="__('messages.customer.dashboard.requests')" :value="(string) ($requests->count())" icon="request" :stagger="1" />
            <x-stat-card :label="__('messages.customer.dashboard.notifications')" :value="(string) ($notifications->count())" icon="alert" :stagger="2" />
            <x-stat-card :label="__('messages.customer.dashboard.profile')" :value="$profileScore.'%'" icon="users" :stagger="3" />
        </div>

        @if ($bookings->isEmpty() && $requests->isEmpty())
            <div class="mt-8">
                <x-empty-state :message="__('messages.customer.dashboard.empty')" />
                <div class="mt-4 text-center">
                    <a class="btn-primary" href="{{ route('home') }}">{{ __('messages.home.hero.cta') }}</a>
                </div>
            </div>
        @else
            <div class="mt-8 grid gap-6 lg:grid-cols-2">
                <section class="surface-card reveal" style="--stagger-index: 1">
                    <div class="flex items-center justify-between gap-3 border-b border-sand px-5 py-4">
                        <h2 class="font-display text-base font-bold text-primary">{{ __('messages.customer.dashboard.bookings') }}</h2>
                        @if (\Illuminate\Support\Facades\Route::has('customer.bookings.index'))
                            <a class="link text-xs" href="{{ route('customer.bookings.index') }}">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                        @endif
                    </div>
                    <div class="p-5">
                        @if ($bookings->isEmpty())
                            <p class="muted">{{ __('messages.customer.bookings.empty') }}</p>
                        @else
                            <ul class="divide-y divide-sand">
                                @foreach ($bookings as $booking)
                                    <li class="py-3 first:pt-0">
                                        <a class="flex items-center justify-between gap-3 text-sm hover:text-secondary" href="{{ route('customer.bookings.show', $booking) }}">
                                            <span class="min-w-0">
                                                <span class="block font-semibold text-primary" dir="ltr">{{ $booking->booking_no }}</span>
                                                <span class="text-xs text-muted">{{ madar_date_label($booking->created_at) }}</span>
                                            </span>
                                            <x-status-pill :status="$booking->status" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>

                <section class="surface-card reveal" style="--stagger-index: 2">
                    <div class="border-b border-sand px-5 py-4">
                        <h2 class="font-display text-base font-bold text-primary">{{ __('messages.customer.dashboard.requests') }}</h2>
                    </div>
                    <div class="p-5">
                        @if ($requests->isEmpty())
                            <p class="muted">{{ __('messages.common.no_data') }}</p>
                        @else
                            <ul class="divide-y divide-sand">
                                @foreach ($requests as $requestItem)
                                    <li class="flex items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                                        <span class="min-w-0">
                                            <span class="block font-semibold text-primary" dir="ltr">{{ $requestItem->public_reference }}</span>
                                            <span class="text-xs text-muted">{{ madar_date_label($requestItem->created_at) }}</span>
                                        </span>
                                        <x-status-pill :status="$requestItem->status" />
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>

                <section class="surface-card reveal lg:col-span-2" style="--stagger-index: 3">
                    <div class="flex items-center justify-between gap-3 border-b border-sand px-5 py-4">
                        <h2 class="font-display text-base font-bold text-primary">{{ __('messages.customer.dashboard.notifications') }}</h2>
                        @if (\Illuminate\Support\Facades\Route::has('customer.notifications.index'))
                            <a class="link text-xs" href="{{ route('customer.notifications.index') }}">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                        @endif
                    </div>
                    <div class="p-5">
                        @if ($notifications->isEmpty())
                            <p class="muted">{{ __('messages.customer.notifications.empty') }}</p>
                        @else
                            <ul class="divide-y divide-sand">
                                @foreach ($notifications as $notification)
                                    <li class="py-3 first:pt-0">
                                        <p class="text-sm font-semibold text-primary">{{ $notification->title }}</p>
                                        <p class="text-xs text-muted">{{ madar_date_label($notification->created_at, true) }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </section>
            </div>
        @endif
    </x-customer-shell>
@endsection
