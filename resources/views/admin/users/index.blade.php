@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.users.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.users.title')"
                       actionRoute="admin.users.create"
                       :actionLabel="__('messages.admin.form.create') . ' →'" />

    <form method="GET" action="{{ route('admin.users.index') }}" class="card-pad mb-6">
        <x-field name="q" :label="__('messages.common.search')" :value="data_get($filters, 'q')" :placeholder="__('messages.admin.users.search_placeholder')" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.users.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    @if ($users->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.name') }}</th>
                        <th>{{ __('messages.common.email') }}</th>
                        <th>{{ __('messages.admin.roles.title') }}</th>
                        <th>{{ __('messages.common.branch') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="font-semibold text-primary">{{ $user->name }}</td>
                            <td dir="ltr">{{ $user->email }}</td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($user->roles as $role)
                                        <span class="pill-neutral">{{ $role->name }}</span>
                                    @empty
                                        {{ __('messages.common.none') }}
                                    @endforelse
                                </div>
                            </td>
                            <td>{{ data_get($user, 'branch.name', __('messages.common.not_available')) }}</td>
                            <td><x-status-pill :status="$user->status" /></td>
                            <td>{{ madar_date_label($user->created_at) }}</td>
                            <td class="text-end">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a class="btn-ghost btn-sm" href="{{ route('admin.users.edit', $user) }}">{{ __('messages.common.edit') }}</a>
                                    @if (auth()->id() !== $user->id && ! $user->hasRole('Super Admin'))
                                        <x-confirm-modal :id="'delete-user-'.$user->id"
                                                         :title="__('messages.common.delete')"
                                                         :message="__('messages.admin.users.delete_confirm')"
                                                         :action="route('admin.users.destroy', $user)"
                                                         :method="'DELETE'"
                                                         :label="__('messages.common.delete')"
                                                         :confirmLabel="__('messages.common.delete')"
                                                         class="btn-quiet btn-sm" />
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$users" />
    @endif
@endsection
