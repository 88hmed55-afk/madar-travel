@extends('layouts.app')

@section('title', __('messages.track.create.title'))

@section('content')
    @php $reference = old('reference', $reference ?? ''); @endphp

    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.track.create.title')"
                       :subtitle="__('messages.track.create.intro')"
                       :eyebrow="__('messages.nav.track')" />

        <div class="grid gap-6 lg:grid-cols-2">
            <section class="card-pad">
                <h2 class="text-lg font-bold text-primary">{{ __('messages.track.send_code') }}</h2>
                <form method="POST" action="{{ route('track.send') }}" class="mt-5 space-y-5">
                    @csrf
                    <x-field name="reference" :label="__('messages.track.reference')" :value="$reference" :placeholder="__('messages.track.reference')" required />
                    <x-field name="channel" type="select" :label="__('messages.track.channel')" :value="old('channel')" :options="[
                        'email' => __('messages.track.channel.email'),
                        'phone' => __('messages.track.channel.phone'),
                    ]" required />
                    <button class="btn-primary" type="submit">{{ __('messages.track.send_code') }}</button>
                </form>

                @if (! empty($devCode))
                    <div class="mt-5">
                        <x-alert tone="warning" :title="__('messages.track.dev_code')">
                            <span class="font-mono text-base font-bold tracking-widest" dir="ltr">{{ $devCode }}</span>
                        </x-alert>
                    </div>
                @endif
            </section>

            <section class="card-pad">
                <h2 class="text-lg font-bold text-primary">{{ __('messages.track.verify') }}</h2>
                <form method="POST" action="{{ route('track.verify') }}" class="mt-5 space-y-5">
                    @csrf
                    <x-field name="reference" :label="__('messages.track.reference')" :value="$reference" required />
                    <x-field name="code" :label="__('messages.track.otp')" :value="old('code')" :help="__('messages.track.verify')" required />
                    <button class="btn-primary" type="submit">{{ __('messages.track.verify') }}</button>
                </form>
            </section>
        </div>
    </div>
@endsection
