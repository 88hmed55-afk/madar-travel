@extends('layouts.app')

@section('title', __('messages.offers.index.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.offers.index.title')"
                       :subtitle="__('messages.offers.index.intro')"
                       :eyebrow="__('messages.nav.offers')"
                       image="hero-cta" />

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
