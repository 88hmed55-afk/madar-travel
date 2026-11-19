@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.dashboard.title'))

@section('content')
    <div class="mb-6">
        <p class="eyebrow">{{ __('messages.admin.dashboard.eyebrow') }}</p>
        <h1 class="mt-2 text-2xl font-bold text-primary sm:text-3xl">{{ __('messages.admin.dashboard.title') }}</h1>
        <p class="section-lede">{{ __('messages.admin.dashboard.snapshot_note') }}</p>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card :label="__('messages.admin.dashboard.new_requests')" :value="(string) data_get($stats, 'new_requests', 0)" icon="request" :stagger="0" />
        <x-stat-card :label="__('messages.admin.dashboard.open_bookings')" :value="(string) data_get($stats, 'open_bookings', 0)" icon="booking" :stagger="1" />
        <x-stat-card :label="__('messages.admin.dashboard.payments_to_review')" :value="(string) data_get($stats, 'payments_to_review', 0)" icon="payment" :stagger="2" />
        <x-stat-card :label="__('messages.admin.dashboard.low_inventory')" :value="(string) data_get($stats, 'low_inventory', 0)" icon="alert" :stagger="3" />
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <section class="surface-card reveal" style="--stagger-index: 1">
            <div class="flex items-center justify-between gap-3 border-b border-sand px-5 py-4">
                <h2 class="font-display text-base font-bold text-primary">{{ __('messages.admin.dashboard.recent_requests') }}</h2>
                @if (\Illuminate\Support\Facades\Route::has('admin.requests.index'))
                    <a class="link text-xs" href="{{ route('admin.requests.index') }}">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                @endif
            </div>
            <div class="p-5">
                @if (($recentRequests ?? collect())->isEmpty())
                    <p class="muted">{{ __('messages.admin.dashboard.empty') }}</p>
                @else
                    <ul class="divide-y divide-sand">
                        @foreach ($recentRequests as $requestItem)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                                <span class="min-w-0">
                                    <a class="link font-mono text-xs" href="{{ route('admin.requests.show', $requestItem) }}" dir="ltr">{{ $requestItem->public_reference }}</a>
                                    <span class="block text-xs text-muted">{{ data_get($requestItem, 'customer.name', __('messages.common.not_available')) }} · {{ madar_date_label($requestItem->created_at) }}</span>
                                </span>
                                <x-status-pill :status="$requestItem->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <section class="surface-card reveal" style="--stagger-index: 2">
            <div class="flex items-center justify-between gap-3 border-b border-sand px-5 py-4">
                <h2 class="font-display text-base font-bold text-primary">{{ __('messages.admin.dashboard.recent_bookings') }}</h2>
                @if (\Illuminate\Support\Facades\Route::has('admin.bookings.index'))
                    <a class="link text-xs" href="{{ route('admin.bookings.index') }}">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                @endif
            </div>
            <div class="p-5">
                @if (($recentBookings ?? collect())->isEmpty())
                    <p class="muted">{{ __('messages.admin.dashboard.empty') }}</p>
                @else
                    <ul class="divide-y divide-sand">
                        @foreach ($recentBookings as $booking)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                                <span class="min-w-0">
                                    <a class="link font-mono text-xs" href="{{ route('admin.bookings.show', $booking) }}" dir="ltr">{{ $booking->booking_no }}</a>
                                    <span class="block text-xs text-muted">{{ madar_money($booking->total, data_get($booking, 'currency.code')) }}</span>
                                </span>
                                <x-status-pill :status="$booking->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <section class="surface-card reveal" style="--stagger-index: 3">
            <div class="flex items-center justify-between gap-3 border-b border-sand px-5 py-4">
                <h2 class="font-display text-base font-bold text-primary">{{ __('messages.admin.dashboard.recent_payments') }}</h2>
                @if (\Illuminate\Support\Facades\Route::has('admin.payments.index'))
                    <a class="link text-xs" href="{{ route('admin.payments.index') }}">{{ __('messages.common.view_all') }} <span aria-hidden="true">&rarr;</span></a>
                @endif
            </div>
            <div class="p-5">
                @if (($recentPayments ?? collect())->isEmpty())
                    <p class="muted">{{ __('messages.admin.dashboard.empty') }}</p>
                @else
                    <ul class="divide-y divide-sand">
                        @foreach ($recentPayments as $payment)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                                <a class="link font-mono text-xs" href="{{ route('admin.payments.show', $payment) }}" dir="ltr">{{ $payment->payment_no }}</a>
                                <span>{{ madar_money($payment->amount, data_get($payment, 'currency.code')) }}</span>
                                <x-status-pill :status="$payment->status" />
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>

        <section class="surface-card reveal" style="--stagger-index: 4">
            <div class="flex items-center justify-between gap-3 border-b border-sand px-5 py-4">
                <h2 class="font-display text-base font-bold text-primary">{{ __('messages.admin.dashboard.low_inventory') }}</h2>
            </div>
            <div class="p-5">
                @if (($lowInventory ?? collect())->isEmpty())
                    <p class="muted">{{ __('messages.admin.dashboard.empty') }}</p>
                @else
                    <ul class="divide-y divide-sand">
                        @foreach ($lowInventory as $inventory)
                            <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                                <span class="min-w-0">
                                    <span class="block font-semibold text-primary">{{ data_get($inventory, 'departure.package.title', __('messages.common.not_available')) }}</span>
                                    <span class="text-xs text-muted">{{ madar_date_label(data_get($inventory, 'departure.starts_at')) }}</span>
                                </span>
                                <span class="pill-warning">{{ max(0, (int) $inventory->total_capacity - (int) $inventory->held_count - (int) $inventory->confirmed_count) }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>

    @if (($notifications ?? collect())->isNotEmpty())
        <section class="surface-card reveal mt-6" style="--stagger-index: 5">
            <div class="border-b border-sand px-5 py-4">
                <h2 class="font-display text-base font-bold text-primary">{{ __('messages.common.notifications') }}</h2>
            </div>
            <ul class="divide-y divide-sand px-5 py-2">
                @foreach ($notifications as $notification)
                    <li class="py-3 first:pt-0">
                        <p class="text-sm font-semibold text-primary">{{ $notification->title }}</p>
                        <p class="text-xs text-muted">{{ madar_date_label($notification->created_at, true) }}</p>
                    </li>
                @endforeach
            </ul>
        </section>
    @endif
@endsection
