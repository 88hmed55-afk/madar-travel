@props([
    'compact' => false,
    'class' => '',
])

{{-- MADAR ORBIT — signature monogram and restrained editorial wordmark. --}}
@php
    $markSize = $compact ? 'size-9' : 'size-12';
    $wordSize = $compact ? 'text-lg' : 'text-2xl';
    $ruleWidth = $compact ? 'w-3' : 'w-5';
@endphp

<div class="flex items-center {{ $compact ? 'gap-2.5' : 'gap-3.5' }} {{ $class }}" {{ $attributes }}>
    <span class="relative inline-flex {{ $markSize }} shrink-0 items-center justify-center border border-[var(--border-accent)] bg-[var(--surface)] text-[var(--accent-gold)] shadow-[var(--glow-gold)]"
          style="border-radius: 2px"
          aria-hidden="true">
        <svg class="size-[78%]" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">
            <circle cx="32" cy="32" r="27" stroke="currentColor" stroke-opacity=".28" stroke-width="1" />
            <path d="M7 38C13 16 39 7 56 21" stroke="currentColor" stroke-opacity=".75" stroke-width="1.4" stroke-linecap="round" />
            <path d="M10 53C28 63 53 49 55 33" stroke="currentColor" stroke-opacity=".45" stroke-width="1.2" stroke-linecap="round" />
            <path d="M20 45V20l12 11 12-11v25" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="55" cy="21" r="2.4" fill="currentColor" />
            <circle cx="11" cy="53" r="1.8" fill="currentColor" fill-opacity=".7" />
        </svg>
    </span>

    <span class="flex flex-col leading-none">
        <span class="font-display font-extrabold tracking-[0.2em] text-[var(--text-heading)] {{ $wordSize }}">MADAR</span>
        <span class="mt-1 flex items-center gap-2 text-[8px] font-bold uppercase tracking-[0.3em] text-[var(--accent-gold)]">
            <span class="h-px {{ $ruleWidth }} bg-current opacity-60"></span>
            {{ __('messages.brand.travel_tourism') }}
        </span>
    </span>
</div>
