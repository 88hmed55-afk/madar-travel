@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.customer.bookings.title'))

@section('content')
    <x-customer-shell :title="__('messages.customer.bookings.title')" :eyebrow="__('messages.nav.dashboard')">

        @if ($bookings->isEmpty() && $requests->isEmpty())
            <div class="card-pad text-center py-12">
                <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-sand/30 text-muted">
                    <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect width="18" height="18" x="3" y="4" rx="2" ry="2"/>
                        <line x1="16" x2="16" y1="2" y2="6"/>
                        <line x1="8" x2="8" y1="2" y2="6"/>
                        <line x1="3" x2="21" y1="10" y2="10"/>
                    </svg>
                </div>
                <h3 class="mt-4 font-display text-lg font-bold text-primary">{{ __('messages.customer.bookings.empty') }}</h3>
                <p class="muted mx-auto mt-2 max-w-md text-sm">
                    {{ __('hardcoded_booking.customer.bookings.empty_copy') }}
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a class="btn-primary" href="{{ route('booking.create') }}">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                        <span>{{ __('messages.common.request_booking') }}</span>
                    </a>
                    <a class="btn-ghost" href="{{ route('packages.index') }}">
                        <span>{{ __('messages.nav.packages') }}</span>
                    </a>
                </div>
            </div>
        @else

            {{-- 1. Active Booking Requests Section --}}
            @if ($requests->isNotEmpty())
                <div class="mb-10 reveal">
                    <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-sand/60 pb-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="flex size-2 rounded-full bg-amber-500 animate-pulse"></span>
                                <h2 class="font-display text-lg font-bold text-primary">{{ __('hardcoded_booking.customer.bookings.requests.title') }}</h2>
                                <span class="rounded-full bg-amber-500/10 px-2 py-0.5 text-xs font-semibold text-amber-700 dark:text-amber-300">{{ $requests->total() }}</span>
                            </div>
                            <p class="muted text-xs mt-0.5">{{ __('hardcoded_booking.customer.bookings.requests.subtitle') }}</p>
                        </div>
                        <a class="btn-primary btn-sm" href="{{ route('booking.create') }}">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
                            <span>{{ __('hardcoded_booking.customer.bookings.requests.new_request') }}</span>
                        </a>
                    </div>

                    <div class="table-wrap">
                        <table class="table-madar">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.common.reference') }}</th>
                                    <th>{{ __('messages.booking.service_type') }}</th>
                                    <th>{{ __('messages.common.date') }}</th>
                                    <th>{{ __('messages.booking.travelers_count') }}</th>
                                    <th>{{ __('messages.common.status') }}</th>
                                    <th class="text-end">{{ __('messages.common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($requests as $req)
                                    <tr>
                                        <td class="font-mono text-xs font-bold text-accent" dir="ltr">
                                            {{ $req->public_reference }}
                                        </td>
                                        <td>
                                            <span class="inline-flex items-center gap-1.5 rounded-sm bg-sand/30 px-2 py-0.5 text-xs font-semibold text-primary">
                                                @if ($req->service_type === 'package')
                                                    <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><rect width="20" height="5" x="2" y="7" rx="1"/></svg>
                                                    {{ __('messages.common.package') }}
                                                @elseif ($req->service_type === 'flight')
                                                    <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                                                    {{ __('messages.nav.flights') }}
                                                @elseif ($req->service_type === 'hotel')
                                                    <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z"/><path d="m9 16 .348-.24c1.465-1.013 3.84-1.013 5.304 0L15 16"/><path d="M8 7h.01"/><path d="M16 7h.01"/><path d="M12 7h.01"/><path d="M12 11h.01"/><path d="M16 11h.01"/><path d="M8 11h.01"/><path d="M10 22v-4h4v4"/></svg>
                                                    {{ __('messages.nav.hotels') }}
                                                @else
                                                    {{ __('messages.common.service') }}
                                                @endif
                                            </span>
                                        </td>
                                        <td class="text-xs text-muted">{{ madar_date_label($req->created_at, true) }}</td>
                                        <td class="text-xs font-semibold text-primary">{{ data_get($req->contact_snapshot, 'travelers', 1) }}</td>
                                        <td><x-status-pill :status="$req->status" /></td>
                                        <td class="text-end">
                                            @if (\Illuminate\Support\Facades\Route::has('track.create'))
                                                <a class="btn-ghost btn-sm" href="{{ route('track.create', ['reference' => $req->public_reference]) }}">
                                                    <span>{{ __('messages.nav.track') }}</span>
                                                    <span aria-hidden="true">&rarr;</span>
                                                </a>
                                            @elseif ($req->booking)
                                                <a class="btn-ghost btn-sm" href="{{ route('customer.bookings.show', $req->booking) }}">
                                                    <span>{{ __('messages.common.view_details') }}</span>
                                                </a>
                                            @else
                                                <a class="btn-ghost btn-sm" href="{{ route('booking.confirmation', ['reference' => $req->public_reference]) }}">
                                                    <span>{{ __('hardcoded_booking.customer.bookings.requests.view_voucher') }}</span>
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <x-pagination :paginator="$requests" />
                    </div>
                </div>
            @endif

            {{-- 2. Confirmed Bookings Section --}}
            <div class="reveal">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3 border-b border-sand/60 pb-3">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="flex size-2 rounded-full bg-forest"></span>
                            <h2 class="font-display text-lg font-bold text-primary">{{ __('hardcoded_booking.customer.bookings.confirmed.title') }}</h2>
                            <span class="rounded-full bg-forest/10 px-2 py-0.5 text-xs font-semibold text-forest-deep dark:text-forest-light">{{ $bookings->total() }}</span>
                        </div>
                        <p class="muted text-xs mt-0.5">{{ __('hardcoded_booking.customer.bookings.confirmed.subtitle') }}</p>
                    </div>
                </div>

                @if ($bookings->isEmpty())
                    <div class="rounded-sm border border-sand/70 bg-sand/15 p-6 text-center">
                        <p class="text-sm font-semibold text-primary">{{ __('hardcoded_booking.customer.bookings.confirmed.none') }}</p>
                        <p class="muted mt-1 text-xs">{{ __('hardcoded_booking.customer.bookings.confirmed.none_copy') }}</p>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="table-madar">
                            <thead>
                                <tr>
                                    <th>{{ __('messages.common.reference') }}</th>
                                    <th>{{ __('messages.common.date') }}</th>
                                    <th>{{ __('messages.common.status') }}</th>
                                    <th>{{ __('messages.common.payment_status') }}</th>
                                    <th>{{ __('messages.common.total') }}</th>
                                    <th class="text-end">{{ __('messages.common.actions') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($bookings as $booking)
                                    <tr>
                                        <td class="font-mono text-xs font-semibold text-primary" dir="ltr">{{ $booking->booking_no }}</td>
                                        <td>{{ madar_date_label($booking->created_at) }}</td>
                                        <td><x-status-pill :status="$booking->status" /></td>
                                        <td><x-status-pill :status="$booking->payment_status" /></td>
                                        <td class="font-semibold text-primary">{{ madar_money($booking->total, data_get($booking, 'currency.code')) }}</td>
                                        <td class="text-end">
                                            <a class="btn-ghost btn-sm" href="{{ route('customer.bookings.show', $booking) }}">{{ __('messages.common.view_details') }}</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-3">
                        <x-pagination :paginator="$bookings" />
                    </div>
                @endif
            </div>

        @endif

    </x-customer-shell>
@endsection
