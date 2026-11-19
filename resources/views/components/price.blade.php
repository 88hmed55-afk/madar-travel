@props([
    'amount' => null,
    'currency' => null,
    'estimated' => false,
    'size' => 'base',
])

@if ($amount === null || $amount === '')
    <span class="text-sm font-semibold text-forest">{{ __('messages.common.price_on_request') }}</span>
@else
    <span class="type-price inline-flex flex-wrap items-baseline gap-1.5 {{ $size === 'lg' ? '!text-2xl' : '' }}">
        <span dir="ltr">{{ madar_money($amount, $currency ?: config('madar.base_currency', 'YER')) }}</span>
        @if ($estimated)
            <span class="text-xs font-medium text-muted">({{ __('messages.common.estimated') }})</span>
        @endif
    </span>
@endif
