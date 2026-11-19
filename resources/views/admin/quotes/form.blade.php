@extends('layouts.admin')

@include('components.helpers')

@section('title', $quote ? __('messages.admin.form.edit') : __('messages.admin.quotes.build'))

@section('content')
    <x-section-heading :title="$quote ? __('messages.admin.form.edit') : __('messages.admin.quotes.build')" />

    <form method="POST" action="{{ route('admin.quotes.store', $booking) }}" class="space-y-6"
          x-data="{ items: [{ description: '', qty: 1, unit_price: 0, tax: 0, discount: 0 }] }">
        @csrf
        <input type="hidden" name="booking_id" value="{{ $booking->id }}">

        <div class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.booking.review_service') }}</h2>
            <p class="muted mt-1">{{ __('messages.common.reference') }}: <span dir="ltr">{{ $booking->booking_no }}</span></p>
            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                <x-field name="currency_code" type="select" :label="__('messages.common.currency')" :value="old('currency_code', data_get($booking, 'currency.code'))" :options="$currencies->pluck('code', 'code')->all()" required />
                <x-field name="departure_id" type="select" :label="__('messages.packages.nearest')" :value="old('departure_id')" :options="$departures->mapWithKeys(fn ($d) => [$d->id => madar_date_label($d->starts_at).' — '.data_get($d, 'package.title', '')])->all()" />
                <x-field name="travelers" type="number" :label="__('messages.common.travelers')" :value="old('travelers')" :min="1" :max="30" />
                <x-field name="fees" type="number" :label="__('messages.common.fees')" :value="old('fees', 0)" :step="'0.01'" :min="0" />
                <x-field name="discount" type="number" :label="__('messages.common.discount')" :value="old('discount', 0)" :step="'0.01'" :min="0" />
                <x-field name="deposit" type="number" :label="__('messages.common.deposit')" :value="old('deposit')" :step="'0.01'" :min="0" />
                <x-field name="fx_rate" type="number" :label="__('messages.admin.settings.currencies')" :value="old('fx_rate')" :step="'0.0001'" :min="0" />
                <x-field name="fx_source" :label="__('messages.common.source')" :value="old('fx_source')" />
                <x-field name="valid_hours" type="number" :label="__('messages.common.expires_at')" :value="old('valid_hours', 72)" :min="1" :max="720" />
            </div>
        </div>

        <div class="card-pad">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-base font-bold text-primary">{{ __('messages.admin.quotes.items') }}</h2>
                <button class="btn-ghost btn-sm" type="button" x-on:click="items.push({ description: '', qty: 1, unit_price: 0, tax: 0, discount: 0 })">
                    + {{ __('messages.admin.quotes.add_item') }}
                </button>
            </div>

            <div class="mt-5 space-y-4">
                <template x-for="(item, index) in items" :key="index">
                    <div class="grid gap-3 rounded-sm border border-sand p-4 sm:grid-cols-12">
                        <div class="sm:col-span-5">
                            <label class="label" :for="'item-description-'+index">{{ __('messages.admin.quotes.item_description') }}</label>
                            <input class="input" type="text" :id="'item-description-'+index" :name="'items['+index+'][description]'" x-model="item.description" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" :for="'item-qty-'+index">{{ __('messages.common.quantity') }}</label>
                            <input class="input" type="number" min="1" :id="'item-qty-'+index" :name="'items['+index+'][qty]'" x-model.number="item.qty" required>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="label" :for="'item-price-'+index">{{ __('messages.common.unit_price') }}</label>
                            <input class="input" type="number" step="0.01" min="0" :id="'item-price-'+index" :name="'items['+index+'][unit_price]'" x-model.number="item.unit_price" required>
                        </div>
                        <div class="sm:col-span-1">
                            <label class="label" :for="'item-tax-'+index">{{ __('messages.common.taxes') }}</label>
                            <input class="input" type="number" step="0.01" min="0" :id="'item-tax-'+index" :name="'items['+index+'][tax]'" x-model.number="item.tax">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="label" :for="'item-discount-'+index">{{ __('messages.common.discount') }}</label>
                            <input class="input" type="number" step="0.01" min="0" :id="'item-discount-'+index" :name="'items['+index+'][discount]'" x-model.number="item.discount">
                        </div>
                        <div class="flex items-end sm:col-span-1">
                            <button class="btn-quiet w-full" type="button" x-on:click="items.length > 1 ? items.splice(index, 1) : null" aria-label="{{ __('messages.common.delete') }}">&times;</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        <div class="card-pad">
            <x-field name="terms" type="textarea" :label="__('messages.common.terms')" :value="old('terms')" :rows="5" />
            <div class="mt-6 flex flex-wrap gap-2">
                <button class="btn-primary" type="submit">{{ __('messages.common.create') }}</button>
                <a class="btn-ghost" href="{{ route('admin.bookings.show', $booking) }}">{{ __('messages.common.cancel') }}</a>
            </div>
        </div>
    </form>
@endsection
