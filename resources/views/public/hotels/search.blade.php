@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.hotels.search.title'))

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
    @endphp

    <div class="container-madar max-w-5xl py-10 sm:py-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.hotels.search.title')"
                       :subtitle="__('messages.hotels.search.intro')"
                       :eyebrow="__('messages.hotels.search.eyebrow')"
                       image="hotel-grand-lobby" />

        <div class="mb-6">
            <x-alert tone="warning">{{ __('messages.hotels.manual_notice') }}</x-alert>
        </div>

        <div class="card p-7 sm:p-10 border border-border-card bg-surface shadow-md">
            <div class="flex items-center gap-3 pb-5 mb-6 border-b border-border-subtle">
                <span class="inline-flex size-9 items-center justify-center rounded-xl bg-accent/15 text-accent font-bold">
                    🏨
                </span>
                <div>
                    <h2 class="font-display text-xl font-bold text-heading">{{ __('messages.hotels.search.portal_title') }}</h2>
                    <p class="text-xs text-muted">{{ __('messages.hotels.search.portal_subtitle') }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('hotels.results') }}">
                @csrf
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="control-label" for="hotel-destination">{{ __('messages.search.destination') }}</label>
                        <select id="hotel-destination" name="destination_id" class="input" required>
                            <option value="">{{ __('messages.admin.form.select') }}</option>
                            @foreach (($destinations ?? collect()) as $option)
                                <option value="{{ $option->id }}" @selected((string) $old('destination_id') === (string) $option->id)>{{ madar_field($option, 'title') }}</option>
                            @endforeach
                        </select>
                        @error('destination_id')<p class="field-error" role="alert">{{ $message }}</p>@enderror
                    </div>
                    <x-field name="check_in" type="date" :label="__('messages.search.check_in')" :value="$old('check_in')" required />
                    <x-field name="check_out" type="date" :label="__('messages.search.check_out')" :value="$old('check_out')" required />
                    <x-field name="rooms_count" type="number" :label="__('messages.search.rooms')" :value="$old('rooms_count', 1)" min="1" required />
                    <x-field name="guest_mix[adults]" type="number" :label="__('messages.common.adults')" :value="$old('guest_mix.adults', 2)" min="1" required />
                    <x-field name="guest_mix[children]" type="number" :label="__('messages.common.children')" :value="$old('guest_mix.children', 0)" min="0" />
                </div>

                <div class="mt-8 pt-5 border-t border-border-subtle flex flex-wrap items-center gap-4">
                    <button type="submit" class="btn-primary">
                        <span>{{ __('messages.search.button') }}</span>
                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </button>
                    @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                        <a class="btn-ghost" href="{{ route('booking.create', ['service_type' => 'hotel']) }}">
                            {{ __('messages.common.request_quote') }}
                        </a>
                    @endif
                </div>
            </form>
        </div>
    </div>
@endsection
