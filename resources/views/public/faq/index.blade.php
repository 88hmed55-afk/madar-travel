@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.faq.title'))

@section('content')
    @php
        $faqGroups = ($faqs ?? collect())->map(fn ($items, $category) => [
            'category' => is_numeric($category) ? '' : str_replace(['_', '-'], ' ', (string) $category),
            'items' => $items->map(fn ($faq) => [
                'question' => madar_field($faq, 'question'),
                'answer' => madar_field($faq, 'answer'),
            ])->values()->all(),
        ])->values()->all();
    @endphp

    <div class="container-madar pt-10 sm:pt-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.faq.title')"
                       :subtitle="__('messages.faq.intro')"
                       :eyebrow="__('messages.common.faq')" />
    </div>

    {{-- EDITORIAL BAND — before you ask --}}
    <section class="editorial-section relative overflow-hidden border-y border-border-card bg-surface" aria-labelledby="faq-editorial-title">
        <div class="container-madar grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="reveal-image lg:col-span-5">
                <div class="frame frame-shadow aspect-[4/5] overflow-hidden rounded-2xl border border-border-card bg-sand sm:aspect-[4/3] lg:aspect-[4/5]">
                    <x-responsive-image image="blog-travel-planning" :alt="''" sizes="(max-width: 1024px) 100vw, 42vw" class="size-full object-cover" />
                </div>
            </div>
            <div class="lg:col-span-7">
                <span class="section-index">01</span>
                <p class="eyebrow mt-5">{{ __('messages.faq.eyebrow') }}</p>
                <h2 id="faq-editorial-title" class="type-editorial mt-3">{{ __('messages.editorial.faq.title') }}</h2>
                <p class="section-lede">{{ __('messages.faq.lead') }}</p>
                <p class="muted mt-4 max-w-2xl">{{ __('messages.editorial.faq.text') }}</p>
                @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                    <a href="{{ route('contact.create') }}" class="btn-primary mt-7">
                        {{ __('messages.faq.escalate') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <div class="container-madar py-12 sm:py-16">
        @if (count($faqGroups) === 0)
            <x-empty-state :message="__('messages.faq.empty')" />
        @else
            <div class="space-y-8"
                 x-data="{{ \Illuminate\Support\Js::from(['groups' => $faqGroups, 'query' => '', 'open' => null]) }}">
                <div class="card-pad">
                    <label class="label" for="faq-search">{{ __('messages.faq.search') }}</label>
                    <input id="faq-search" class="input" type="search" x-model="query" autocomplete="off">
                </div>

                <template x-for="group in groups" :key="group.category">
                    <section x-show="! query || group.items.some(function (item) { return (item.question + ' ' + item.answer).toLowerCase().includes(query.toLowerCase()); })">
                        <h2 class="mb-3 text-lg font-bold capitalize text-primary" x-text="group.category" x-show="group.category"></h2>
                        <div class="divide-y divide-sand overflow-hidden rounded-sm border border-sand bg-surface">
                            <template x-for="(item, index) in group.items.filter(function (i) { return ! query || (i.question + ' ' + i.answer).toLowerCase().includes(query.toLowerCase()); })" :key="item.question">
                                <div x-show="! query || (item.question + ' ' + item.answer).toLowerCase().includes(query.toLowerCase())">
                                    <h3>
                                        <button type="button"
                                                class="flex w-full items-center justify-between gap-4 px-5 py-4 text-start font-semibold text-primary transition hover:bg-canvas"
                                                x-on:click="open = (open === group.category + index) ? null : group.category + index"
                                                x-bind:aria-expanded="open === group.category + index ? 'true' : 'false'">
                                            <span x-text="item.question"></span>
                                            <svg class="size-5 shrink-0 text-brass transition-transform duration-200"
                                                 :class="open === group.category + index ? 'rotate-180' : ''"
                                                 viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                <path d="m6 9 6 6 6-6"/>
                                            </svg>
                                        </button>
                                    </h3>
                                    <div class="whitespace-pre-line px-5 pb-5 text-sm leading-relaxed text-muted"
                                         x-show="open === group.category + index"
                                         x-transition.opacity.duration.150ms
                                         x-text="item.answer"></div>
                                </div>
                            </template>
                        </div>
                    </section>
                </template>

                <p class="muted text-center" x-show="! groups.some(function (g) { return g.items.some(function (i) { return (i.question + ' ' + i.answer).toLowerCase().includes(query.toLowerCase()); }); })">
                    {{ __('messages.faq.empty') }}
                </p>
            </div>
        @endif
    </div>
@endsection
