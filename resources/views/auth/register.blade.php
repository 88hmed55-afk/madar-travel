@extends('layouts.app')

@section('title', __('messages.auth.register.title'))

@section('content')
    <x-auth-shell :title="__('messages.auth.register.title')"
                  :intro="__('messages.auth.register.intro')"
                  :eyebrow="__('messages.nav.register')"
                  image="destination-santorini">
        <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
            @csrf
            <x-field name="name" :label="__('messages.auth.name')" :value="old('name')" required />
            <x-field name="email" type="email" :label="__('messages.auth.email')" :value="old('email')" required />
            <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone')" />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-field name="password" type="password" :label="__('messages.auth.password')" required />
                <x-field name="password_confirmation" type="password" :label="__('messages.auth.password_confirmation')" required />
            </div>
            <x-field name="consent" type="checkbox" :label="__('messages.booking.consent_privacy')" :value="old('consent')" required />
            <button class="btn-primary w-full" type="submit">
                {{ __('messages.auth.register.button') }}
                <span class="flip-icon" aria-hidden="true">&rarr;</span>
            </button>
        </form>

        @if (\Illuminate\Support\Facades\Route::has('login'))
            <p class="mt-6 border-t border-sand pt-5 text-center text-sm text-muted">
                {{ __('messages.auth.have_account') }}
                <a class="link" href="{{ route('login') }}">{{ __('messages.nav.login') }}</a>
            </p>
        @endif
    </x-auth-shell>
@endsection
