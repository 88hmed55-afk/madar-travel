@extends('layouts.app')

@section('title', __('messages.auth.2fa.setup.title'))

@section('content')
    <x-auth-shell :title="__('messages.auth.2fa.setup.title')"
                  :intro="__('messages.auth.2fa.setup.intro')"
                  :eyebrow="__('messages.nav.account')"
                  image="hero-main">
        @if (session('recoveryCodes'))
            <div class="mb-6 rounded-sm border border-brass/40 bg-brass/5 p-4">
                <h2 class="font-display text-base font-bold text-primary">{{ __('messages.auth.2fa.recovery') }}</h2>
                <x-alert tone="warning">{{ __('messages.auth.2fa.recovery_intro') }}</x-alert>
                <ul class="mt-4 grid gap-2 rounded-sm bg-surface p-4 font-mono text-sm text-primary sm:grid-cols-2" dir="ltr">
                    @foreach (session('recoveryCodes') as $code)
                        <li>{{ $code }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <div class="rounded-sm border border-sand bg-canvas p-4">
                <p class="text-xs font-semibold text-muted">{{ __('messages.auth.2fa.qr') }}</p>
                <div class="mt-3 flex aspect-square items-center justify-center rounded-sm bg-surface p-4">
                    <svg class="size-full max-h-56 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" aria-hidden="true">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/>
                        <rect x="6" y="6" width="1" height="1" fill="currentColor"/><rect x="10" y="6" width="1" height="1" fill="currentColor"/><rect x="17" y="6" width="1" height="1" fill="currentColor"/>
                        <rect x="6" y="10" width="1" height="1" fill="currentColor"/><rect x="17" y="10" width="1" height="1" fill="currentColor"/><rect x="6" y="17" width="1" height="1" fill="currentColor"/>
                        <rect x="10" y="17" width="1" height="1" fill="currentColor"/><rect x="17" y="17" width="1" height="1" fill="currentColor"/>
                    </svg>
                </div>
                <p class="help-text break-all" dir="ltr">{{ $qrUrl }}</p>
            </div>

            <div class="flex flex-col justify-center gap-3">
                <div x-data="copyable({{ \Illuminate\Support\Js::from($secret) }})">
                    <p class="text-xs font-semibold text-muted">{{ __('messages.auth.2fa.secret') }}</p>
                    <p class="mt-1 font-mono text-lg font-bold tracking-wider text-primary" dir="ltr">{{ $secret }}</p>
                    <button class="btn-ghost btn-sm mt-3" type="button" x-on:click="copy()">
                        <span x-show="! copied">{{ __('messages.common.copy') }}</span>
                        <span x-show="copied" x-cloak>{{ __('messages.common.copied') }}</span>
                    </button>
                </div>
                <p class="muted">{{ __('messages.auth.2fa.manual_entry') }}</p>
            </div>
        </div>

        <form method="POST" action="{{ route('2fa.enable') }}" class="mt-7 space-y-5 border-t border-sand pt-6">
            @csrf
            <x-field name="code" :label="__('messages.auth.2fa.code')" :value="old('code')" :help="__('messages.auth.2fa.verify.intro')" required />
            <button class="btn-primary" type="submit">{{ __('messages.auth.2fa.enable') }}</button>
        </form>
    </x-auth-shell>
@endsection
