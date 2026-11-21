@extends('layouts.app')

@section('title', __('messages.packages.index.title'))

@section('content')
    @include('components.helpers')

    <div class="container-madar py-10 sm:py-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.packages.index.title')"
                       :subtitle="__('messages.packages.index.intro')"
                       :eyebrow="__('messages.nav.packages')"
                       image="hero-cta" />

        {{-- Intelligent Filter Pod --}}
        <div class="card p-6 sm:p-8 mb-10 border border-border-card bg-surface shadow-md">
            <div class="flex items-center justify-between border-b border-border-subtle pb-4 mb-6">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex size-8 items-center justify-center rounded-lg bg-accent/15 text-accent font-bold">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </span>
                    <h2 class="font-display text-lg font-bold text-heading">{{ __('messages.packages.refine_eyebrow') }}</h2>
                </div>
                <span class="text-xs font-semibold text-accent">
                    {{ __('messages.packages.showing', ['total' => $packages->total()]) }}
                </span>
            </div>

            <form method="GET" action="{{ route('packages.index') }}" role="search">
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div class="lg:col-span-2">
                        <label class="control-label" for="pkg-q">{{ __('messages.common.search') }}</label>
                        <input id="pkg-q" type="search" name="q" value="{{ data_get($filters ?? [], 'q') }}"
                               placeholder="{{ __('messages.search.placeholder.destination') }}" class="input">
                    </div>
                    <div>
                        <label class="control-label" for="pkg-destination">{{ __('messages.packages.filter.destination') }}</label>
                        <select id="pkg-destination" name="destination" class="input">
                            <option value="">{{ __('messages.common.all') }}</option>
                            @foreach (($destinations ?? collect()) as $option)
                                <option value="{{ $option->id }}" @selected((string) data_get($filters ?? [], 'destination') === (string) $option->id)>{{ madar_field($option, 'title') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="control-label" for="pkg-duration">{{ __('messages.packages.filter.duration') }}</label>
                        <select id="pkg-duration" name="duration" class="input">
                            <option value="">{{ __('messages.packages.any_duration') }}</option>
                            @foreach (($durations ?? []) as $optionValue => $optionLabel)
                                @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                                <option value="{{ $optionValue }}" @selected((string) data_get($filters ?? [], 'duration') === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="control-label" for="pkg-price-min">{{ __('messages.packages.filter.price_min') }}</label>
                        <input id="pkg-price-min" type="number" name="price_min" min="0" step="0.01" value="{{ data_get($filters ?? [], 'price_min') }}" class="input" placeholder="0">
                    </div>
                    <div>
                        <label class="control-label" for="pkg-price-max">{{ __('messages.packages.filter.price_max') }}</label>
                        <input id="pkg-price-max" type="number" name="price_max" min="0" step="0.01" value="{{ data_get($filters ?? [], 'price_max') }}" class="input" placeholder="{{ __('messages.packages.filter.budget_max') }}">
                    </div>
                    <div>
                        <label class="control-label" for="pkg-sort">{{ __('messages.packages.sort') }}</label>
                        <select id="pkg-sort" name="sort" class="input">
                            <option value="newest" @selected(data_get($filters ?? [], 'sort') === 'newest')>{{ __('messages.packages.sort.newest') }}</option>
                            <option value="price_asc" @selected(data_get($filters ?? [], 'sort') === 'price_asc')>{{ __('messages.packages.sort.price_asc') }}</option>
                            <option value="price_desc" @selected(data_get($filters ?? [], 'sort') === 'price_desc')>{{ __('messages.packages.sort.price_desc') }}</option>
                        </select>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 sm:col-span-2 lg:col-span-4 pt-2">
                        <button type="submit" class="btn-primary">
                            <span>{{ __('messages.common.apply') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </button>
                        <a href="{{ route('packages.index') }}" class="btn-ghost">{{ __('messages.common.clear_filters') }}</a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Packages Grid --}}
        @if ($packages->count() > 0)
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($packages as $package)
                    <x-package-card :package="$package" />
                @endforeach
            </div>

            <div class="mt-12">
                <x-pagination :paginator="$packages" />
            </div>
        @else
            <x-empty-state :message="__('messages.packages.empty')" />
        @endif
    </div>
@endsection
