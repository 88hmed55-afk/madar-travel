@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.roles.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.roles.title')" />

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="card-pad lg:col-span-1">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.roles.create') }}</h2>
            <form method="POST" action="{{ route('admin.roles.store') }}" class="mt-5 space-y-4">
                @csrf
                <x-field name="name" :label="__('messages.common.name')" :value="old('name')" required />

                <div>
                    <p class="label">{{ __('messages.admin.roles.permissions') }}</p>
                    <div class="mt-2 max-h-72 space-y-2 overflow-y-auto rounded-sm border border-sand p-3">
                        @foreach ($permissions as $permissionName)
                            <label class="flex items-center gap-2 text-sm text-muted">
                                <input type="checkbox" name="permissions[]" value="{{ $permissionName }}" class="size-4 rounded border-sand text-forest focus:ring-teal" @checked(in_array($permissionName, old('permissions', []), true))>
                                <span dir="ltr">{{ $permissionName }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button class="btn-primary" type="submit">{{ __('messages.common.create') }}</button>
            </form>
        </section>

        <section class="card-pad lg:col-span-2">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.roles.title') }}</h2>
            @if ($roles->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <div class="mt-5 space-y-6">
                    @foreach ($roles as $role)
                        <article class="rounded-sm border border-sand p-4">
                            <div class="flex flex-wrap items-center justify-between gap-3">
                                <h3 class="font-bold text-primary">{{ $role->name }}</h3>
                                @if (! in_array($role->name, ['Super Admin', 'Customer'], true))
                                    <x-confirm-modal :id="'delete-role-'.$role->id"
                                                     :title="__('messages.common.delete')"
                                                     :message="__('messages.admin.roles.delete_confirm')"
                                                     :action="route('admin.roles.destroy', $role)"
                                                     :method="'DELETE'"
                                                     :label="__('messages.common.delete')"
                                                     :confirmLabel="__('messages.common.delete')"
                                                     class="btn-quiet btn-sm" />
                                @endif
                            </div>

                            <form method="POST" action="{{ route('admin.roles.update', $role) }}" class="mt-4">
                                @csrf
                                @method('PATCH')
                                <div class="grid gap-2 sm:grid-cols-2">
                                    @foreach ($permissions as $permissionName)
                                        <label class="flex items-center gap-2 text-sm text-muted">
                                            <input type="checkbox" name="permissions[]" value="{{ $permissionName }}" class="size-4 rounded border-sand text-forest focus:ring-teal" @checked($role->permissions->pluck('name')->contains($permissionName))>
                                            <span dir="ltr">{{ $permissionName }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @if ($role->name !== 'Super Admin')
                                    <button class="btn-ghost btn-sm mt-4" type="submit">{{ __('messages.common.save') }}</button>
                                @endif
                            </form>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
