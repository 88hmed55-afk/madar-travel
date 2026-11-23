@extends('layouts.app')

@section('title', __('messages.booking.confirmation.title') . ' — ' . __('hardcoded_booking.brand.suffix'))

@section('content')
    <div class="relative min-h-screen bg-canvas py-12 sm:py-20 overflow-hidden">
        {{-- Ambient decorative background glow --}}
        <div class="pointer-events-none absolute -top-40 start-1/2 -translate-x-1/2 size-[600px] rounded-full bg-forest/10 blur-3xl -z-10" aria-hidden="true"></div>

        <div class="container-madar max-w-3xl">

            {{-- Main Confirmation Card --}}
            <div class="card-pad shadow-2xl border border-sand/70 rounded-3xl bg-card p-8 sm:p-12 text-center reveal">

                {{-- Success Crest Icon --}}
                <div class="mx-auto flex size-20 items-center justify-center rounded-2xl bg-forest/15 text-forest border border-forest/30 shadow-inner">
                    <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <polyline points="22 4 12 14.01 9 11.01"/>
                    </svg>
                </div>

                <div class="inline-flex items-center gap-2 rounded-full border border-forest/40 bg-forest/10 px-4 py-1 text-xs font-bold text-forest-deep dark:text-forest-light mt-6">
                    <span class="flex size-2 rounded-full bg-forest animate-pulse"></span>
                    <span>{{ __('hardcoded_booking.confirmation.success_badge') }}</span>
                </div>

                <h1 class="mt-4 font-display text-3xl font-bold text-primary sm:text-4xl">
                    {{ __('messages.booking.confirmation.title') }}
                </h1>

                <p class="muted mx-auto mt-3 max-w-xl text-sm sm:text-base leading-relaxed">
                    {{ __('hardcoded_booking.confirmation.intro') }}
                </p>

                {{-- Public Reference Display Box --}}
                <div class="mx-auto mt-8 max-w-md rounded-2xl border-2 border-dashed border-forest/50 bg-forest/5 p-6 shadow-xs"
                     x-data="copyable({{ \Illuminate\Support\Js::from($request->public_reference) }})">
                    <p class="text-xs font-bold uppercase tracking-wider text-muted">{{ __('messages.booking.confirmation.reference') }} {{ __('hardcoded_booking.confirmation.reference_suffix') }}</p>
                    <p class="mt-2 font-mono text-2xl sm:text-3xl font-bold tracking-widest text-primary selection:bg-accent selection:text-white" dir="ltr">
                        {{ $request->public_reference }}
                    </p>
                    <div class="mt-4 flex items-center justify-center gap-2">
                        <button class="btn-ghost btn-sm text-xs font-bold" type="button" x-on:click="copy()">
                            <span x-show="! copied" class="flex items-center gap-1.5">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="14" height="14" x="8" y="8" rx="2" ry="2"/><path d="M4 16c-1.1 0-2-.9-2-2V4c0-1.1.9-2 2-2h10c1.1 0 2 .9 2 2"/></svg>
                                <span>{{ __('messages.booking.confirmation.copy') }}</span>
                            </span>
                            <span x-show="copied" x-cloak class="flex items-center gap-1.5 text-forest font-bold">
                                <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><polyline points="20 6 9 17 4 12"/></svg>
                                <span>{{ __('messages.common.copied') }}</span>
                            </span>
                        </button>
                    </div>
                </div>

                {{-- Action Buttons --}}
                <div class="mt-8 flex flex-wrap justify-center items-center gap-3">
                    {{-- 1. My Bookings Button --}}
                    @if (\Illuminate\Support\Facades\Route::has('customer.bookings.index'))
                        <a class="btn-primary py-3 px-6 shadow-md hover:shadow-lg" href="{{ route('customer.bookings.index') }}">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
                            <span>{{ __('hardcoded_booking.confirmation.view_bookings') }}</span>
                        </a>
                    @endif

                    {{-- 2. WhatsApp Direct Concierge --}}
                    @php
                        $waText = urlencode(__('hardcoded_booking.confirmation.whatsapp_prefix') . $request->public_reference);
                    @endphp
                    <a class="btn-ghost py-3 px-6 text-[#25D366] hover:bg-[#25D366]/10 border border-[#25D366]/30"
                       href="https://wa.me/967770661902?text={{ $waText }}" target="_blank" rel="noopener noreferrer">
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.886-9.89 9.886"/></svg>
                        <span>{{ __('hardcoded_booking.confirmation.whatsapp_cta') }}</span>
                    </a>

                    {{-- 3. Track Button --}}
                    @if (\Illuminate\Support\Facades\Route::has('track.create'))
                        <a class="btn-ghost py-3 px-5" href="{{ route('track.create', ['reference' => $request->public_reference]) }}">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 14 14"/></svg>
                            <span>{{ __('messages.booking.confirmation.track') }}</span>
                        </a>
                    @endif
                </div>

            </div>

            {{-- What Happens Next Timeline --}}
            <section class="card-pad mt-8 border border-sand/70 rounded-2xl bg-card p-6 sm:p-8 reveal">
                <div class="flex items-center justify-between border-b border-sand/70 pb-4">
                    <h2 class="font-display text-lg font-bold text-primary">{{ __('messages.booking.confirmation.next') }}</h2>
                    <span class="text-xs text-muted">{{ __('hardcoded_booking.confirmation.current_status') }} <x-status-pill :status="$request->status" /></span>
                </div>

                <ol class="mt-6 space-y-5">
                    <li class="flex items-start gap-4">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full bg-forest text-xs font-bold text-white shadow-sm">1</span>
                        <div>
                            <h3 class="text-sm font-bold text-primary">{{ __('messages.booking.confirmation.next1') }}</h3>
                            <p class="muted text-xs mt-0.5">{{ __('hardcoded_booking.confirmation.next1_copy') }}</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full bg-brass text-xs font-bold text-white shadow-sm">2</span>
                        <div>
                            <h3 class="text-sm font-bold text-primary">{{ __('messages.booking.confirmation.next2') }}</h3>
                            <p class="muted text-xs mt-0.5">{{ __('hardcoded_booking.confirmation.next2_copy') }}</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="mt-0.5 flex size-7 shrink-0 items-center justify-center rounded-full bg-sand/80 text-xs font-bold text-heading">3</span>
                        <div>
                            <h3 class="text-sm font-bold text-primary">{{ __('messages.booking.confirmation.next3') }}</h3>
                            <p class="muted text-xs mt-0.5">{{ __('hardcoded_booking.confirmation.next3_copy') }}</p>
                        </div>
                    </li>
                </ol>

                <div class="mt-6 pt-4 border-t border-sand/60 flex items-center justify-between text-xs text-muted">
                    <span>{{ __('hardcoded_booking.confirmation.help_prefix') }}<strong class="text-primary font-mono" dir="ltr">+967 770 661 902</strong></span>
                    <a class="link text-accent font-semibold" href="{{ route('home') }}">{{ __('messages.booking.confirmation.home') }} &rarr;</a>
                </div>
            </section>

        </div>
    </div>
@endsection
