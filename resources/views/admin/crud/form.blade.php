@extends('layouts.admin')

@include('components.helpers')

@section('title', $title)

@section('content')
    @php
        $labelMap = [
            'id' => __('messages.common.id'), 'code' => __('messages.common.code'), 'name' => __('messages.common.name'),
            'slug' => __('messages.common.slug'), 'status' => __('messages.common.status'), 'category' => __('messages.common.category'),
            'sort_order' => __('messages.common.order'), 'created_at' => __('messages.common.date'),
            'starts_at' => __('messages.common.date'), 'ends_at' => __('messages.common.date'),
            'timezone' => __('messages.admin.settings.timezone'), 'city_id' => __('messages.common.city'),
            'package_id' => __('messages.common.package'), 'branch_id' => __('messages.common.branch'),
            'currency_id' => __('messages.common.currency'), 'total_capacity' => __('messages.common.capacity'),
            'price' => __('messages.common.price'), 'is_active' => __('messages.common.active'),
            'is_featured' => __('messages.common.featured'), 'sale_open' => __('messages.common.active'),
            'decimal_places' => __('messages.common.decimals'), 'symbol' => __('messages.common.symbol'),
        ];
        $fieldValue = function (string $name, string $type) use ($record, $labelMap) {
            if ($type === 'file') {
                return null;
            }
            if (preg_match('/_(ar|en)$/', $name, $matches)) {
                return madar_field($record, preg_replace('/_(ar|en)$/', '', $name), $matches[1], '');
            }
            if ($record && $name === 'total_capacity') {
                return data_get($record, 'inventory.total_capacity');
            }
            if ($record && $name === 'price') {
                return data_get($record, 'prices.0.price');
            }
            if ($record && $name === 'currency_id') {
                return data_get($record, 'prices.0.currency_id');
            }
            if ($record && $name === 'password') {
                return null;
            }

            return data_get($record, $name);
        };
    @endphp

    <div class="mb-6">
        <p class="eyebrow">{{ __('messages.nav.admin') }}</p>
        <h1 class="mt-2 text-2xl font-bold text-primary">{{ $title }}</h1>
    </div>

    <form method="POST" action="{{ $record ? route($route.'.update', $record) : route($route.'.store') }}" class="card-pad max-w-5xl space-y-6 reveal">
        @csrf
        @if ($record)
            @method('PUT')
        @endif

        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($fields as $name => $field)
                <x-field :name="(string) $name"
                         :type="$field['type']"
                         :label="$labelMap[(string) $name] ?? $field['label']"
                         :value="old($name, $fieldValue((string) $name, $field['type']))"
                         :options="$field['options']"
                         :required="(bool) $field['required']" />
            @endforeach
        </div>

        <div class="flex flex-wrap gap-2 border-t border-sand pt-5">
            <button class="btn-primary" type="submit">{{ __('messages.common.save') }}</button>
            <a class="btn-ghost" href="{{ route($route.'.index') }}">{{ __('messages.common.cancel') }}</a>
        </div>
    </form>
@endsection
