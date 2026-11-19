@extends('layouts.admin')

@include('components.helpers')

@section('title', $title)

@section('content')
    @php
        $labelMap = [
            'id' => __('messages.common.id'), 'code' => __('messages.common.code'), 'name' => __('messages.common.name'),
            'slug' => __('messages.common.slug'), 'status' => __('messages.common.status'), 'category' => __('messages.common.category'),
            'sort_order' => __('messages.common.order'), 'created_at' => __('messages.common.date'),
            'starts_at' => __('messages.common.date'), 'is_active' => __('messages.common.active'),
            'is_featured' => __('messages.common.featured'), 'sale_open' => __('messages.common.active'),
            'package_id' => __('messages.common.package'), 'decimal_places' => __('messages.common.decimals'),
        ];
        $formatValue = function ($record, string $key) {
            $value = data_get($record, $key);
            if (is_bool($value)) {
                return $value ? __('messages.common.yes') : __('messages.common.no');
            }
            if ($value instanceof \Illuminate\Support\Carbon) {
                return madar_date_label($value);
            }
            if (is_array($value)) {
                return implode(', ', array_map('strval', $value));
            }

            return is_scalar($value) && (string) $value !== '' ? (string) $value : __('messages.common.not_available');
        };
    @endphp

    <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">{{ __('messages.nav.admin') }}</p>
            <h1 class="mt-2 text-2xl font-bold text-primary">{{ $title }}</h1>
        </div>
        @if (\Illuminate\Support\Facades\Route::has($route.'.create'))
            <a href="{{ route($route.'.create') }}" class="btn-primary btn-sm">
                {{ __('messages.admin.form.create') }} <span aria-hidden="true">&rarr;</span>
            </a>
        @endif
    </div>

    @if (! empty($filters))
        <form method="GET" action="{{ route($route.'.index') }}" class="card-pad mb-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($filters as $field => $options)
                    <x-field :name="$field" type="select" :label="$labelMap[$field] ?? ucfirst(str_replace('_', ' ', $field))" :value="request($field)" :options="$options" />
                @endforeach
            </div>
            <div class="mt-5 flex flex-wrap gap-2">
                <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
                <a class="btn-ghost btn-sm" href="{{ route($route.'.index') }}">{{ __('messages.common.clear_filters') }}</a>
            </div>
        </form>
    @endif

    @if ($records->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap reveal">
            <table class="table-madar">
                <thead>
                    <tr>
                        @foreach ($columns as $key => $label)
                            <th>{{ $labelMap[$key] ?? $label }}</th>
                        @endforeach
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($records as $record)
                        <tr>
                            @foreach ($columns as $key => $label)
                                <td>{{ $formatValue($record, (string) $key) }}</td>
                            @endforeach
                            <td class="text-end">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a class="btn-ghost btn-sm" href="{{ route($route.'.edit', $record) }}">{{ __('messages.common.edit') }}</a>
                                    @if ($allowDelete)
                                        <x-confirm-modal :id="'delete-'.$route.'-'.$record->id"
                                                         :title="__('messages.common.delete')"
                                                         :message="__('messages.admin.form.delete_confirm')"
                                                         :action="route($route.'.destroy', $record)"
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
        <x-pagination :paginator="$records" />
    @endif
@endsection
