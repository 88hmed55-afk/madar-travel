@extends('layouts.app')

@section('title', __('messages.auth.2fa.verify.title'))

@section('content')
    <x-auth-shell :title="__('messages.auth.2fa.verify.title')"
                  :intro="__('messages.auth.2fa.verify.intro')"
                  :eyebrow="__('messages.nav.account')"
                  image="hero-main">
        @if (! empty($currentCode))
            <div class="mb-5 rounded-sm border border-accent bg-surface p-4" role="status">
                <p class="text-sm font-semibold text-primary">{{ __('messages.auth.2fa.current_code') }}</p>
                <p class="mt-2 font-mono text-2xl font-bold tracking-[0.3em] text-accent" dir="ltr">{{ $currentCode }}</p>
                <p class="mt-2 text-xs muted">{{ __('messages.auth.2fa.current_code_hint') }}</p>
            </div>
        @endif

        <form method="POST" action="{{ route('2fa.verify.post') }}" class="space-y-5">
            @csrf
            <x-field name="code" :label="__('messages.auth.2fa.code')" :value="old('code')" required />
            <details class="rounded-sm border border-sand bg-canvas p-3">
                <summary class="cursor-pointer text-sm font-semibold text-primary">{{ __('messages.auth.2fa.recovery') }}</summary>
                <div class="mt-3">
                    <x-field name="recovery_code" :label="__('messages.auth.2fa.recovery')" :value="old('recovery_code')" />
                </div>
            </details>
            <button class="btn-primary w-full" type="submit">{{ __('messages.auth.2fa.verify.button') }}</button>
        </form>
    </x-auth-shell>
@endsection
