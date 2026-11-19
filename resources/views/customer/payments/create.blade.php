@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.customer.payments.title'))

@section('content')
    <x-customer-shell :title="__('messages.customer.payments.title')"
                      :subtitle="__('messages.customer.payments.intro')"
                      :eyebrow="__('messages.nav.dashboard')">
        <div class="grid gap-6 lg:grid-cols-[1fr_20rem]">
            <div class="surface-card p-6 reveal">
                <x-alert tone="info">{{ __('messages.customer.payments.intro') }}</x-alert>

                <form method="POST" action="{{ route('customer.payments.store', $booking) }}"
                      enctype="multipart/form-data" class="mt-6 space-y-6"
                      x-data="{ submitting: false }" x-on:submit="submitting = true">
                    @csrf
                    <input type="hidden" name="booking_id" value="{{ $booking->id }}">
                    <input type="hidden" name="idempotency_key" value="{{ $idempotencyKey }}">

                    <div class="rounded-sm border border-secondary/20 bg-secondary/5 p-4">
                        <p class="text-xs font-semibold text-muted">{{ __('messages.customer.payments.amount') }}</p>
                        <p class="mt-1 font-display text-2xl font-bold text-primary">{{ madar_money($amount, data_get($booking, 'currency.code')) }}</p>
                        <p class="help-text">{{ __('messages.common.reference') }}: <span dir="ltr">{{ $booking->booking_no }}</span></p>
                    </div>

                    <x-field name="payment_method_id" type="select" :label="__('messages.customer.payments.method')" :value="old('payment_method_id')" :options="$paymentMethods->mapWithKeys(fn ($method) => [$method->id => madar_field($method, 'name')])->all()" required />

                    <x-field name="amount" type="number" :label="__('messages.common.amount')" :value="old('amount', $amount)" :step="'0.01'" :min="'0.01'" required />

                    <x-field name="evidence" type="file" :label="__('messages.customer.payments.evidence')" :accept="'image/jpeg,image/png,image/webp,application/pdf'" required />
                    <p class="help-text">{{ __('messages.customer.payments.evidence_help') }}</p>

                    <p class="help-text">{{ __('messages.customer.payments.idempotency') }}</p>

                    <button class="btn-primary" type="submit" x-bind:disabled="submitting">
                        <span x-show="! submitting">{{ __('messages.customer.payments.submit') }}</span>
                        <span x-show="submitting" x-cloak>{{ __('messages.common.loading') }}</span>
                    </button>
                </form>
            </div>

            <aside class="h-fit space-y-4">
                <div class="surface-card p-6">
                    <div class="inline-flex size-10 items-center justify-center rounded-sm bg-brass/15 text-brass" aria-hidden="true">
                        <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M3 7h18v10H3zM3 11h18M7 15h4"/></svg>
                    </div>
                    <h2 class="mt-4 font-display text-base font-bold text-primary">{{ __('messages.customer.payments.method') }}</h2>
                    <div class="mt-4 space-y-4">
                        @forelse ($paymentMethods as $method)
                            @php
                                $locale = app()->getLocale();
                                $instructions = $locale === 'ar' && $method->instructions_ar ? $method->instructions_ar : $method->instructions;
                            @endphp
                            <div class="border-t border-sand pt-3 first:border-0 first:pt-0">
                                <p class="text-sm font-semibold text-primary">{{ madar_field($method, 'name') }}</p>
                                @if ($instructions)
                                    <p class="muted mt-1 whitespace-pre-line text-xs">{{ $instructions }}</p>
                                @endif
                            </div>
                        @empty
                            <p class="muted">{{ __('messages.common.no_data') }}</p>
                        @endforelse
                    </div>
                </div>
            </aside>
        </div>
    </x-customer-shell>
@endsection
