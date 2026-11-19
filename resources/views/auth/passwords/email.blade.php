@extends('layouts.app')

@section('title', __('messages.auth.reset.title'))

@section('content')
    <x-auth-shell :title="__('messages.auth.reset.title')"
                  :intro="__('messages.auth.reset.intro')"
                  :eyebrow="__('messages.auth.forgot')"
                  image="destination-venice">
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <x-field name="email" type="email" :label="__('messages.auth.email')" :value="old('email')" required />
            <button class="btn-primary w-full" type="submit">{{ __('messages.auth.reset.send') }}</button>
        </form>

        @if (\Illuminate\Support\Facades\Route::has('login'))
            <p class="mt-6 border-t border-sand pt-5 text-center text-sm">
                <a class="link" href="{{ route('login') }}">{{ __('messages.nav.login') }}</a>
            </p>
        @endif
    </x-auth-shell>
@endsection
