@extends('layouts.app')

@section('title', __('messages.track.create.title'))

@section('content')
    @php $reference = old('reference', $reference ?? ''); @endphp

    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.track.create.title')"
                       :subtitle="__('messages.track.create.intro')"
                       :eyebrow="__('messages.nav.track')" />

        {{-- REASSURANCE & LIVE BEACON CARD --}}
        <section class="mb-10 grid gap-6 rounded-3xl border border-[var(--border-card)] bg-[var(--surface)] p-6 sm:p-8 lg:grid-cols-12 lg:items-center shadow-lg" aria-label="Tracking Reassurance">
            <div class="lg:col-span-8">
                <div class="flex items-center gap-3">
                    <span class="relative flex size-3">
                        <span class="absolute inline-flex size-full animate-ping rounded-full bg-[var(--accent-gold)] opacity-75"></span>
                        <span class="relative inline-flex size-3 rounded-full bg-[var(--accent-gold)]"></span>
                    </span>
                    <span class="type-meta">{{ __('messages.brand.live_atelier') }}</span>
                </div>
                <h2 class="font-display text-2xl font-bold text-[var(--text-heading)] mt-2">{{ __('messages.track.create.intro') }}</h2>
                <p class="text-sm text-[var(--text-muted)] mt-2 leading-relaxed">
                    {{ __('messages.editorial.concierge.text') }}
                </p>
            </div>
            <div class="lg:col-span-4">
                <div class="frame aspect-[16/9] overflow-hidden rounded-2xl border border-[var(--border-subtle)] bg-sand">
                    <x-responsive-image image="flight-terminal" :alt="''" sizes="(max-width: 1024px) 100vw, 30vw" class="size-full object-cover" />
                </div>
            </div>
        </section>

        <div class="grid gap-8 lg:grid-cols-2">
            <section class="rounded-3xl border border-[var(--border-card)] bg-[var(--surface)] p-6 sm:p-8 shadow-md">
                <div class="flex items-center justify-between border-b border-[var(--border-subtle)] pb-4">
                    <h2 class="font-display text-lg font-bold text-[var(--text-heading)]">{{ __('messages.track.send_code') }}</h2>
                    <span class="font-mono text-xs font-bold text-[var(--accent-gold)]">STEP 01</span>
                </div>
                <form method="POST" action="{{ route('track.send') }}" class="mt-6 space-y-5">
                    @csrf
                    <x-field name="reference" :label="__('messages.track.reference')" :value="$reference" :placeholder="__('messages.track.reference')" required />
                    <x-field name="channel" type="select" :label="__('messages.track.channel')" :value="old('channel')" :options="[
                        'email' => __('messages.track.channel.email'),
                        'phone' => __('messages.track.channel.phone'),
                        'whatsapp' => __('messages.track.channel.whatsapp'),
                    ]" required />
                    <button class="btn-primary w-full" type="submit">{{ __('messages.track.send_code') }}</button>
                </form>

                @if (! empty($whatsappLink))
                    <div class="mt-6">
                        <x-alert tone="warning" :title="__('messages.track.channel.whatsapp')">
                            <p class="mb-3 text-sm">{{ __('messages.track.otp_whatsapp_link_notice') }}</p>
                            <a class="btn-tech inline-flex items-center gap-2" href="{{ $whatsappLink }}" target="_blank" rel="noopener">
                                {{ __('messages.track.otp_whatsapp_open') }}
                            </a>
                        </x-alert>
                    </div>
                @endif

                @if (! empty($devCode))
                    <div class="mt-6">
                        <x-alert tone="warning" :title="__('messages.track.dev_code')">
                            <span class="font-mono text-base font-bold tracking-widest text-[var(--text-heading)]" dir="ltr">{{ $devCode }}</span>
                        </x-alert>
                    </div>
                @endif
            </section>

            <section class="rounded-3xl border border-[var(--border-card)] bg-[var(--surface)] p-6 sm:p-8 shadow-md">
                <div class="flex items-center justify-between border-b border-[var(--border-subtle)] pb-4">
                    <h2 class="font-display text-lg font-bold text-[var(--text-heading)]">{{ __('messages.track.verify') }}</h2>
                    <span class="font-mono text-xs font-bold text-[var(--accent-gold)]">STEP 02</span>
                </div>
                <form method="POST" action="{{ route('track.verify') }}" class="mt-6 space-y-5">
                    @csrf
                    <x-field name="reference" :label="__('messages.track.reference')" :value="$reference" required />
                    <x-field name="code" :label="__('messages.track.otp')" :value="old('code')" :help="__('messages.track.verify')" required />
                    <button class="btn-tech w-full !py-3" type="submit">{{ __('messages.track.verify') }}</button>
                </form>
            </section>
        </div>
    </div>
@endsection
