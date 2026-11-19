@extends('layouts.app')

@section('title', __('messages.auth.login.title'))

@section('content')
    <x-auth-shell :title="__('messages.auth.login.title')"
                  :intro="__('messages.auth.login.intro')"
                  :eyebrow="__('messages.nav.login')"
                  image="hero-secondary">
        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf
            <x-field name="email" type="email" :label="__('messages.auth.email')" :value="old('email')" required />
            <x-field name="password" type="password" :label="__('messages.auth.password')" required />
            <div class="flex flex-wrap items-center justify-between gap-3">
                <x-field name="remember" type="checkbox" :label="__('messages.auth.remember')" :value="old('remember')" />
                @if (\Illuminate\Support\Facades\Route::has('password.request'))
                    <a class="link text-xs" href="{{ route('password.request') }}">{{ __('messages.auth.forgot') }}</a>
                @endif
            </div>
            <button class="btn-primary w-full" type="submit">
                {{ __('messages.auth.login.button') }}
                <span class="flip-icon" aria-hidden="true">&rarr;</span>
            </button>
        </form>

        @if (\Illuminate\Support\Facades\Route::has('register'))
            <p class="mt-6 border-t border-sand pt-5 text-center text-sm text-muted">
                {{ __('messages.auth.no_account') }}
                <a class="link" href="{{ route('register') }}">{{ __('messages.auth.register.button') }}</a>
            </p>
        @endif
    </x-auth-shell>
@endsection
