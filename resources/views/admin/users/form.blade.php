@extends('layouts.admin')

@include('components.helpers')

@section('title', $user ? __('messages.admin.form.edit') : __('messages.admin.form.create'))

@section('content')
    @php
        $selectedRoles = old('roles', $user?->roles->pluck('name')->all() ?? []);
    @endphp

    <x-section-heading :title="$user ? __('messages.admin.form.edit') : __('messages.admin.form.create')" />

    <form method="POST" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" class="card-pad max-w-4xl space-y-6">
        @csrf
        @if ($user)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="name" :label="__('messages.common.name')" :value="old('name', $user?->name)" required />
            <x-field name="email" type="email" :label="__('messages.common.email')" :value="old('email', $user?->email)" required />
            <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone', $user?->phone)" />
            <x-field name="password" type="password" :label="__('messages.auth.password')" :placeholder="$user ? __('messages.admin.users.password_placeholder') : null" :required="! $user" />
            <x-field name="branch_id" type="select" :label="__('messages.common.branch')" :value="old('branch_id', $user?->branch_id)" :options="$branches->all()" />
            <x-field name="status" type="select" :label="__('messages.common.status')" :value="old('status', $user?->status ?? 'active')" :options="[
                'active' => 'active', 'inactive' => 'inactive', 'suspended' => 'suspended',
            ]" required />
            <x-field name="preferred_locale" type="select" :label="__('messages.admin.users.locale')" :value="old('preferred_locale', $user?->preferred_locale ?? app()->getLocale())" :options="[
                'ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en'),
            ]" required />
            <x-field name="timezone" :label="__('messages.admin.settings.timezone')" :value="old('timezone', $user?->timezone ?? config('madar.timezone'))" />
        </div>

        <div>
            <label class="label" for="field-roles">{{ __('messages.admin.roles.title') }}</label>
            <select id="field-roles" name="roles[]" multiple required class="input" size="8">
                @foreach ($roles as $roleName)
                    <option value="{{ $roleName }}" @selected(in_array($roleName, $selectedRoles, true))>{{ $roleName }}</option>
                @endforeach
            </select>
            <p class="help-text">{{ __('messages.admin.users.roles_help') }}</p>
            @error('roles')
                <p class="field-error" role="alert">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-wrap gap-2">
            <button class="btn-primary" type="submit">{{ __('messages.common.save') }}</button>
            <a class="btn-ghost" href="{{ route('admin.users.index') }}">{{ __('messages.common.cancel') }}</a>
        </div>
    </form>
@endsection
