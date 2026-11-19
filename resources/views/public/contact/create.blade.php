@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.contact.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.contact.title')"
                       :subtitle="__('messages.contact.intro')"
                       :eyebrow="__('messages.footer.stay_close')" />

        <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
            <div class="card-pad">
                <form method="POST" action="{{ route('contact.store') }}" class="space-y-5" x-data="{ sending: false }" x-on:submit="sending = true">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-field name="name" :label="__('messages.common.name')" :value="old('name')" required autocomplete="name" />
                        <x-field name="email" type="email" :label="__('messages.common.email')" :value="old('email')" autocomplete="email" />
                        <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone')" autocomplete="tel" />
                        <x-field name="subject" :label="__('messages.common.subject')" :value="old('subject')" />
                    </div>
                    <x-field name="message" type="textarea" :label="__('messages.common.message')" :value="old('message')" :rows="6" required />
                    <x-field name="consent" type="checkbox" :label="__('messages.contact.consent')" :value="old('consent')" required />

                    <div>
                        <button class="btn-primary" type="submit" x-bind:disabled="sending">
                            <span x-show="! sending">{{ __('messages.contact.send') }}</span>
                            <span x-show="sending" x-cloak>{{ __('messages.common.loading') }}</span>
                        </button>
                        <p class="help-text">{{ __('messages.contact.intro') }}</p>
                    </div>
                </form>
            </div>

            <aside class="h-fit space-y-4">
                <div class="card-pad">
                    <h2 class="text-base font-bold text-primary">{{ __('messages.contact.channels') }}</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        @if (data_get($settings, 'phone'))
                            <div>
                                <dt class="text-xs text-muted">{{ __('messages.common.phone') }}</dt>
                                <dd class="font-medium text-primary" dir="ltr">{{ $settings->phone }}</dd>
                            </div>
                        @endif
                        @if (data_get($settings, 'email'))
                            <div>
                                <dt class="text-xs text-muted">{{ __('messages.common.email') }}</dt>
                                <dd class="font-medium text-primary" dir="ltr">{{ $settings->email }}</dd>
                            </div>
                        @endif
                        @if (data_get($settings, 'address'))
                            <div>
                                <dt class="text-xs text-muted">{{ __('messages.contact.address') }}</dt>
                                <dd class="font-medium text-primary">{{ $settings->address }}</dd>
                            </div>
                        @endif
                        @if (data_get($settings, 'working_hours'))
                            <div>
                                <dt class="text-xs text-muted">{{ __('messages.contact.hours') }}</dt>
                                <dd class="font-medium text-primary">{{ is_array($settings->working_hours) ? implode(', ', $settings->working_hours) : $settings->working_hours }}</dd>
                            </div>
                        @endif
                    </dl>
                </div>
            </aside>
        </div>
    </div>
@endsection
