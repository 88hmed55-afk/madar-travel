@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.notifications.create'))

@section('content')
    <x-section-heading :title="__('messages.admin.notifications.create')" />

    <form method="POST" action="{{ route('admin.notifications.store') }}" class="card-pad max-w-3xl space-y-6">
        @csrf
        <x-field name="role" type="select" :label="__('messages.admin.notifications.roles')" :value="old('role')" :options="$roles->all()" required />
        <x-field name="event_key" :label="__('messages.admin.notifications.event')" :value="old('event_key')" :placeholder="__('messages.admin.notifications.event_placeholder')" required />
        <x-field name="title" :label="__('messages.common.subject')" :value="old('title')" required />
        <x-field name="body" type="textarea" :label="__('messages.common.message')" :value="old('body')" :rows="5" />
        <x-field name="link" :label="__('messages.admin.notifications.link')" :value="old('link')" :placeholder="__('messages.admin.notifications.link_placeholder')" />

        <div class="flex flex-wrap gap-2">
            <button class="btn-primary" type="submit">{{ __('messages.common.send') }}</button>
            <a class="btn-ghost" href="{{ route('admin.notifications.index') }}">{{ __('messages.common.cancel') }}</a>
        </div>
    </form>
@endsection
