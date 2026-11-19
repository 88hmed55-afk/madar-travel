@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.branches.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.branches.title')"
                       actionRoute="admin.branches.create"
                       :actionLabel="__('messages.admin.form.create') . ' →'" />

    @if ($branches->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.name') }}</th>
                        <th>{{ __('messages.admin.branches.code') }}</th>
                        <th>{{ __('messages.common.currency') }}</th>
                        <th>{{ __('messages.admin.settings.timezone') }}</th>
                        <th>{{ __('messages.admin.settings.locale') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($branches as $branch)
                        <tr>
                            <td class="font-semibold text-primary">{{ $branch->name }}</td>
                            <td class="font-mono text-xs text-primary" dir="ltr">{{ $branch->code }}</td>
                            <td>{{ data_get($branch, 'baseCurrency.code', __('messages.common.not_available')) }}</td>
                            <td dir="ltr">{{ $branch->timezone }}</td>
                            <td>{{ $branch->locale }}</td>
                            <td>
                                @if ($branch->is_active)
                                    <span class="pill-success">{{ __('messages.common.active') }}</span>
                                @else
                                    <span class="pill-neutral">{{ __('messages.common.inactive') }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a class="btn-ghost btn-sm" href="{{ route('admin.branches.edit', $branch) }}">{{ __('messages.common.edit') }}</a>
                                    <x-confirm-modal :id="'delete-branch-'.$branch->id"
                                                     :title="__('messages.common.delete')"
                                                     :message="__('messages.admin.branches.delete_confirm')"
                                                     :action="route('admin.branches.destroy', $branch)"
                                                     :method="'DELETE'"
                                                     :label="__('messages.common.delete')"
                                                     :confirmLabel="__('messages.common.delete')"
                                                     class="btn-quiet btn-sm" />
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$branches" />
    @endif
@endsection
