@extends('layouts.app')

@section('title', __('messages.packages.index.title'))

@section('content')
    @include('components.helpers')

    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.packages.index.title')"
                       :subtitle="__('messages.packages.index.intro')"
                       :eyebrow="__('messages.nav.packages')"
                       image="package-beach-escape" />

        <form method="GET" action="{{ route('packages.index') }}" class="card-pad mb-8" role="search">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <label class="label" for="pkg-q">{{ __('messages.common.search') }}</label>
                    <input id="pkg-q" type="search" name="q" value="{{ data_get($filters ?? [], 'q') }}" placeholder="{{ __('messages.search.placeholder.destination') }}" class="input">
                </div>
                <div>
                    <label class="label" for="pkg-destination">{{ __('messages.packages.filter.destination') }}</label>
                    <select id="pkg-destination" name="destination" class="input">
                        <option value="">{{ __('messages.common.all') }}</option>
                        @foreach (($destinations ?? collect()) as $option)
                            <option value="{{ $option->id }}" @selected((string) data_get($filters ?? [], 'destination') === (string) $option->id)>{{ madar_field($option, 'title') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="pkg-duration">{{ __('messages.packages.filter.duration') }}</label>
                    <select id="pkg-duration" name="duration" class="input">
                        <option value="">{{ __('messages.packages.any_duration') }}</option>
                        @foreach (($durations ?? []) as $optionValue => $optionLabel)
                            @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                            <option value="{{ $optionValue }}" @selected((string) data_get($filters ?? [], 'duration') === (string) $optionValue)>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="pkg-price-min">{{ __('messages.packages.filter.price_min') }}</label>
                    <input id="pkg-price-min" type="number" name="price_min" min="0" step="0.01" value="{{ data_get($filters ?? [], 'price_min') }}" class="input">
                </div>
                <div>
                    <label class="label" for="pkg-price-max">{{ __('messages.packages.filter.price_max') }}</label>
                    <input id="pkg-price-max" type="number" name="price_max" min="0" step="0.01" value="{{ data_get($filters ?? [], 'price_max') }}" class="input">
                </div>
                <div>
                    <label class="label" for="pkg-sort">{{ __('messages.packages.sort') }}</label>
                    <select id="pkg-sort" name="sort" class="input">
                        <option value="newest" @selected(data_get($filters ?? [], 'sort') === 'newest')>{{ __('messages.packages.sort.newest') }}</option>
                        <option value="price_asc" @selected(data_get($filters ?? [], 'sort') === 'price_asc')>{{ __('messages.packages.sort.price_asc') }}</option>
                        <option value="price_desc" @selected(data_get($filters ?? [], 'sort') === 'price_desc')>{{ __('messages.packages.sort.price_desc') }}</option>
                    </select>
                </div>
                <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-4">
                    <button type="submit" class="btn-primary">{{ __('messages.common.apply') }}</button>
                    <a href="{{ route('packages.index') }}" class="btn-ghost">{{ __('messages.common.clear_filters') }}</a>
                </div>
            </div>
        </form>

        @forelse ($packages as $package)
            @if ($loop->first)<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@endif
            <x-package-card :package="$package" />
            @if ($loop->last)</div>@endif
            <x-pagination :paginator="$packages" />
        @empty
            <x-empty-state :message="__('messages.packages.empty')" />
        @endforelse
    </div>
@endsection
