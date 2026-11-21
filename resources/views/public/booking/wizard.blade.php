@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.booking.title'))

@section('content')
    @php
        $step = max(1, min(4, (int) ($step ?? 1)));
        $serviceType = $serviceType ?? 'package';
        $serviceRefId = old('service_ref_id', request('service_ref_id'));
        $departureId = old('departure_id', request('departure_id'));
        $travelersCount = old('travelers_count', request('travelers_count', 1));
        $queryBase = array_filter([
            'service_type' => $serviceType,
            'service_ref_id' => $serviceRefId,
            'departure_id' => $departureId,
            'travelers_count' => $travelersCount,
        ], fn ($v) => $v !== null && $v !== '');

        $steps = [
            1 => __('messages.booking.step.service'),
            2 => __('messages.booking.step.date'),
            3 => __('messages.booking.step.contact'),
            4 => __('messages.booking.step.review'),
        ];

        $availableFor = function ($departure): int {
            $rows = isset($departure->inventory) && is_iterable($departure->inventory)
                ? collect($departure->inventory)
                : (isset($departure->inventory) ? collect([$departure->inventory]) : collect());

            return max(0, (int) $rows->sum('total_capacity') - (int) $rows->sum('held_count') - (int) $rows->sum('confirmed_count'));
        };

        $serviceLabel = __('messages.common.not_available');
        if ($service) {
            $serviceLabel = match ($serviceType) {
                'package' => madar_field($service, 'title'),
                'service' => madar_field($service, 'name'),
                default => (string) ($service->supplier?->name ?? data_get($service, 'flight_no', data_get($service, 'room_type', __('messages.common.service')))),
            };
        }
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <header class="mb-9 reveal">
            <h1 class="section-title">{{ __('messages.booking.title') }}</h1>
        </header>

        <ol class="mb-8 grid grid-cols-4 gap-3" aria-label="{{ __('messages.booking.step_label') }}">
            @foreach ($steps as $number => $label)
                <li>
                    <div class="h-2 rounded-full {{ $number <= $step ? 'bg-gradient-to-r from-accent to-brass shadow-sm' : 'bg-border-card' }}"></div>
                    <p class="mt-2 text-xs font-bold {{ $number === $step ? 'text-accent' : ($number < $step ? 'text-heading' : 'text-muted') }}">
                        <span class="sr-only">{{ __('messages.booking.step_label') }} {{ $number }} {{ __('messages.booking.step_of') }} 4: </span>
                        {{ $label }}
                    </p>
                </li>
            @endforeach
        </ol>

        <x-alert tone="info">{{ __('messages.booking.draft_note') }}</x-alert>

        <div class="mt-6 card-pad">
            {{-- Step 1: service selection --}}
            @if ($step === 1)
                <form method="GET" action="{{ route('booking.create') }}" class="space-y-5">
                    <input type="hidden" name="step" value="2">
                    <x-field name="service_type" type="select" :label="__('messages.booking.service_type')" :value="$serviceType" :options="[
                        'package' => __('messages.common.package'),
                        'flight' => __('messages.nav.flights'),
                        'hotel' => __('messages.nav.hotels'),
                        'service' => __('messages.common.service'),
                    ]" required />
                    <x-field name="service_ref_id" type="number" :label="__('messages.booking.service')" :value="$serviceRefId" :help="__('messages.booking.draft_note')" :min="1" />
                    <button class="btn-primary" type="submit">{{ __('messages.common.next') }}</button>
                </form>
            @endif

            {{-- Step 2: date / offer --}}
            @if ($step === 2)
                <form method="GET" action="{{ route('booking.create') }}" class="space-y-5">
                    <input type="hidden" name="step" value="3">
                    @foreach ($queryBase as $key => $value)
                        @if (! in_array($key, ['departure_id', 'travelers_count'], true))
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endif
                    @endforeach

                    @if ($serviceType === 'package' && ($departures ?? collect())->isNotEmpty())
                        <x-field name="departure_id" type="select" :label="__('messages.booking.select_departure')" :value="$departureId" :options="$departures->mapWithKeys(fn ($d) => [$d->id => madar_date_label($d->starts_at).' — '.__('messages.packages.seats_left').': '.$availableFor($d)])->all()" required />
                    @else
                        <x-alert tone="warning">{{ __('messages.packages.no_departure') }}</x-alert>
                    @endif

                    <x-field name="travelers_count" type="number" :label="__('messages.booking.travelers_count')" :value="$travelersCount" :min="1" :max="30" required />
                    <div class="flex flex-wrap gap-2">
                        <a class="btn-ghost" href="{{ route('booking.create', array_merge($queryBase, ['step' => 1])) }}">{{ __('messages.common.previous') }}</a>
                        <button class="btn-primary" type="submit">{{ __('messages.common.next') }}</button>
                    </div>
                </form>
            @endif

            {{-- Step 3: contact --}}
            @if ($step === 3)
                <form method="GET" action="{{ route('booking.create') }}" class="space-y-5">
                    <input type="hidden" name="step" value="4">
                    @foreach ($queryBase as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <x-field name="contact_name" :label="__('messages.common.name')" :value="old('contact_name', data_get($old ?? [], 'contact_name'))" required />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="email" type="email" :label="__('messages.common.email')" :value="old('email', data_get($old ?? [], 'email'))" required />
                        <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone', data_get($old ?? [], 'phone'))" required />
                    </div>
                    <x-field name="notes" type="textarea" :label="__('messages.common.notes')" :value="old('notes', data_get($old ?? [], 'notes'))" :rows="4" />
                    <div class="flex flex-wrap gap-2">
                        <a class="btn-ghost" href="{{ route('booking.create', array_merge($queryBase, ['step' => 2])) }}">{{ __('messages.common.previous') }}</a>
                        <button class="btn-primary" type="submit">{{ __('messages.common.next') }}</button>
                    </div>
                </form>
            @endif

            {{-- Step 4: review and submit --}}
            @if ($step === 4)
                @php
                    $contactName = old('contact_name', data_get($old ?? [], 'contact_name'));
                    $contactEmail = old('email', data_get($old ?? [], 'email'));
                    $contactPhone = old('phone', data_get($old ?? [], 'phone'));
                    $contactNotes = old('notes', data_get($old ?? [], 'notes'));
                @endphp
                <form method="POST" action="{{ route('booking.store') }}" class="space-y-6" x-data="{ submitting: false }" x-on:submit="submitting = true">
                    @csrf
                    <input type="hidden" name="service_type" value="{{ $serviceType }}">
                    <input type="hidden" name="service_ref_id" value="{{ $serviceRefId }}">
                    <input type="hidden" name="departure_id" value="{{ $departureId }}">
                    <input type="hidden" name="travelers_count" value="{{ $travelersCount }}">
                    <input type="hidden" name="contact_name" value="{{ $contactName }}">
                    <input type="hidden" name="email" value="{{ $contactEmail }}">
                    <input type="hidden" name="phone" value="{{ $contactPhone }}">
                    <input type="hidden" name="notes" value="{{ $contactNotes }}">
                    <input type="hidden" name="locale" value="{{ app()->getLocale() }}">
                    <input type="hidden" name="source" value="website">
                    <input type="hidden" name="idempotency_key" value="{{ session('madar.idempotency_key', '') }}">

                    <section>
                        <h2 class="text-base font-bold text-primary">{{ __('messages.booking.review_service') }}</h2>
                        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                            <div class="rounded-sm bg-canvas p-3"><dt class="text-xs text-muted">{{ __('messages.booking.service_type') }}</dt><dd class="font-semibold text-primary">{{ $steps[1] }}</dd></div>
                            <div class="rounded-sm bg-canvas p-3"><dt class="text-xs text-muted">{{ __('messages.booking.service') }}</dt><dd class="font-semibold text-primary">{{ $serviceLabel }}</dd></div>
                            <div class="rounded-sm bg-canvas p-3"><dt class="text-xs text-muted">{{ __('messages.booking.select_departure') }}</dt><dd class="font-semibold text-primary">{{ $departureId ? madar_date_label(data_get($departures->firstWhere('id', $departureId), 'starts_at')) : __('messages.common.not_available') }}</dd></div>
                            <div class="rounded-sm bg-canvas p-3"><dt class="text-xs text-muted">{{ __('messages.booking.travelers_count') }}</dt><dd class="font-semibold text-primary">{{ $travelersCount }}</dd></div>
                        </dl>
                    </section>

                    <section>
                        <h2 class="text-base font-bold text-primary">{{ __('messages.booking.review_contact') }}</h2>
                        <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-3">
                            <div class="rounded-sm bg-canvas p-3"><dt class="text-xs text-muted">{{ __('messages.common.name') }}</dt><dd class="font-semibold text-primary">{{ $contactName }}</dd></div>
                            <div class="rounded-sm bg-canvas p-3"><dt class="text-xs text-muted">{{ __('messages.common.email') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $contactEmail }}</dd></div>
                            <div class="rounded-sm bg-canvas p-3"><dt class="text-xs text-muted">{{ __('messages.common.phone') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $contactPhone }}</dd></div>
                        </dl>
                        @if ($contactNotes)
                            <p class="muted mt-3 whitespace-pre-line">{{ $contactNotes }}</p>
                        @endif
                    </section>

                    <div class="space-y-3">
                        <p class="muted text-xs">{{ __('messages.legal.request_notice') }}</p>
                        @if (\Illuminate\Support\Facades\Route::has('legal.show'))
                            <p class="text-xs">
                                <a class="link" href="{{ route('legal.show', ['key' => 'terms']) }}">{{ __('messages.legal.terms.title') }}</a>
                                · <a class="link" href="{{ route('legal.show', ['key' => 'privacy']) }}">{{ __('messages.legal.privacy.title') }}</a>
                            </p>
                        @endif
                        <x-field name="consent" type="checkbox" :label="__('messages.booking.consent_privacy')" :value="old('consent')" required />
                    </div>

                    <div class="flex flex-wrap gap-2">
                        <a class="btn-ghost" href="{{ route('booking.create', array_merge($queryBase, ['step' => 3])) }}">{{ __('messages.common.previous') }}</a>
                        <button class="btn-primary" type="submit" x-bind:disabled="submitting">
                            <span x-show="! submitting">{{ __('messages.booking.submit') }}</span>
                            <span x-show="submitting" x-cloak>{{ __('messages.common.loading') }}</span>
                        </button>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
