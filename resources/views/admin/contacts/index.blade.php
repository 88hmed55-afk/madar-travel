@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.contacts.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.contacts.title')" />

    <form method="GET" action="{{ route('admin.contacts.index') }}" class="card-pad mb-6">
        <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
            'new' => 'new', 'in_progress' => 'in_progress', 'resolved' => 'resolved', 'archived' => 'archived',
        ]" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.contacts.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    @if ($messages->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.subject') }}</th>
                        <th>{{ __('messages.common.name') }}</th>
                        <th>{{ __('messages.common.email') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($messages as $message)
                        <tr>
                            <td class="font-semibold text-primary">{{ $message->subject }}</td>
                            <td>{{ $message->name }}</td>
                            <td dir="ltr">{{ $message->email }}</td>
                            <td><x-status-pill :status="$message->status" /></td>
                            <td>{{ madar_date_label($message->created_at) }}</td>
                            <td class="text-end"><a class="btn-ghost btn-sm" href="{{ route('admin.contacts.show', $message) }}">{{ __('messages.common.view_details') }}</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$messages" />
    @endif
@endsection
