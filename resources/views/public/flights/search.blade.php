@extends('layouts.app')

@section('title', __('messages.flights.search.title'))

@section('content')
    @php
        $old = function (string $key, $default = '') use ($request) {
            if ($request instanceof \Illuminate\Http\Request) {
                return $request->old($key, $default);
            }
            if (is_array($request)) {
                return data_get($request, $key, $default);
            }

            return $default;
        };
        $airports = is_iterable($airports ?? []) ? collect($airports) : collect();
    @endphp

    <div class="container-madar max-w-5xl py-10 sm:py-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.flights.search.title')"
                       :subtitle="__('messages.flights.search.intro')"
                       :eyebrow="__('messages.flights.search.eyebrow')"
                       image="flight-takeoff" />

        @if (! ($providerEnabled ?? false))
            <div class="mb-6">
                <x-alert tone="warning" :title="__('messages.common.request_quote')">{{ __('messages.flights.manual_notice') }}</x-alert>
            </div>
        @endif

        <div class="card p-7 sm:p-10 border border-border-card bg-surface shadow-md">
            <div class="flex items-center gap-3 pb-5 mb-6 border-b border-border-subtle">
                <span class="inline-flex size-9 items-center justify-center rounded-xl bg-accent/15 text-accent font-bold">
                    ✈
                </span>
                <div>
                    <h2 class="font-display text-xl font-bold text-heading">{{ __('messages.flights.search.portal_title') }}</h2>
                    <p class="text-xs text-muted">{{ __('messages.flights.search.portal_subtitle') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('flights.results') }}" x-data="{ tripType: {{ \Illuminate\Support\Js::from($old('trip_type', 'one_way')) }} }">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    <div>
                        <label class="control-label" for="flight-trip-type">{{ __('messages.search.trip_type') }}</label>
                        <select id="flight-trip-type" name="trip_type" x-model="tripType" class="input">
                            <option value="one_way">{{ __('messages.search.one_way') }}</option>
                            <option value="round_trip">{{ __('messages.search.round_trip') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="control-label" for="flight-cabin">{{ __('messages.search.cabin') }}</label>
                        <select id="flight-cabin" name="cabin" class="input">
                            @foreach (['economy', 'premium', 'business', 'first'] as $cabin)
                                <option value="{{ $cabin }}" @selected($old('cabin', 'economy') === $cabin)>{{ __('messages.search.cabin.'.$cabin) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="control-label" for="flight-origin">{{ __('messages.search.origin') }}</label>
                        <input id="flight-origin" type="text" name="origin" value="{{ $old('origin') }}" required class="input"
                               placeholder="{{ __('messages.search.placeholder.airport') }}"
                               @if ($airports->isNotEmpty()) list="airport-options" @endif>
                        @error('origin')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="control-label" for="flight-destination">{{ __('messages.common.destination') }}</label>
                        <input id="flight-destination" type="text" name="destination" value="{{ $old('destination') }}" required class="input"
                               placeholder="{{ __('messages.search.placeholder.airport') }}"
                               @if ($airports->isNotEmpty()) list="airport-options" @endif>
                        @error('destination')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    @if ($airports->isNotEmpty())
                        <datalist id="airport-options">
                            @foreach ($airports as $optionValue => $optionLabel)
                                @php $optionValue = is_int($optionValue) ? $optionLabel : $optionValue; @endphp
                                <option value="{{ $optionValue }}">{{ $optionLabel }}</option>
                            @endforeach
                        </datalist>
                    @endif

                    <div>
                        <label class="control-label" for="flight-departure">{{ __('messages.search.departure_date') }}</label>
                        <input id="flight-departure" type="date" name="departure_date" value="{{ $old('departure_date') }}" required class="input">
                        @error('departure_date')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <div x-cloak x-show="tripType === 'round_trip'">
                        <label class="control-label" for="flight-return">{{ __('messages.search.return_date') }}</label>
                        <input id="flight-return" type="date" name="return_date" value="{{ $old('return_date') }}" class="input">
                        @error('return_date')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-4">
                        <p class="control-label mb-2">{{ __('messages.search.passengers') }}</p>
                        <div class="grid gap-3 sm:grid-cols-3">
                            <x-field name="passenger_mix[adults]" type="number" :label="__('messages.common.adults')" :value="$old('passenger_mix.adults', 1)" min="1" required />
                            <x-field name="passenger_mix[children]" type="number" :label="__('messages.common.children')" :value="$old('passenger_mix.children', 0)" min="0" />
                            <x-field name="passenger_mix[infants]" type="number" :label="__('messages.common.infants')" :value="$old('passenger_mix.infants', 0)" min="0" />
                        </div>
                    </div>
                </div>

                <div class="mt-8 pt-5 border-t border-border-subtle flex flex-wrap items-center gap-4">
                    <button type="submit" class="btn-primary">
                        <span>{{ __('messages.search.button') }}</span>
                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </button>
                    @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                        <a class="btn-ghost" href="{{ route('booking.create', ['service_type' => 'flight']) }}">{{ __('messages.common.request_quote') }}</a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
