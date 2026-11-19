@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($destination, 'title'))

@section('content')
    @php
        $title = madar_field($destination, 'title');
        $summary = madar_field($destination, 'summary', app()->getLocale(), '');
        $body = madar_field($destination, 'body', app()->getLocale(), '');
        $bestTime = madar_field($destination, 'best_time', app()->getLocale(), '');
        $cover = madar_media_url($destination->coverMedia ?? null);
        $faqItems = [];
        foreach (($faqs ?? $destination->faqs ?? []) as $faq) {
            $faqItems[] = [
                'question' => madar_field($faq, 'question'),
                'answer' => madar_field($faq, 'answer', app()->getLocale(), ''),
            ];
        }
    @endphp

    <section class="relative overflow-hidden bg-obsidian text-white">
        <div class="absolute inset-0 opacity-30" aria-hidden="true">
            @if ($cover)
                <img src="{{ $cover }}" alt="" class="size-full object-cover">
            @endif
        </div>
        <div class="container-madar relative py-14 sm:py-20">
            <p class="eyebrow text-brass">{{ __('messages.nav.destinations') }}</p>
            <h1 class="mt-3 max-w-3xl text-4xl font-bold text-white sm:text-5xl">{{ $title }}</h1>
            @if ($summary !== '')
                <p class="mt-4 max-w-2xl text-lg text-white/85">{{ $summary }}</p>
            @endif
            <div class="mt-6 flex flex-wrap gap-3">
                @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                    <a class="btn bg-brass px-5 py-3 text-primary hover:bg-brass/90"
                       href="{{ route('booking.create', ['service_type' => 'destination', 'service_ref_id' => $destination->id]) }}">
                        {{ __('messages.destinations.inquiry') }}
                    </a>
                @endif
            </div>
        </div>
    </section>

    <div class="container-madar py-10 sm:py-14">
        <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
            <div class="min-w-0 space-y-10">
                @if ($body !== '')
                    <section>
                        <h2 class="section-title">{{ __('messages.common.overview') }}</h2>
                        <div class="prose mt-4 max-w-none whitespace-pre-line text-sm leading-7 text-muted sm:text-base">{{ $body }}</div>
                    </section>
                @endif

                @if ($bestTime !== '')
                    <section class="card-pad">
                        <h2 class="text-lg font-bold text-primary">{{ __('messages.destinations.best_time') }}</h2>
                        <p class="muted mt-2">{{ $bestTime }}</p>
                    </section>
                @endif

                <x-alert tone="warning" :title="__('messages.destinations.entry.title')">
                    {{ __('messages.destinations.entry.text') }}
                </x-alert>

                <section>
                    <h2 class="section-title mb-5">{{ __('messages.destinations.related') }}</h2>
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @forelse ($packages ?? [] as $package)
                            <x-package-card :package="$package" />
                        @empty
                            <div class="sm:col-span-2 xl:col-span-3">
                                <x-empty-state :message="__('messages.destinations.no_packages')" />
                            </div>
                        @endforelse
                    </div>
                </section>

                @if (count($faqItems))
                    <section>
                        <h2 class="section-title mb-5">{{ __('messages.common.faq') }}</h2>
                        <x-accordion :items="$faqItems" />
                    </section>
                @endif
            </div>

            <aside class="space-y-5">
                <div class="card-pad">
                    <h2 class="text-base font-bold text-primary">{{ __('messages.destinations.nearby') }}</h2>
                    <ul class="mt-3 space-y-2">
                        @forelse ($nearby ?? [] as $item)
                            <li>
                                <a class="flex items-center justify-between gap-2 rounded-sm px-2 py-2 text-sm text-muted hover:bg-canvas hover:text-forest" href="{{ route('destinations.show', madar_field($item, 'slug', app()->getLocale(), (string) $item->slug)) }}">
                                    <span>{{ madar_field($item, 'title') }}</span>
                                    <span aria-hidden="true">&larr;</span>
                                </a>
                            </li>
                        @empty
                            <li class="muted">{{ __('messages.common.no_data') }}</li>
                        @endforelse
                    </ul>
                </div>
            </aside>
        </div>
    </div>
@endsection
