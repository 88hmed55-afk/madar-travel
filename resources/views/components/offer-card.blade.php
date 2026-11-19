@props(['coupon' => null])

@include('components.helpers')

@if ($coupon)
    <div class="service-tile reveal" style="--stagger-index: {{ $loop->index ?? 0 }}">
        <div class="flex items-start justify-between gap-3">
            <span class="rounded-sm border border-dashed border-brass bg-brass/15 px-3 py-1.5 font-mono text-sm font-bold tracking-wide text-primary">{{ $coupon->code }}</span>
            <x-status-pill :status="$coupon->is_active ? 'active' : 'inactive'" />
        </div>

        <p class="mt-4 font-display text-xl font-bold text-primary">
            @if ($coupon->discount_type === 'percent')
                {{ $coupon->value }}% <span class="text-sm font-semibold text-muted">{{ __('messages.offers.discount_percent') }}</span>
            @else
                <span class="text-sm font-semibold text-muted">{{ __('messages.offers.discount_fixed') }}</span> {{ madar_money($coupon->value) }}
            @endif
        </p>

        <dl class="mt-4 space-y-1.5 text-xs text-muted">
            <div class="flex justify-between gap-3"><dt>{{ __('messages.offers.valid_from') }}</dt><dd class="font-semibold text-body">{{ madar_date_label($coupon->valid_from) }}</dd></div>
            <div class="flex justify-between gap-3"><dt>{{ __('messages.offers.valid_to') }}</dt><dd class="font-semibold text-body">{{ madar_date_label($coupon->valid_to) }}</dd></div>
            @if ($coupon->usage_limit)
                <div class="flex justify-between gap-3"><dt>{{ __('messages.offers.usage_limit') }}</dt><dd class="font-semibold text-body">{{ $coupon->usage_limit }}</dd></div>
            @endif
        </dl>

        <div class="mt-auto pt-4">
            @if (\Illuminate\Support\Facades\Route::has('offers.index'))
                <a href="{{ route('offers.index') }}" class="link text-xs">{{ __('messages.common.view_details') }} <span aria-hidden="true">&rarr;</span></a>
            @endif
        </div>
    </div>
@endif
