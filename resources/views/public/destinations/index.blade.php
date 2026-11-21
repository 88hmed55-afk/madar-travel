@extends('layouts.app')

@section('title', __('messages.destinations.index.title'))

@section('content')
    @include('components.helpers')

    <div class="container-madar py-10 sm:py-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.destinations.index.title')"
                       :subtitle="__('messages.destinations.index.intro')"
                       :eyebrow="__('messages.nav.destinations')"
                       image="destination-sanaa" />

        {{-- Intelligent Filter Pod --}}
        <div class="card p-6 sm:p-8 mb-10 border border-border-card bg-surface shadow-md">
            <div class="flex items-center justify-between border-b border-border-subtle pb-4 mb-6">
                <div class="flex items-center gap-2.5">
                    <span class="inline-flex size-8 items-center justify-center rounded-lg bg-accent/15 text-accent font-bold">
                        <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
                    </span>
                    <h2 class="font-display text-lg font-bold text-heading">{{ __('messages.destinations.refine_eyebrow') }}</h2>
                </div>
                <span class="text-xs font-semibold text-accent">
                    {{ __('messages.destinations.showing', ['total' => $destinations->total()]) }}
                </span>
            </div>

            <form method="GET" action="{{ route('destinations.index') }}" role="search">
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-5">
                    <div class="lg:col-span-2">
                        <label class="control-label" for="dest-q">{{ __('messages.common.search') }}</label>
                        <input id="dest-q" type="search" name="q" value="{{ data_get($filters ?? [], 'q') }}"
                               placeholder="{{ __('messages.search.placeholder.destination') }}" class="input">
                    </div>
                    <div>
                        <label class="control-label" for="dest-country">{{ __('messages.destinations.filter.country') }}</label>
                        <select id="dest-country" name="country" class="input">
                            <option value="">{{ __('messages.common.all') }}</option>
                            @foreach (($countries ?? collect()) as $country)
                                <option value="{{ $country->id }}" @selected((string) data_get($filters ?? [], 'country') === (string) $country->id)>{{ madar_field($country, 'name') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="control-label" for="dest-continent">{{ __('messages.destinations.filter.continent') }}</label>
                        <select id="dest-continent" name="continent" class="input">
                            <option value="">{{ __('messages.common.all') }}</option>
                            @foreach (($continents ?? []) as $optionValue => $optionLabel)
                                @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                                <option value="{{ $optionValue }}" @selected((string) data_get($filters ?? [], 'continent') === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="control-label" for="dest-season">{{ __('messages.destinations.filter.season') }}</label>
                        <select id="dest-season" name="season" class="input">
                            <option value="">{{ __('messages.common.all') }}</option>
                            @foreach (($seasons ?? []) as $optionValue => $optionLabel)
                                @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                                <option value="{{ $optionValue }}" @selected((string) data_get($filters ?? [], 'season') === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 sm:col-span-2 lg:col-span-5 pt-2">
                        <button type="submit" class="btn-primary">
                            <span>{{ __('messages.common.apply') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </button>
                        <a href="{{ route('destinations.index') }}" class="btn-ghost">{{ __('messages.common.clear_filters') }}</a>
                    </div>
                </div>
            </form>
        </div>

        {{-- Destination Cards Grid --}}
        @if ($destinations->count() > 0)
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($destinations as $destination)
                    <x-destination-card :destination="$destination" :count="$destination->packages_count ?? null" variant="feature" />
                @endforeach
            </div>

            <div class="mt-12">
                <x-pagination :paginator="$destinations" />
            </div>
        @else
            <x-empty-state :message="__('messages.destinations.empty')" />
        @endif
    </div>
@endsection
