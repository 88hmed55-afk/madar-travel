@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.contact.title') . ' — ' . __('messages.brand.live_atelier'))

@section('content')
    @php
        $phoneRaw = '967770661902';
        $phoneDisplay = '+967 770 661 902';
        $emailAddress = '88hmed55@gmail.com';
        $whatsappUrl = 'https://wa.me/' . $phoneRaw . '?text=' . urlencode(__('hardcoded_booking.contact.whatsapp_message'));
        $mailUrl = 'mailto:' . $emailAddress . '?subject=' . urlencode(__('hardcoded_booking.contact.mail_subject'));
    @endphp

    {{-- ========================================================
         01 — GRAND CINEMATIC HERO & CONCIERGE DESK BANNER
         ======================================================== --}}
    <section class="relative isolate overflow-hidden bg-carbon text-white py-14 sm:py-20 lg:py-24 border-b border-border-card" aria-labelledby="contact-hero-title">
        {{-- High-Resolution Background Photography --}}
        <div class="pointer-events-none absolute inset-0 -z-20 overflow-hidden" aria-hidden="true">
            <x-responsive-image image="hero-secondary"
                                :alt="''"
                                sizes="100vw"
                                class="size-full object-cover opacity-30 scale-105" />
            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/80 to-carbon/40"></div>
            <div class="absolute inset-0 bg-radial at-center from-transparent via-carbon/50 to-carbon/90"></div>
        </div>

        {{-- Ambient Orbit Background Glows --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <div class="absolute -start-32 -top-32 size-[32rem] rounded-full border border-accent/15 bg-accent/5 blur-3xl"></div>
            <div class="absolute -end-32 bottom-0 size-[28rem] rounded-full border border-forest/20 bg-forest/10 blur-3xl"></div>
        </div>

        <div class="container-madar relative z-10">
            <div class="max-w-3xl">
                {{-- Live Concierge Desk Beacon Badge --}}
                <div class="inline-flex items-center gap-2.5 rounded-full border border-accent/40 bg-carbon/85 px-4 py-1.5 backdrop-blur-md shadow-xl">
                    <span class="relative flex size-2.5">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                        <span class="relative inline-flex size-2.5 rounded-full bg-accent"></span>
                    </span>
                    <p class="text-[11px] font-bold uppercase tracking-widest text-accent">
                        MADAR VIP CONCIERGE & PRIVATE DESK · 24/7 ACTIVE
                    </p>
                </div>

                {{-- Grand Editorial Headline --}}
                <h1 id="contact-hero-title" class="hero-title mt-5">
                    {{ __('hardcoded_booking.contact.hero.title') }}
                </h1>

                {{-- Persuasive Editorial Copy --}}
                <p class="hero-subtitle max-w-2xl text-white/85">
                    {{ __('hardcoded_booking.contact.hero.copy') }}
                </p>

                {{-- Concierge Status Tags --}}
                <div class="mt-6 flex flex-wrap items-center gap-3 text-xs font-semibold text-white/80">
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="size-1.5 rounded-full bg-emerald-400"></span>
                        <span>{{ __('hardcoded_booking.contact.hero.tag_response') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_booking.contact.hero.tag_advisor') }}</span>
                    </span>
                    <span class="flex items-center gap-1.5 rounded-full bg-white/10 px-3 py-1 backdrop-blur-md border border-white/15">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_booking.contact.hero.tag_free') }}</span>
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- ========================================================
         02 — THE 3 DIRECT VIP CHANNELS (FLOATING ACTION DOCK)
         ======================================================== --}}
    <div class="container-madar relative z-20 -mt-10 sm:-mt-14 mb-14">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            {{-- Channel 1: WhatsApp Direct Concierge --}}
            <div class="group relative overflow-hidden rounded-3xl border border-emerald-500/30 bg-surface/95 p-6 sm:p-7 shadow-2xl backdrop-blur-xl transition-all duration-300 hover:border-emerald-500 hover:shadow-emerald-500/10 hover:-translate-y-1">
                <div class="flex items-center justify-between pb-4 border-b border-border-subtle">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-2xl bg-emerald-500/15 text-emerald-600 dark:text-emerald-400 shadow-inner">
                            <svg class="size-6" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2.05 22l5.25-1.38c1.45.79 3.08 1.21 4.74 1.21 5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.816 9.816 0 0 0 12.04 2m.01 1.67c2.2 0 4.26.86 5.82 2.41a8.167 8.167 0 0 1 2.41 5.83c0 4.54-3.7 8.24-8.24 8.24-1.48 0-2.93-.4-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.19 8.19 0 0 1-1.26-4.38c0-4.54 3.7-8.24 8.24-8.24M8.53 7.33c-.16 0-.35.06-.53.26-.54.55-.7 1.34-.4 2.11.58 1.48 1.76 2.97 3.25 3.82.9.52 1.8.84 2.68.84.7 0 1.27-.4 1.5-.94.13-.3.08-.59-.03-.73l-1.34-.84c-.18-.11-.38-.07-.48.06l-.5.62c-.11.14-.28.16-.44.08-.85-.43-1.66-1.14-2.22-1.92-.12-.17-.07-.35.03-.49l.43-.53c.12-.15.11-.33.02-.48l-.75-1.58c-.13-.27-.37-.28-.67-.28"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-mono font-bold text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">LIVE CHAT CONCIERGE</p>
                            <h3 class="font-display text-base font-bold text-heading">{{ __('hardcoded_booking.contact.channel.whatsapp.title') }}</h3>
                        </div>
                    </div>
                    <span class="flex items-center gap-1 rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[10px] font-bold text-emerald-600 dark:text-emerald-400">
                        <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        <span>{{ __('hardcoded_booking.contact.channel.whatsapp.available') }}</span>
                    </span>
                </div>

                <div class="my-4">
                    <p class="font-mono text-lg font-bold text-heading" dir="ltr">{{ $phoneDisplay }}</p>
                    <p class="mt-1 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_booking.contact.channel.whatsapp.copy') }}
                    </p>
                </div>

                <a href="{{ $whatsappUrl }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-3 text-xs font-bold text-white shadow-lg shadow-emerald-600/20 transition-all hover:bg-emerald-500 hover:shadow-emerald-600/35">
                    <span>{{ __('hardcoded_booking.contact.channel.whatsapp.cta') }}</span>
                    <span class="flip-icon" aria-hidden="true">&rarr;</span>
                </a>
            </div>

            {{-- Channel 2: Official Executive Email --}}
            <div class="group relative overflow-hidden rounded-3xl border border-border-card bg-surface/95 p-6 sm:p-7 shadow-2xl backdrop-blur-xl transition-all duration-300 hover:border-accent hover:shadow-accent/10 hover:-translate-y-1">
                <div class="flex items-center justify-between pb-4 border-b border-border-subtle">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-2xl bg-accent/15 text-accent shadow-inner">
                            <svg class="size-6 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-mono font-bold text-accent uppercase tracking-wider">OFFICIAL INBOX</p>
                            <h3 class="font-display text-base font-bold text-heading">{{ __('hardcoded_booking.contact.channel.email.title') }}</h3>
                        </div>
                    </div>
                    <span class="rounded-full bg-accent/10 px-2.5 py-0.5 text-[10px] font-bold text-accent">
                        {{ __('hardcoded_booking.contact.channel.email.badge') }}
                    </span>
                </div>

                <div class="my-4">
                    <p class="font-mono text-base font-bold text-heading truncate" dir="ltr">{{ $emailAddress }}</p>
                    <p class="mt-1 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_booking.contact.channel.email.copy') }}
                    </p>
                </div>

                <a href="{{ $mailUrl }}"
                   class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-accent px-4 py-3 text-xs font-bold text-white shadow-lg shadow-accent/20 transition-all hover:bg-accent-hover hover:shadow-accent/35">
                    <span>{{ __('hardcoded_booking.contact.channel.email.cta') }}</span>
                    <span class="flip-icon" aria-hidden="true">&rarr;</span>
                </a>
            </div>

            {{-- Channel 3: Headquarter Atelier Desk --}}
            <div class="group relative overflow-hidden rounded-3xl border border-border-card bg-surface/95 p-6 sm:p-7 shadow-2xl backdrop-blur-xl transition-all duration-300 hover:border-accent hover:shadow-accent/10 hover:-translate-y-1 sm:col-span-2 lg:col-span-1">
                <div class="flex items-center justify-between pb-4 border-b border-border-subtle">
                    <div class="flex items-center gap-3">
                        <span class="flex size-11 items-center justify-center rounded-2xl bg-accent/15 text-accent shadow-inner">
                            <svg class="size-6 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-[11px] font-mono font-bold text-accent uppercase tracking-wider">MADAR HEADQUARTERS</p>
                            <h3 class="font-display text-base font-bold text-heading">{{ __('hardcoded_booking.contact.channel.office.title') }}</h3>
                        </div>
                    </div>
                    <span class="rounded-full bg-surface-elevated border border-border-subtle px-2.5 py-0.5 text-[10px] font-bold text-muted">
                        {{ __('hardcoded_booking.contact.channel.office.badge') }}
                    </span>
                </div>

                <div class="my-4">
                    <p class="text-sm font-bold text-heading">{{ __('hardcoded_booking.contact.channel.office.address') }}</p>
                    <p class="mt-1 text-xs text-muted leading-relaxed">
                        {{ __('hardcoded_booking.contact.channel.office.copy') }}
                    </p>
                </div>

                <div class="rounded-xl border border-border-card bg-surface-elevated/70 p-3 text-center">
                    <p class="text-[11px] font-semibold text-muted">{{ __('hardcoded_booking.contact.channel.office.hours_label') }}</p>
                    <p class="text-xs font-bold text-accent mt-0.5">{{ __('hardcoded_booking.contact.channel.office.hours_value') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ========================================================
         03 — THE EXECUTIVE MESSAGE CONSOLE & DISPATCH FORM
         ======================================================== --}}
    <div class="container-madar mb-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:items-start">
            {{-- Contact Form Column (8 cols) --}}
            <div class="lg:col-span-8">
                <div class="rounded-3xl border border-border-card bg-surface p-7 sm:p-10 shadow-xl transition-all">
                    {{-- Form Title Header --}}
                    <div class="flex items-center gap-3 pb-6 mb-6 border-b border-border-subtle">
                        <span class="inline-flex size-10 items-center justify-center rounded-2xl bg-accent/15 text-accent shadow-inner">
                            <svg class="size-5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        </span>
                        <div>
                            <h2 class="font-display text-xl font-bold text-heading">{{ __('hardcoded_booking.contact.form.title') }}</h2>
                            <p class="text-xs text-muted">{{ __('hardcoded_booking.contact.form.subtitle') }}</p>
                        </div>
                    </div>

                    @if (session('success'))
                        <div class="mb-6 rounded-2xl border border-emerald-500/40 bg-emerald-500/15 p-4 text-sm font-bold text-emerald-600 dark:text-emerald-400 flex items-center gap-2">
                            <span>✓</span>
                            <span>{{ session('success') }}</span>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="space-y-6" x-data="{ sending: false }" x-on:submit="sending = true">
                        @csrf

                        <div class="grid gap-5 sm:grid-cols-2">
                            {{-- Name --}}
                            <div>
                                <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="name">
                                    <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                    <span>{{ __('hardcoded_booking.contact.form.name') }}</span>
                                </label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name"
                                       class="input mt-1.5 h-12 text-sm font-semibold" placeholder="{{ __('hardcoded_booking.contact.form.name_placeholder') }}">
                                @error('name')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="email">
                                    <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                                    <span>{{ __('hardcoded_booking.contact.form.email') }}</span>
                                </label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email"
                                       class="input mt-1.5 h-12 text-sm font-semibold" placeholder="example@domain.com">
                                @error('email')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                            </div>

                            {{-- Phone / WhatsApp --}}
                            <div>
                                <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="phone">
                                    <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span>{{ __('hardcoded_booking.contact.form.phone') }}</span>
                                </label>
                                <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" dir="ltr"
                                       class="input mt-1.5 h-12 text-sm font-semibold text-start" placeholder="+967 770 000 000">
                                @error('phone')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                            </div>

                            {{-- Subject --}}
                            <div>
                                <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="subject">
                                    <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1-2.5-2.5Z"/><path d="M6 6h10M6 10h10"/></svg>
                                    <span>{{ __('hardcoded_booking.contact.form.subject') }}</span>
                                </label>
                                <select id="subject" name="subject" class="input mt-1.5 h-12 text-sm font-semibold">
                                    <option value="">{{ __('hardcoded_booking.contact.form.subject_placeholder') }}</option>
                                    <option value="{{ __('hardcoded_booking.contact.subject_tour') }}" @selected(old('subject') === __('hardcoded_booking.contact.subject_tour'))>{{ __('hardcoded_booking.contact.subject_tour_label') }}</option>
                                    <option value="{{ __('hardcoded_booking.contact.subject_hotel') }}" @selected(old('subject') === __('hardcoded_booking.contact.subject_hotel'))>{{ __('hardcoded_booking.contact.subject_hotel_label') }}</option>
                                    <option value="{{ __('hardcoded_booking.contact.subject_flight') }}" @selected(old('subject') === __('hardcoded_booking.contact.subject_flight'))>{{ __('hardcoded_booking.contact.subject_flight_label') }}</option>
                                    <option value="{{ __('hardcoded_booking.contact.subject_jet') }}" @selected(old('subject') === __('hardcoded_booking.contact.subject_jet'))>{{ __('hardcoded_booking.contact.subject_jet_label') }}</option>
                                    <option value="{{ __('hardcoded_booking.contact.subject_visa') }}" @selected(old('subject') === __('hardcoded_booking.contact.subject_visa'))>{{ __('hardcoded_booking.contact.subject_visa_label') }}</option>
                                    <option value="{{ __('hardcoded_booking.contact.subject_general') }}" @selected(old('subject') === __('hardcoded_booking.contact.subject_general'))>{{ __('hardcoded_booking.contact.subject_general_label') }}</option>
                                </select>
                                @error('subject')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        {{-- Message Body --}}
                        <div>
                            <label class="control-label text-xs font-bold text-heading flex items-center gap-1.5" for="message">
                                <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
                                <span>{{ __('hardcoded_booking.contact.form.message') }}</span>
                            </label>
                            <textarea id="message" name="message" rows="5" required
                                      class="input mt-1.5 text-sm font-normal leading-relaxed"
                                      placeholder="{{ __('hardcoded_booking.contact.form.message_placeholder') }}">{{ old('message') }}</textarea>
                            @error('message')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                        </div>

                        {{-- Privacy Consent Checkbox --}}
                        <div class="flex items-start gap-3 pt-2">
                            <input id="consent" name="consent" type="checkbox" value="1" required @checked(old('consent'))
                                   class="size-4.5 mt-0.5 rounded border-border-card text-accent focus:ring-accent cursor-pointer">
                            <label for="consent" class="text-xs text-muted leading-relaxed cursor-pointer select-none">
                                {{ __('hardcoded_booking.contact.form.consent') }}
                            </label>
                        </div>
                        @error('consent')<p class="field-error" role="alert">{{ $message }}</p>@enderror

                        {{-- Submit Button & Guarantee --}}
                        <div class="pt-4 border-t border-border-subtle flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <button class="btn-primary h-12 px-8 text-sm font-bold shadow-lg shadow-accent/25 hover:shadow-accent/40"
                                    type="submit"
                                    x-bind:disabled="sending">
                                <span x-show="! sending">{{ __('hardcoded_booking.contact.form.submit') }}</span>
                                <span x-show="sending" x-cloak>{{ __('hardcoded_booking.contact.form.sending') }}</span>
                                <span class="flip-icon" aria-hidden="true">&rarr;</span>
                            </button>

                            <div class="flex items-center gap-2 text-[11px] text-muted font-medium">
                                <svg class="size-3.5 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                <span>{{ __('hardcoded_booking.contact.form.secure_note') }}</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Concierge Sidebar & Direct Info (4 cols) --}}
            <aside class="space-y-6 lg:col-span-4 lg:sticky sticky-below-header">
                {{-- Quick Reassurance Card --}}
                <div class="rounded-3xl border border-border-card bg-surface p-6 sm:p-7 shadow-xl">
                    <h3 class="font-display text-base font-bold text-heading flex items-center gap-2 pb-4 border-b border-border-subtle">
                        <span class="text-accent">✦</span>
                        <span>{{ __('hardcoded_booking.contact.promises.title') }}</span>
                    </h3>

                    <ul class="mt-5 space-y-4 text-xs leading-relaxed">
                        <li class="flex items-start gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-lg bg-accent/15 text-accent font-bold text-[11px]">1</span>
                            <div>
                                <p class="font-bold text-heading">{{ __('hardcoded_booking.contact.promises.response_title') }}</p>
                                <p class="text-muted mt-0.5">{{ __('hardcoded_booking.contact.promises.response_copy') }}</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-lg bg-accent/15 text-accent font-bold text-[11px]">2</span>
                            <div>
                                <p class="font-bold text-heading">{{ __('hardcoded_booking.contact.promises.pricing_title') }}</p>
                                <p class="text-muted mt-0.5">{{ __('hardcoded_booking.contact.promises.pricing_copy') }}</p>
                            </div>
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="flex size-6 shrink-0 items-center justify-center rounded-lg bg-accent/15 text-accent font-bold text-[11px]">3</span>
                            <div>
                                <p class="font-bold text-heading">{{ __('hardcoded_booking.contact.promises.advisor_title') }}</p>
                                <p class="text-muted mt-0.5">{{ __('hardcoded_booking.contact.promises.advisor_copy') }}</p>
                            </div>
                        </li>
                    </ul>

                    {{-- Direct Booking Wizard Shortcut --}}
                    <div class="mt-6 pt-5 border-t border-border-subtle">
                        <div class="rounded-2xl bg-surface-elevated border border-border-subtle p-4 text-center">
                            <p class="text-xs font-bold text-heading">{{ __('hardcoded_booking.contact.shortcut.title') }}</p>
                            <p class="text-[11px] text-muted mt-1">{{ __('hardcoded_booking.contact.shortcut.copy') }}</p>
                            <div class="mt-3 flex flex-col gap-2">
                                @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                                    <a href="{{ route('booking.create') }}" class="btn-primary !py-2 text-xs font-bold text-center">
                                        {{ __('hardcoded_booking.contact.shortcut.new_booking') }}
                                    </a>
                                @endif
                                @if (\Illuminate\Support\Facades\Route::has('track.create'))
                                    <a href="{{ route('track.create') }}" class="btn border border-border-card bg-surface !py-2 text-xs font-bold text-heading hover:border-accent hover:text-accent transition-all text-center">
                                        {{ __('hardcoded_booking.contact.shortcut.track') }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Working Hours & Global Desk Badge --}}
                <div class="rounded-2xl border border-border-card bg-surface p-5 shadow-sm text-center">
                    <div class="flex items-center justify-center gap-2 text-xs font-bold text-heading">
                        <span class="size-2 rounded-full bg-accent animate-ping"></span>
                        <span>{{ __('hardcoded_booking.contact.desk.title') }}</span>
                    </div>
                    <p class="text-xs text-muted mt-1.5">{{ __('hardcoded_booking.contact.desk.copy') }}</p>
                    <p class="font-mono text-xs font-bold text-accent mt-2" dir="ltr">{{ $phoneDisplay }}</p>
                </div>
            </aside>
        </div>
    </div>
@endsection
