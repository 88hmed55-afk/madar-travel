@extends('layouts.app')

@section('title', __('messages.offers.index.title'))

@section('content')
    <div class="container-madar pt-10 sm:pt-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.offers.index.title')"
                       :subtitle="__('messages.offers.index.intro')"
                       :eyebrow="__('messages.nav.offers')"
                       image="hero-cta" />
    </div>

    {{-- EDITORIAL INTRO BAND — considered value --}}
    <section class="editorial-section relative overflow-hidden border-y border-border-card bg-surface" aria-labelledby="offers-editorial-title">
        <div class="container-madar grid items-center gap-10 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-7">
                <span class="section-index">01</span>
                <p class="eyebrow mt-5">{{ __('messages.editorial.offers.eyebrow') }}</p>
                <h2 id="offers-editorial-title" class="type-editorial mt-3">{{ __('messages.editorial.offers.title') }}</h2>
                <p class="section-lede">{{ __('messages.offers.editorial') }}</p>
                <p class="muted mt-4 max-w-2xl">{{ __('messages.editorial.offers.text') }}</p>
                <div class="orbit-rule mt-8 max-w-sm opacity-60" aria-hidden="true"></div>
            </div>
            <div class="reveal-image lg:col-span-5">
                <div class="frame frame-shadow aspect-[16/10] overflow-hidden rounded-2xl border border-border-card bg-sand sm:aspect-[4/3]">
                    <x-responsive-image image="package-beach-escape" :alt="''" sizes="(max-width: 1024px) 100vw, 42vw" class="size-full object-cover" />
                </div>
            </div>
        </div>
    </section>

    {{-- HOW AN OFFER WORKS — policy strip, not availability --}}
    <section class="border-b border-border-card bg-carbon py-12 text-ivory sm:py-16" aria-labelledby="offers-how-title">
        <div class="container-madar">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="eyebrow !text-brass">{{ __('messages.editorial.offers.eyebrow') }}</p>
                    <h2 id="offers-how-title" class="type-section mt-2 !text-ivory">{{ __('messages.offers.how.title') }}</h2>
                </div>
                <span class="h-px w-24 bg-brass/60" aria-hidden="true"></span>
            </div>
            <ol class="mt-9 grid gap-8 border-t border-ivory/15 pt-8 sm:grid-cols-3 sm:gap-0 sm:divide-x sm:divide-ivory/15">
                @foreach (['offers.how.1', 'offers.how.2', 'offers.how.3'] as $howKey)
                    <li class="flex gap-4 sm:px-6 sm:first:ps-0 sm:last:pe-0">
                        <span class="type-meta !text-brass">0{{ $loop->iteration }}</span>
                        <p class="text-sm leading-relaxed text-ivory/75">{{ __('messages.'.$howKey) }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    <div class="container-madar py-12 sm:py-16">
        @if ($coupons->isEmpty())
            <x-empty-state :message="__('messages.offers.empty')" />
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($coupons as $coupon)
                    <x-offer-card :coupon="$coupon" />
                @endforeach
            </div>

            <div class="mt-12">
                <x-pagination :paginator="$coupons" />
            </div>
        @endif
    </div>
@endsection
