@extends('layouts.app')

@section('title', __('messages.auth.reset.title'))

@section('content')
    <x-auth-shell :title="__('messages.auth.reset.title')"
                  :intro="__('messages.auth.reset.intro')"
                  :eyebrow="__('messages.auth.reset.button')"
                  image="destination-venice">
        <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <x-field name="email" type="email" :label="__('messages.auth.email')" :value="old('email', $email ?? '')" required />
            <x-field name="password" type="password" :label="__('messages.auth.reset.new_password')" required />
            <x-field name="password_confirmation" type="password" :label="__('messages.auth.password_confirmation')" required />
            <button class="btn-primary w-full" type="submit">{{ __('messages.auth.reset.button') }}</button>
        </form>
    </x-auth-shell>
@endsection
