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

    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.faq.title')"
                       :subtitle="__('messages.faq.intro')"
                       :eyebrow="__('messages.common.faq')" />

        @if (count($faqGroups) === 0)
            <x-empty-state :message="__('messages.faq.empty')" />
        @else
            <div class="space-y-8"
                 x-data="@json(['groups' => $faqGroups, 'query' => '', 'open' => null])">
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
                                            <svg class="size-5 shrink-0 text-forest transition-transform duration-200"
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
