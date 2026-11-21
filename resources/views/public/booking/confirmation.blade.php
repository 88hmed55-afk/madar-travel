@extends('layouts.app')

@section('title', __('messages.booking.confirmation.title'))

@section('content')
    <div class="container-madar py-12 sm:py-16">
        <div class="mx-auto max-w-2xl">
            <div class="card-pad text-center">
                <div class="mx-auto flex size-14 items-center justify-center rounded-full bg-forest/10 text-forest-deep" aria-hidden="true">
                    <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg>
                </div>
                <h1 class="mt-5 text-3xl font-bold text-primary">{{ __('messages.booking.confirmation.title') }}</h1>
                <p class="muted mx-auto mt-3 max-w-lg">{{ __('messages.booking.confirmation.text') }}</p>

                <div class="mx-auto mt-7 max-w-sm rounded-sm border border-dashed border-forest bg-forest/5 p-5"
                     x-data="copyable({{ \Illuminate\Support\Js::from($request->public_reference) }})">
                    <p class="text-xs text-muted">{{ __('messages.booking.confirmation.reference') }}</p>
                    <p class="mt-1 font-mono text-xl font-bold tracking-wider text-primary" dir="ltr">{{ $request->public_reference }}</p>
                    <button class="btn-ghost btn-sm mt-4" type="button" x-on:click="copy()">
                        <span x-show="! copied">{{ __('messages.booking.confirmation.copy') }}</span>
                        <span x-show="copied" x-cloak>{{ __('messages.common.copied') }}</span>
                    </button>
                </div>

                <div class="mt-6 flex flex-wrap justify-center gap-2">
                    @if (\Illuminate\Support\Facades\Route::has('track.create'))
                        <a class="btn-primary" href="{{ route('track.create', ['reference' => $request->public_reference]) }}">{{ __('messages.booking.confirmation.track') }}</a>
                    @endif
                    <a class="btn-ghost" href="{{ route('home') }}">{{ __('messages.booking.confirmation.home') }}</a>
                </div>
            </div>

            <section class="card-pad mt-6">
                <h2 class="text-lg font-bold text-primary">{{ __('messages.booking.confirmation.next') }}</h2>
                <ol class="mt-4 space-y-4">
                    @foreach (['booking.confirmation.next1', 'booking.confirmation.next2', 'booking.confirmation.next3'] as $key)
                        <li class="flex gap-3 text-sm text-muted">
                            <span class="mt-0.5 flex size-6 shrink-0 items-center justify-center rounded-full bg-obsidian text-[11px] font-bold text-white">{{ $loop->iteration }}</span>
                            <span>{{ __('messages.'.$key) }}</span>
                        </li>
                    @endforeach
                </ol>
                <p class="muted mt-5 border-t border-sand pt-4">
                    {{ __('messages.common.status') }}: <x-status-pill :status="$request->status" />
                </p>
            </section>
        </div>
    </div>
@endsection
