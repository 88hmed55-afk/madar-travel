@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.booking.title') . ' — ' . __('hardcoded_booking.brand.suffix'))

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
            1 => ['title' => __('messages.booking.step.service'), 'desc' => __('hardcoded_booking.wizard.step1.desc')],
            2 => ['title' => __('messages.booking.step.date'), 'desc' => __('hardcoded_booking.wizard.step2.desc')],
            3 => ['title' => __('messages.booking.step.contact'), 'desc' => __('hardcoded_booking.wizard.step3.desc')],
            4 => ['title' => __('messages.booking.step.review'), 'desc' => __('hardcoded_booking.wizard.step4.desc')],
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

    <div class="relative min-h-screen bg-canvas py-10 sm:py-16 overflow-hidden">
        {{-- Ambient decorative background orbs --}}
        <div class="pointer-events-none absolute -top-40 start-1/2 -translate-x-1/2 size-[650px] rounded-full bg-gradient-to-b from-accent/10 via-brass/5 to-transparent blur-3xl -z-10" aria-hidden="true"></div>
        <div class="pointer-events-none absolute bottom-10 end-10 size-80 rounded-full bg-forest/5 blur-2xl -z-10" aria-hidden="true"></div>

        <div class="container-madar max-w-5xl">

            {{-- 1. Grand Header --}}
            <header class="text-center mb-10 sm:mb-14 reveal">
                <div class="inline-flex items-center gap-2 rounded-full border border-brass/40 bg-sand/30 px-4 py-1.5 text-xs font-semibold tracking-wide text-brass shadow-sm">
                    <span class="flex size-2 rounded-full bg-brass animate-pulse"></span>
                    <span>{{ __('hardcoded_booking.wizard.header.badge') }}</span>
                </div>
                <h1 class="mt-4 font-display text-3xl font-bold text-primary sm:text-4xl lg:text-5xl">
                    {{ __('hardcoded_booking.wizard.header.title') }}
                </h1>
                <p class="muted mx-auto mt-3 max-w-2xl text-sm sm:text-base leading-relaxed">
                    {{ __('hardcoded_booking.wizard.header.copy_before') }}<strong class="text-accent">{{ __('hardcoded_booking.wizard.header.my_bookings') }}</strong>{{ __('hardcoded_booking.wizard.header.copy_after') }}
                </p>
            </header>

            {{-- 2. Luxury 4-Step Progress Tracker --}}
            <nav aria-label="{{ __('messages.booking.step_label') }}" class="mb-10 reveal">
                <ol class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
                    @foreach ($steps as $number => $info)
                        @php
                            $isCurrent = $number === $step;
                            $isCompleted = $number < $step;
                        @endphp
                        <li class="relative rounded-xl border p-3.5 sm:p-4 transition-all duration-300 {{ $isCurrent ? 'border-accent bg-accent/5 shadow-md ring-1 ring-accent/30' : ($isCompleted ? 'border-forest/40 bg-forest/5' : 'border-sand/70 bg-card') }}">
                            <div class="flex items-center gap-2.5">
                                <span class="flex size-7 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $isCurrent ? 'bg-accent text-white shadow' : ($isCompleted ? 'bg-forest text-white' : 'bg-sand/60 text-muted') }}">
                                    @if ($isCompleted)
                                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                    @else
                                        0{{ $number }}
                                    @endif
                                </span>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-bold {{ $isCurrent ? 'text-accent' : ($isCompleted ? 'text-heading' : 'text-muted') }}">
                                        {{ $info['title'] }}
                                    </p>
                                    <p class="hidden sm:block truncate text-[11px] text-muted">{{ $info['desc'] }}</p>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </nav>

            {{-- Real-Time Retention Guarantee Banner --}}
            <div class="mb-8 flex items-center gap-3 rounded-lg border border-forest/30 bg-forest/5 p-4 text-xs text-forest-deep dark:text-forest-light reveal">
                <div class="flex size-8 shrink-0 items-center justify-center rounded-full bg-forest/15">
                    <svg class="size-4 text-forest" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <div class="min-w-0">
                    <p class="font-bold">{{ __('hardcoded_booking.wizard.guarantee.title') }}</p>
                    <p class="opacity-90">{{ __('hardcoded_booking.wizard.guarantee.copy_before') }}<a class="underline font-semibold hover:text-accent" href="{{ route('customer.bookings.index') }}">{{ __('hardcoded_booking.wizard.guarantee.my_bookings') }}</a>{{ __('hardcoded_booking.wizard.guarantee.copy_after') }}</p>
                </div>
            </div>

            {{-- 3. Wizard Content Card --}}
            <div class="card-pad shadow-xl border border-sand/70 rounded-2xl bg-card p-6 sm:p-10 reveal">

                @if ($errors->any())
                    <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800 dark:border-red-800 dark:bg-red-950/40 dark:text-red-200" role="alert">
                        <p class="font-bold mb-2">{{ __('messages.errors.title') }}</p>
                        <ul class="list-disc ps-5 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- STEP 1: SERVICE SELECTION --}}
                @if ($step === 1)
                    <form method="GET" action="{{ route('booking.create') }}" class="space-y-8" x-data="{ selectedType: '{{ $serviceType }}', selectedRef: '{{ $serviceRefId }}' }">
                        <input type="hidden" name="step" value="2">
                        <input type="hidden" name="service_type" x-model="selectedType">
                        <input type="hidden" name="service_ref_id" x-model="selectedRef">

                        <div>
                            <h2 class="font-display text-xl font-bold text-primary">{{ __('hardcoded_booking.wizard.step1.title') }}</h2>
                            <p class="muted mt-1 text-xs sm:text-sm">{{ __('hardcoded_booking.wizard.step1.subtitle') }}</p>
                        </div>

                        {{-- Service Type Interactive Cards --}}
                        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                            {{-- Package Card --}}
                            <div @click="selectedType = 'package'"
                                 :class="selectedType === 'package' ? 'border-accent bg-accent/5 ring-2 ring-accent' : 'border-sand/70 hover:border-accent/40 bg-sand/15'"
                                 class="cursor-pointer rounded-xl border p-5 transition-all duration-200">
                                <div class="flex size-11 items-center justify-center rounded-lg bg-accent/15 text-accent mb-3">
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><rect width="20" height="5" x="2" y="7" rx="1"/></svg>
                                </div>
                                <h3 class="font-display text-base font-bold text-primary">{{ __('messages.common.package') }}</h3>
                                <p class="muted mt-1 text-xs leading-relaxed">{{ __('hardcoded_booking.wizard.step1.package_copy') }}</p>
                            </div>

                            {{-- Flight Card --}}
                            <div @click="selectedType = 'flight'"
                                 :class="selectedType === 'flight' ? 'border-accent bg-accent/5 ring-2 ring-accent' : 'border-sand/70 hover:border-accent/40 bg-sand/15'"
                                 class="cursor-pointer rounded-xl border p-5 transition-all duration-200">
                                <div class="flex size-11 items-center justify-center rounded-lg bg-accent/15 text-accent mb-3">
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                                </div>
                                <h3 class="font-display text-base font-bold text-primary">{{ __('messages.nav.flights') }}</h3>
                                <p class="muted mt-1 text-xs leading-relaxed">{{ __('hardcoded_booking.wizard.step1.flight_copy') }}</p>
                            </div>

                            {{-- Hotel Card --}}
                            <div @click="selectedType = 'hotel'"
                                 :class="selectedType === 'hotel' ? 'border-accent bg-accent/5 ring-2 ring-accent' : 'border-sand/70 hover:border-accent/40 bg-sand/15'"
                                 class="cursor-pointer rounded-xl border p-5 transition-all duration-200">
                                <div class="flex size-11 items-center justify-center rounded-lg bg-accent/15 text-accent mb-3">
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M18 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2Z"/><path d="m9 16 .348-.24c1.465-1.013 3.84-1.013 5.304 0L15 16"/><path d="M8 7h.01"/><path d="M16 7h.01"/><path d="M12 7h.01"/><path d="M12 11h.01"/><path d="M16 11h.01"/><path d="M8 11h.01"/><path d="M10 22v-4h4v4"/></svg>
                                </div>
                                <h3 class="font-display text-base font-bold text-primary">{{ __('messages.nav.hotels') }}</h3>
                                <p class="muted mt-1 text-xs leading-relaxed">{{ __('hardcoded_booking.wizard.step1.hotel_copy') }}</p>
                            </div>

                            {{-- Service / Concierge Card --}}
                            <div @click="selectedType = 'service'"
                                 :class="selectedType === 'service' ? 'border-accent bg-accent/5 ring-2 ring-accent' : 'border-sand/70 hover:border-accent/40 bg-sand/15'"
                                 class="cursor-pointer rounded-xl border p-5 transition-all duration-200">
                                <div class="flex size-11 items-center justify-center rounded-lg bg-accent/15 text-accent mb-3">
                                    <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
                                </div>
                                <h3 class="font-display text-base font-bold text-primary">{{ __('messages.common.service') }}</h3>
                                <p class="muted mt-1 text-xs leading-relaxed">{{ __('hardcoded_booking.wizard.step1.service_copy') }}</p>
                            </div>
                        </div>

                        {{-- Pre-selected Service Dossier (if provided) --}}
                        @if ($service)
                            <div class="rounded-xl border border-brass/50 bg-brass/5 p-5">
                                <div class="flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-3.5">
                                        <div class="flex size-12 items-center justify-center rounded-lg bg-brass/20 text-brass">
                                            <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                                        </div>
                                        <div>
                                            <span class="text-[11px] font-bold uppercase tracking-wider text-brass">{{ __('hardcoded_booking.wizard.step1.selected_service') }}</span>
                                            <h4 class="font-display text-base font-bold text-primary">{{ $serviceLabel }}</h4>
                                        </div>
                                    </div>
                                    <span class="rounded-full bg-brass/20 px-3 py-1 text-xs font-semibold text-brass">{{ __('hardcoded_booking.wizard.step1.approved_next') }}</span>
                                </div>
                            </div>
                        @else
                            {{-- Interactive Package Picker if package selected --}}
                            @if (($packages ?? collect())->isNotEmpty())
                                <div x-show="selectedType === 'package'" class="space-y-3 pt-2">
                                    <label class="block text-xs font-bold text-heading">{{ __('hardcoded_booking.wizard.step1.choose_package') }}</label>
                                    <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                        @foreach ($packages as $pkg)
                                            <div @click="selectedRef = '{{ $pkg->id }}'"
                                                 :class="selectedRef == '{{ $pkg->id }}' ? 'border-accent bg-accent/5 ring-1 ring-accent' : 'border-sand/70 bg-sand/10 hover:border-accent/40'"
                                                 class="cursor-pointer rounded-lg border p-3.5 transition-all">
                                                <div class="flex items-center justify-between gap-2">
                                                    <h5 class="text-xs font-bold text-primary truncate">{{ madar_field($pkg, 'title') }}</h5>
                                                    <span class="text-[10px] text-muted font-mono">{{ $pkg->code }}</span>
                                                </div>
                                                <p class="mt-1 text-[11px] text-muted">{{ __('hardcoded_booking.wizard.step1.duration', ['days' => $pkg->duration_days, 'nights' => $pkg->duration_nights]) }}</p>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            {{-- Optional Reference ID Field (syncs the single hidden service_ref_id) --}}
                            <div class="pt-2">
                                <label class="control-label" for="manual-service-ref">
                                    {{ __('messages.booking.service') . ' ' . __('hardcoded_booking.wizard.step1.optional_ref') }}
                                </label>
                                <input id="manual-service-ref" type="number" min="1"
                                       x-model="selectedRef" value="{{ $serviceRefId }}"
                                       class="input">
                                @if (__('hardcoded_booking.wizard.step1.optional_ref_help'))
                                    <p class="help-text">{{ __('hardcoded_booking.wizard.step1.optional_ref_help') }}</p>
                                @endif
                                @error('service_ref_id')
                                    <p class="field-error" role="alert">{{ $message }}</p>
                                @enderror
                            </div>
                        @endif

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-sand/70">
                            <button class="btn-primary px-8" type="submit">
                                <span>{{ __('messages.common.next') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                @endif

                {{-- STEP 2: DATES & TRAVELERS --}}
                @if ($step === 2)
                    <form method="GET" action="{{ route('booking.create') }}" class="space-y-8" x-data="{ count: {{ (int) $travelersCount }} }">
                        <input type="hidden" name="step" value="3">
                        @foreach ($queryBase as $key => $value)
                            @if (! in_array($key, ['departure_id', 'travelers_count'], true))
                                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                        @endforeach

                        <div>
                            <h2 class="font-display text-xl font-bold text-primary">{{ __('hardcoded_booking.wizard.step2.title') }}</h2>
                            <p class="muted mt-1 text-xs sm:text-sm">{{ __('hardcoded_booking.wizard.step2.subtitle') }}</p>
                        </div>

                        {{-- Departure Selector --}}
                        @if ($serviceType === 'package' && ($departures ?? collect())->isNotEmpty())
                            <div class="space-y-3">
                                <label class="block text-xs font-bold text-heading">{{ __('messages.booking.select_departure') }} <span class="text-accent">*</span></label>
                                <div class="grid gap-3 sm:grid-cols-2">
                                    @foreach ($departures as $dep)
                                        @php
                                            $left = $availableFor($dep);
                                            $isSelected = (int) $departureId === (int) $dep->id;
                                        @endphp
                                        <label class="relative flex cursor-pointer items-center justify-between rounded-xl border p-4 transition-all duration-200 {{ $isSelected ? 'border-accent bg-accent/5 ring-1 ring-accent' : 'border-sand/70 bg-sand/15 hover:border-accent/40' }}">
                                            <div class="flex items-center gap-3">
                                                <input type="radio" name="departure_id" value="{{ $dep->id }}" {{ $isSelected || $loop->first ? 'checked' : '' }} class="text-accent focus:ring-accent">
                                                <div>
                                                    <p class="text-sm font-bold text-primary">{{ madar_date_label($dep->starts_at) }}</p>
                                                    <p class="text-xs text-muted">{{ __('hardcoded_booking.wizard.step2.until', ['date' => madar_date_label($dep->ends_at)]) }}</p>
                                                </div>
                                            </div>
                                            <span class="rounded-full bg-forest/15 px-2.5 py-0.5 text-xs font-semibold text-forest-deep dark:text-forest-light">
                                                {{ __('messages.packages.seats_left') }}: {{ $left }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="rounded-xl border border-sand/70 bg-sand/15 p-5">
                                <div class="flex items-center gap-3">
                                    <div class="flex size-9 items-center justify-center rounded-full bg-accent/15 text-accent">
                                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-bold text-primary">{{ __('hardcoded_booking.wizard.step2.flexible_title') }}</h4>
                                        <p class="muted text-xs">{{ __('hardcoded_booking.wizard.step2.flexible_copy') }}</p>
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Travelers Count --}}
                        <div class="space-y-4 pt-2">
                            <label class="block text-xs font-bold text-heading">{{ __('messages.booking.travelers_count') }} <span class="text-accent">*</span></label>
                            <div class="flex flex-wrap items-center gap-4">
                                <div class="inline-flex items-center rounded-xl border border-sand/80 bg-sand/20 p-1">
                                    <button type="button" @click="count = Math.max(1, count - 1)" class="flex size-10 items-center justify-center rounded-lg bg-card text-heading shadow-sm hover:bg-sand/30 font-bold text-lg">&minus;</button>
                                    <input type="number" name="travelers_count" x-model="count" min="1" max="30" class="w-16 border-0 bg-transparent text-center font-display text-lg font-bold text-primary focus:ring-0">
                                    <button type="button" @click="count = Math.min(30, count + 1)" class="flex size-10 items-center justify-center rounded-lg bg-card text-heading shadow-sm hover:bg-sand/30 font-bold text-lg">&plus;</button>
                                </div>

                                {{-- Quick Selection Buttons --}}
                                <div class="flex flex-wrap gap-2">
                                    @foreach ([1, 2, 4, 6] as $n)
                                        <button type="button" @click="count = {{ $n }}" :class="count === {{ $n }} ? 'bg-accent text-white border-accent' : 'border-sand/70 bg-sand/20 text-muted hover:border-accent'" class="rounded-lg border px-3 py-2 text-xs font-bold transition-all">
                                            {{ $n }} {{ $n === 1 ? __('hardcoded_booking.wizard.step2.traveler_one') : ($n === 2 ? __('hardcoded_booking.wizard.step2.travelers_two') : __('hardcoded_booking.wizard.step2.travelers_many')) }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                            <p class="muted text-xs">{{ __('hardcoded_booking.wizard.step2.travelers_note') }}</p>
                        </div>

                        {{-- Navigation Buttons --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-6 border-t border-sand/70">
                            <a class="btn-ghost" href="{{ route('booking.create', array_merge($queryBase, ['step' => 1])) }}">
                                <span aria-hidden="true">&larr;</span>
                                <span>{{ __('messages.common.previous') }}</span>
                            </a>
                            <button class="btn-primary px-8" type="submit">
                                <span>{{ __('messages.common.next') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                @endif

                {{-- STEP 3: CONTACT & SMART CONCIERGE PREFERENCES --}}
                @if ($step === 3)
                    @php
                        $user = auth()->user();
                        $defaultName = old('contact_name', data_get($old ?? [], 'contact_name', $user?->name));
                        $defaultEmail = old('email', data_get($old ?? [], 'email', $user?->email));
                        $defaultPhone = old('phone', data_get($old ?? [], 'phone', $user?->phone));
                        $defaultNotes = old('notes', data_get($old ?? [], 'notes', ''));
                    @endphp
                    <form method="GET" action="{{ route('booking.create') }}" class="space-y-8"
                          x-data="{
                              notes: {{ \Illuminate\Support\Js::from($defaultNotes) }},
                              addPreference(text) {
                                  if (this.notes.indexOf(text) === -1) {
                                      this.notes = (this.notes ? this.notes.trim() + '\n• ' : '• ') + text;
                                  }
                              }
                          }">
                        <input type="hidden" name="step" value="4">
                        @foreach ($queryBase as $key => $value)
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                        @endforeach

                        <div>
                            <h2 class="font-display text-xl font-bold text-primary">{{ __('hardcoded_booking.wizard.step3.title') }}</h2>
                            <p class="muted mt-1 text-xs sm:text-sm">{{ __('hardcoded_booking.wizard.step3.subtitle') }}</p>
                        </div>

                        {{-- Guest Information Fields --}}
                        <div class="space-y-5">
                            <x-field name="contact_name" :label="__('messages.common.name')" :value="$defaultName" required />
                            <div class="grid gap-5 sm:grid-cols-2">
                                <x-field name="email" type="email" :label="__('messages.common.email')" :value="$defaultEmail" required />
                                <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="$defaultPhone" required />
                            </div>
                        </div>

                        {{-- Smart AI Preferences Assistant (المساعد الذكي لتفضيلات الرحلة) --}}
                        <div class="rounded-xl border border-brass/40 bg-sand/20 p-5 space-y-3.5">
                            <div class="flex items-center gap-2 text-xs font-bold text-brass">
                                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83"/></svg>
                                <span>{{ __('hardcoded_booking.wizard.step3.preferences_helper') }}</span>
                            </div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_vip')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    🚗 {{ __('hardcoded_booking.wizard.step3.pref_vip_short') }}
                                </button>
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_family')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    🏨 {{ __('hardcoded_booking.wizard.step3.pref_family_short') }}
                                </button>
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_view')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    🌊 {{ __('hardcoded_booking.wizard.step3.pref_view_short') }}
                                </button>
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_halal')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    🍽️ {{ __('hardcoded_booking.wizard.step3.pref_halal_short') }}
                                </button>
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_upgrade')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    ✈️ {{ __('hardcoded_booking.wizard.step3.pref_upgrade_short') }}
                                </button>
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_guide')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    🗺️ {{ __('hardcoded_booking.wizard.step3.pref_guide_short') }}
                                </button>
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_celebration')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    🎉 {{ __('hardcoded_booking.wizard.step3.pref_celebration_short') }}
                                </button>
                                <button type="button" @click="addPreference(@js(__('hardcoded_booking.wizard.step3.pref_late')))" class="rounded-full border border-sand/80 bg-card px-3 py-1.5 text-xs font-medium text-heading hover:border-accent hover:text-accent transition-all shadow-xs">
                                    🕒 {{ __('hardcoded_booking.wizard.step3.pref_late_short') }}
                                </button>
                            </div>
                        </div>

                        {{-- Special Notes Textarea --}}
                        <div>
                            <label for="booking-notes" class="block text-xs font-bold text-heading mb-1.5">{{ __('messages.common.notes') }} {{ __('hardcoded_booking.wizard.step3.notes_suffix') }}</label>
                            <textarea id="booking-notes" name="notes" x-model="notes" rows="4" class="input-base w-full leading-relaxed" placeholder="{{ __('hardcoded_booking.wizard.step3.notes_placeholder') }}"></textarea>
                        </div>

                        {{-- Navigation Buttons --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-6 border-t border-sand/70">
                            <a class="btn-ghost" href="{{ route('booking.create', array_merge($queryBase, ['step' => 2])) }}">
                                <span aria-hidden="true">&larr;</span>
                                <span>{{ __('messages.common.previous') }}</span>
                            </a>
                            <button class="btn-primary px-8" type="submit">
                                <span>{{ __('messages.common.next') }}</span>
                                <span aria-hidden="true">&rarr;</span>
                            </button>
                        </div>
                    </form>
                @endif

                {{-- STEP 4: REVIEW & SUBMIT --}}
                @if ($step === 4)
                    @php
                        $contactName = old('contact_name', data_get($old ?? [], 'contact_name', request('contact_name')));
                        $contactEmail = old('email', data_get($old ?? [], 'email', request('email')));
                        $contactPhone = old('phone', data_get($old ?? [], 'phone', request('phone')));
                        $contactNotes = old('notes', data_get($old ?? [], 'notes', request('notes')));
                    @endphp
                    <form method="POST" action="{{ route('booking.store') }}" class="space-y-8" x-data="{ submitting: false }" x-on:submit="submitting = true">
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

                        <div>
                            <h2 class="font-display text-xl font-bold text-primary">{{ __('hardcoded_booking.wizard.step4.title') }}</h2>
                            <p class="muted mt-1 text-xs sm:text-sm">{{ __('hardcoded_booking.wizard.step4.subtitle') }}</p>
                        </div>

                        {{-- Boarding Pass / Dossier Summary Card --}}
                        <div class="rounded-2xl border-2 border-dashed border-brass/50 bg-sand/15 p-6 sm:p-8 space-y-6">
                            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-sand/70 pb-4">
                                <div class="flex items-center gap-3">
                                    <span class="flex size-3 rounded-full bg-forest animate-ping"></span>
                                    <h3 class="font-display text-lg font-bold text-primary">{{ __('hardcoded_booking.wizard.step4.dossier_title') }}</h3>
                                </div>
                                <span class="rounded-full bg-brass/15 px-3 py-1 font-mono text-xs font-bold text-brass">MADAR ATELIER DOSSIER</span>
                            </div>

                            {{-- Service & Dates Grid --}}
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-3">{{ __('messages.booking.review_service') }}</h4>
                                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                                    <div class="rounded-xl bg-card border border-sand/70 p-3.5">
                                        <p class="text-[11px] text-muted">{{ __('messages.booking.service_type') }}</p>
                                        <p class="mt-1 font-bold text-primary">
                                            @if ($serviceType === 'package') {{ __('messages.common.package') }}
                                            @elseif ($serviceType === 'flight') {{ __('messages.nav.flights') }}
                                            @elseif ($serviceType === 'hotel') {{ __('messages.nav.hotels') }}
                                            @else {{ __('messages.common.service') }}
                                            @endif
                                        </p>
                                    </div>
                                    <div class="rounded-xl bg-card border border-sand/70 p-3.5">
                                        <p class="text-[11px] text-muted">{{ __('messages.booking.service') }}</p>
                                        <p class="mt-1 font-bold text-primary truncate">{{ $serviceLabel }}</p>
                                    </div>
                                    <div class="rounded-xl bg-card border border-sand/70 p-3.5">
                                        <p class="text-[11px] text-muted">{{ __('messages.booking.select_departure') }}</p>
                                        <p class="mt-1 font-bold text-primary">
                                            {{ $departureId ? madar_date_label(data_get($departures->firstWhere('id', $departureId), 'starts_at')) : __('hardcoded_booking.wizard.step4.custom_departure') }}
                                        </p>
                                    </div>
                                    <div class="rounded-xl bg-card border border-sand/70 p-3.5">
                                        <p class="text-[11px] text-muted">{{ __('messages.booking.travelers_count') }}</p>
                                        <p class="mt-1 font-bold text-primary">{{ __('hardcoded_booking.wizard.step4.travelers', ['n' => $travelersCount]) }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Contact Information Grid --}}
                            <div>
                                <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-3">{{ __('messages.booking.review_contact') }}</h4>
                                <div class="grid gap-3 sm:grid-cols-3">
                                    <div class="rounded-xl bg-card border border-sand/70 p-3.5">
                                        <p class="text-[11px] text-muted">{{ __('messages.common.name') }}</p>
                                        <p class="mt-1 font-bold text-primary truncate">{{ $contactName }}</p>
                                    </div>
                                    <div class="rounded-xl bg-card border border-sand/70 p-3.5">
                                        <p class="text-[11px] text-muted">{{ __('messages.common.email') }}</p>
                                        <p class="mt-1 font-mono text-xs font-bold text-primary truncate" dir="ltr">{{ $contactEmail }}</p>
                                    </div>
                                    <div class="rounded-xl bg-card border border-sand/70 p-3.5">
                                        <p class="text-[11px] text-muted">{{ __('messages.common.phone') }}</p>
                                        <p class="mt-1 font-mono text-xs font-bold text-primary" dir="ltr">{{ $contactPhone }}</p>
                                    </div>
                                </div>
                            </div>

                            {{-- Special Notes Review --}}
                            @if ($contactNotes)
                                <div>
                                    <h4 class="text-xs font-bold uppercase tracking-wider text-muted mb-2">{{ __('messages.common.notes') }} {{ __('hardcoded_booking.wizard.step4.notes_suffix') }}</h4>
                                    <div class="rounded-xl bg-card border border-sand/70 p-4 text-xs leading-relaxed text-heading whitespace-pre-line">
                                        {{ $contactNotes }}
                                    </div>
                                </div>
                            @endif
                        </div>

                        {{-- Legal Consent Checkbox --}}
                        <div class="rounded-xl border border-sand/80 bg-sand/20 p-5 space-y-3">
                            <p class="text-xs text-muted leading-relaxed">
                                {{ __('hardcoded_booking.wizard.step4.legal_note') }}
                            </p>
                            @if (\Illuminate\Support\Facades\Route::has('legal.show'))
                                <p class="text-xs">
                                    <a class="link font-semibold text-accent" href="{{ route('legal.show', ['key' => 'terms']) }}">{{ __('messages.legal.terms.title') }}</a>
                                    · <a class="link font-semibold text-accent" href="{{ route('legal.show', ['key' => 'privacy']) }}">{{ __('messages.legal.privacy.title') }}</a>
                                </p>
                            @endif
                            <x-field name="consent" type="checkbox" :label="__('messages.booking.consent_privacy')" :value="old('consent')" required />
                        </div>

                        {{-- Navigation & Submit Buttons --}}
                        <div class="flex flex-wrap items-center justify-between gap-3 pt-6 border-t border-sand/70">
                            <a class="btn-ghost" href="{{ route('booking.create', array_merge($queryBase, ['step' => 3])) }}">
                                <span aria-hidden="true">&larr;</span>
                                <span>{{ __('messages.common.previous') }}</span>
                            </a>
                            <button class="btn-primary px-10 py-3 text-base shadow-lg hover:shadow-xl transition-all" type="submit" x-bind:disabled="submitting">
                                <span x-show="! submitting" class="flex items-center gap-2">
                                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    <span>{{ __('messages.booking.submit') }}</span>
                                </span>
                                <span x-show="submitting" x-cloak class="flex items-center gap-2">
                                    <svg class="size-5 animate-spin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg>
                                    <span>{{ __('hardcoded_booking.wizard.step4.submitting') }}</span>
                                </span>
                            </button>
                        </div>
                    </form>
                @endif

            </div>

        </div>
    </div>
@endsection
