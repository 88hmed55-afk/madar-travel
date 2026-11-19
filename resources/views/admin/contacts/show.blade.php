@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.contacts.title').' #'.$message->id)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.contacts.index') }}">{{ __('messages.admin.contacts.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">#{{ $message->id }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-primary">{{ $message->subject }}</h1>
                <p class="muted mt-1">{{ madar_date_label($message->created_at, true) }}</p>
            </div>
            <x-status-pill :status="$message->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-3">
            <div><dt class="text-xs text-muted">{{ __('messages.common.name') }}</dt><dd class="font-semibold text-primary">{{ $message->name }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.email') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $message->email }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.phone') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $message->phone ?? __('messages.common.not_available') }}</dd></div>
        </dl>

        <div class="mt-6 border-t border-sand pt-5">
            <p class="text-xs text-muted">{{ __('messages.common.message') }}</p>
            <p class="mt-2 whitespace-pre-line text-sm text-ink">{{ $message->message }}</p>
        </div>

        @can('manage.bookings')
            <form method="POST" action="{{ route('admin.contacts.update', $message) }}" class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2">
                @csrf
                @method('PATCH')
                <x-field name="status" type="select" :label="__('messages.admin.contacts.update_status')" :value="old('status', $message->status)" :options="[
                    'new' => 'new', 'in_progress' => 'in_progress', 'resolved' => 'resolved', 'archived' => 'archived',
                ]" required />
                <x-field name="assigned_to" type="number" :label="__('messages.admin.contacts.assign_to')" :value="old('assigned_to', $message->assigned_to)" :min="1" />
                <button class="btn-primary btn-sm sm:col-span-2" type="submit">{{ __('messages.common.save') }}</button>
            </form>
        @endcan
    </div>
@endsection
