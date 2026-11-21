@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.contact.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.contact.title')"
                       :subtitle="__('messages.contact.intro')"
                       :eyebrow="__('messages.footer.stay_close')"
                       image="hero-secondary" />

        <div class="grid gap-10 lg:grid-cols-[1fr_22rem]">
            {{-- Contact Form --}}
            <div class="card p-7 sm:p-10 border border-border-card bg-surface shadow-md">
                <div class="flex items-center gap-3 pb-5 mb-6 border-b border-border-subtle">
                    <span class="inline-flex size-9 items-center justify-center rounded-xl bg-accent/15 text-accent font-bold">
                        ✉
                    </span>
                    <div>
                        <h2 class="font-display text-xl font-bold text-heading">{{ __('messages.contact.eyebrow') }}</h2>
                        <p class="text-xs text-muted">{{ __('messages.contact.lead') }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('contact.store') }}" class="space-y-6" x-data="{ sending: false }" x-on:submit="sending = true">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="name" :label="__('messages.common.name')" :value="old('name')" required autocomplete="name" />
                        <x-field name="email" type="email" :label="__('messages.common.email')" :value="old('email')" autocomplete="email" />
                        <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone')" autocomplete="tel" />
                        <x-field name="subject" :label="__('messages.common.subject')" :value="old('subject')" />
                    </div>
                    <x-field name="message" type="textarea" :label="__('messages.common.message')" :value="old('message')" :rows="6" required />
                    <x-field name="consent" type="checkbox" :label="__('messages.contact.consent')" :value="old('consent')" required />

                    <div class="pt-2">
                        <button class="btn-primary" type="submit" x-bind:disabled="sending">
                            <span x-show="! sending">{{ __('messages.contact.send') }}</span>
                            <span x-show="sending" x-cloak>{{ __('messages.common.loading') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Concierge Desk Information --}}
            <aside class="space-y-6">
                <div class="card p-6 sm:p-7 border border-border-card bg-surface shadow-md">
                    <h3 class="font-display text-base font-bold text-heading flex items-center gap-2 mb-4 pb-3 border-b border-border-subtle">
                        <span class="text-accent">✦</span>
                        <span>{{ __('messages.contact.channels') }}</span>
                    </h3>

                    <dl class="space-y-4 text-sm">
                        @if (data_get($settings, 'phone'))
                            <div>
                                <dt class="text-xs font-bold text-accent">{{ __('messages.common.phone') }}</dt>
                                <dd class="font-semibold text-heading mt-1" dir="ltr">{{ $settings->phone }}</dd>
                            </div>
                        @endif
                        @if (data_get($settings, 'email'))
                            <div>
                                <dt class="text-xs font-bold text-accent">{{ __('messages.common.email') }}</dt>
                                <dd class="font-semibold text-heading mt-1" dir="ltr">{{ $settings->email }}</dd>
                            </div>
                        @endif
                        @if (data_get($settings, 'address'))
                            <div>
                                <dt class="text-xs font-bold text-accent">{{ __('messages.contact.address') }}</dt>
                                <dd class="text-xs text-body mt-1 leading-relaxed">{{ $settings->address }}</dd>
                            </div>
                        @endif
                        @if (data_get($settings, 'working_hours'))
                            <div>
                                <dt class="text-xs font-bold text-accent">{{ __('messages.contact.hours') }}</dt>
                                <dd class="text-xs text-body mt-1 leading-relaxed">{{ is_array($settings->working_hours) ? implode(', ', $settings->working_hours) : $settings->working_hours }}</dd>
                            </div>
                        @endif
                    </dl>

                    <div class="mt-6 pt-5 border-t border-border-subtle">
                        <div class="rounded-xl bg-accent/10 border border-accent/20 p-3 text-center">
                            <p class="text-xs font-bold text-accent">{{ __('messages.contact.concierge_title') }}</p>
                            <p class="text-[11px] text-muted mt-1">{{ __('messages.contact.reply_note') }}</p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
