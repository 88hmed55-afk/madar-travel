@extends('layouts.app')

@section('title', __('messages.offers.index.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.offers.index.title')"
                       :subtitle="__('messages.offers.index.intro')"
                       :eyebrow="__('messages.nav.offers')" />

        @if ($coupons->isEmpty())
            <x-empty-state :message="__('messages.offers.empty')" />
        @else
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($coupons as $coupon)
                    <x-offer-card :coupon="$coupon" />
                @endforeach
            </div>
            <x-pagination :paginator="$coupons" />
        @endif
    </div>
@endsection
