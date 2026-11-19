@extends('layouts.admin')

@include('components.helpers')

@section('title', $branch ? __('messages.admin.form.edit') : __('messages.admin.form.create'))

@section('content')
    <x-section-heading :title="$branch ? __('messages.admin.form.edit') : __('messages.admin.form.create')" />

    <form method="POST" action="{{ $branch ? route('admin.branches.update', $branch) : route('admin.branches.store') }}" class="card-pad max-w-3xl space-y-6">
        @csrf
        @if ($branch)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2">
            <x-field name="name" :label="__('messages.common.name')" :value="old('name', $branch?->name)" required />
            <x-field name="name_ar" :label="__('messages.admin.branches.name_ar')" :value="old('name_ar', $branch?->name_ar)" />
            <x-field name="code" :label="__('messages.admin.branches.code')" :value="old('code', $branch?->code)" required />
            <x-field name="base_currency_id" type="select" :label="__('messages.common.currency')" :value="old('base_currency_id', $branch?->base_currency_id)" :options="$currencies->all()" />
            <x-field name="timezone" :label="__('messages.admin.settings.timezone')" :value="old('timezone', $branch?->timezone ?? config('madar.timezone'))" required />
            <x-field name="locale" type="select" :label="__('messages.admin.settings.locale')" :value="old('locale', $branch?->locale ?? app()->getLocale())" :options="[
                'ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en'),
            ]" required />
            <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone', $branch?->phone)" />
        </div>

        <x-field name="address" type="textarea" :label="__('messages.admin.settings.address')" :value="old('address', $branch?->address)" :rows="3" />
        <x-field name="is_active" type="checkbox" :label="__('messages.common.active')" :value="old('is_active', $branch?->is_active ?? true)" />

        <div class="flex flex-wrap gap-2">
            <button class="btn-primary" type="submit">{{ __('messages.common.save') }}</button>
            <a class="btn-ghost" href="{{ route('admin.branches.index') }}">{{ __('messages.common.cancel') }}</a>
        </div>
    </form>
@endsection
