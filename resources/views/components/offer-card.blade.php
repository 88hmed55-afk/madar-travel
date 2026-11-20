@props(['coupon' => null])

@include('components.helpers')

@if ($coupon)
    <div class="card p-5 sm:p-6 reveal flex flex-col justify-between h-full transition-all duration-300 hover:border-accent hover:-translate-y-1" style="--stagger-index: {{ $loop->index ?? 0 }}">
        <div>
            <div class="flex min-w-0 items-start justify-between gap-3">
                <span class="min-w-0 truncate rounded-lg border border-dashed border-accent bg-accent/15 px-3 py-1.5 font-mono text-sm font-bold tracking-wider text-accent" title="{{ $coupon->code }}">{{ $coupon->code }}</span>
                <x-status-pill :status="$coupon->is_active ? 'active' : 'inactive'" />
            </div>

            <p class="mt-4 font-display text-2xl font-black text-heading">
                @if ($coupon->discount_type === 'percent')
                    {{ $coupon->value }}% <span class="text-sm font-bold text-accent">{{ __('messages.offers.discount_percent') }}</span>
                @else
                    <span class="text-sm font-bold text-accent">{{ __('messages.offers.discount_fixed') }}</span> {{ madar_money($coupon->value) }}
                @endif
            </p>

            <dl class="mt-4 space-y-1.5 text-xs text-muted border-t border-border-subtle pt-3">
                <div class="flex justify-between gap-3"><dt>{{ __('messages.offers.valid_from') }}</dt><dd class="font-semibold text-body">{{ madar_date_label($coupon->valid_from) }}</dd></div>
                <div class="flex justify-between gap-3"><dt>{{ __('messages.offers.valid_to') }}</dt><dd class="font-semibold text-body">{{ madar_date_label($coupon->valid_to) }}</dd></div>
                @if ($coupon->usage_limit)
                    <div class="flex justify-between gap-3"><dt>{{ __('messages.offers.usage_limit') }}</dt><dd class="font-semibold text-body">{{ $coupon->usage_limit }}</dd></div>
                @endif
            </dl>
        </div>

        <div class="mt-5 pt-3 border-t border-border-subtle">
            @if (\Illuminate\Support\Facades\Route::has('offers.index'))
                <a href="{{ route('offers.index') }}" class="link text-xs font-bold inline-flex items-center gap-1">{{ __('messages.common.view_details') }} <span class="flip-icon" aria-hidden="true">&rarr;</span></a>
            @endif
        </div>
    </div>
@endif
