@extends('layouts.app')

@section('title', __('messages.destinations.index.title'))

@section('content')
    @include('components.helpers')

    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.destinations.index.title')"
                       :subtitle="__('messages.destinations.index.intro')"
                       :eyebrow="__('messages.nav.destinations')"
                       image="destination-sanaa" />

        <form method="GET" action="{{ route('destinations.index') }}" class="card-pad mb-8" role="search">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
                <div class="lg:col-span-2">
                    <label class="label" for="dest-q">{{ __('messages.common.search') }}</label>
                    <input id="dest-q" type="search" name="q" value="{{ data_get($filters ?? [], 'q') }}"
                           placeholder="{{ __('messages.search.placeholder.destination') }}" class="input">
                </div>
                <div>
                    <label class="label" for="dest-country">{{ __('messages.destinations.filter.country') }}</label>
                    <select id="dest-country" name="country" class="input">
                        <option value="">{{ __('messages.common.all') }}</option>
                        @foreach (($countries ?? collect()) as $country)
                            <option value="{{ $country->id }}" @selected((string) data_get($filters ?? [], 'country') === (string) $country->id)>{{ madar_field($country, 'name') }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="dest-continent">{{ __('messages.destinations.filter.continent') }}</label>
                    <select id="dest-continent" name="continent" class="input">
                        <option value="">{{ __('messages.common.all') }}</option>
                        @foreach (($continents ?? []) as $optionValue => $optionLabel)
                            @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                            <option value="{{ $optionValue }}" @selected((string) data_get($filters ?? [], 'continent') === (string) $optionValue)>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="dest-type">{{ __('messages.destinations.filter.type') }}</label>
                    <select id="dest-type" name="type" class="input">
                        <option value="">{{ __('messages.common.all') }}</option>
                        @foreach (($types ?? []) as $optionValue => $optionLabel)
                            @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                            <option value="{{ $optionValue }}" @selected((string) data_get($filters ?? [], 'type') === (string) $optionValue)>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="label" for="dest-season">{{ __('messages.destinations.filter.season') }}</label>
                    <select id="dest-season" name="season" class="input">
                        <option value="">{{ __('messages.common.all') }}</option>
                        @foreach (($seasons ?? []) as $optionValue => $optionLabel)
                            @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                            <option value="{{ $optionValue }}" @selected((string) data_get($filters ?? [], 'season') === (string) $optionValue)>{{ $optionLabel }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex flex-wrap gap-2 sm:col-span-2 lg:col-span-5">
                    <button type="submit" class="btn-primary">{{ __('messages.common.apply') }}</button>
                    <a href="{{ route('destinations.index') }}" class="btn-ghost">{{ __('messages.common.clear_filters') }}</a>
                </div>
            </div>
        </form>

        @forelse ($destinations as $destination)
            @if ($loop->first)<div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">@endif
            <x-destination-card :destination="$destination" :count="$destination->packages_count ?? null" />
            @if ($loop->last)</div>@endif
            <x-pagination :paginator="$destinations" />
        @empty
            <x-empty-state :message="__('messages.destinations.empty')" />
        @endforelse
    </div>
@endsection
