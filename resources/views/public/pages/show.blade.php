@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($page, 'title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        {{-- RESTRAINED EDITORIAL FRAMING --}}
        <section class="mb-9 grid gap-6 rounded-2xl border border-border-card bg-surface p-6 sm:p-8 lg:grid-cols-12 lg:items-center" aria-label="{{ __('messages.legal.review_note') }}">
            <div class="lg:col-span-4">
                <div class="frame aspect-[16/9] overflow-hidden rounded-xl border border-border-card bg-sand">
                    <x-responsive-image image="blog-travel-planning" :alt="''" sizes="(max-width: 1024px) 100vw, 30vw" class="size-full object-cover" />
                </div>
            </div>
            <div class="lg:col-span-8">
                <span class="section-index">01</span>
                <p class="type-card mt-4">{{ __('messages.legal.review_note') }}</p>
                <div class="orbit-rule mt-5 max-w-sm opacity-60" aria-hidden="true"></div>
            </div>
        </section>

        <article class="mx-auto max-w-4xl">
            <header class="mb-8">
                <h1 class="text-3xl font-bold text-primary sm:text-4xl">{{ madar_field($page, 'title') }}</h1>
                @php $summary = madar_field($page, 'summary', app()->getLocale(), ''); @endphp
                @if ($summary !== '')
                    <p class="muted mt-4 text-base">{{ $summary }}</p>
                @endif
            </header>

            @if (trim(strip_tags($body)) !== '')
                <div class="card-pad prose-madar max-w-none text-sm leading-7 text-muted sm:text-base">
                    {!! $body !!}
                </div>
            @else
                <x-empty-state :message="__('messages.pages.not_found')" />
            @endif
        </article>

        {{-- MORE FROM MADAR --}}
        @php
            $relatedLinks = [
                ['services.index', 'messages.nav.services'],
                ['offers.index', 'messages.nav.offers'],
                ['blog.index', 'messages.nav.blog'],
                ['faq.index', 'messages.common.faq'],
            ];
        @endphp
        <section class="mx-auto mt-10 max-w-4xl border-t border-border-card pt-7" aria-labelledby="pages-related-title">
            <p class="eyebrow">{{ __('messages.pages.related') }}</p>
            <h2 id="pages-related-title" class="sr-only">{{ __('messages.pages.related') }}</h2>
            <ul class="mt-4 flex flex-wrap gap-x-8 gap-y-3">
                @foreach ($relatedLinks as [$routeName, $labelKey])
                    @if (\Illuminate\Support\Facades\Route::has($routeName))
                        <li>
                            <a class="link text-sm" href="{{ route($routeName) }}">{{ __('messages.'.$labelKey) }}</a>
                        </li>
                    @endif
                @endforeach
            </ul>
        </section>
    </div>
@endsection
