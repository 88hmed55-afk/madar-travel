@props([
    'title' => '',
    'subtitle' => null,
    'eyebrow' => null,
    'image' => null,
    'compact' => false,
])

@php
    $hasImage = is_string($image) && $image !== '' && function_exists('madar_image');
@endphp

<section {{ $attributes->except(['class']) }}
         class="relative overflow-hidden border border-sand bg-surface shadow-card {{ $compact ? 'px-5 py-7 sm:px-8' : 'px-6 py-10 sm:px-10 sm:py-14' }} {{ $attributes->get('class') }}"
         style="border-radius: var(--radius-card)">
    @if ($hasImage)
        <div class="absolute inset-0" aria-hidden="true">
            <x-responsive-image :image="$image" :alt="''" sizes="100vw" class="size-full object-cover opacity-[0.06]" />
        </div>
    @endif

    <div class="orbit-rule absolute inset-x-0 top-0 opacity-60" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -end-24 -top-28 size-72 rounded-full border border-brass/15" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-32 start-1/4 size-72 rounded-full border border-forest/10" aria-hidden="true"></div>

    <div class="relative z-10 max-w-3xl reveal">
        @if ($eyebrow)
            <p class="eyebrow">{{ $eyebrow }}</p>
        @endif
        <h1 class="mt-3 {{ $compact ? 'type-card' : 'type-section' }}">{{ $title }}</h1>
        @if ($subtitle)
            <p class="section-lede">{{ $subtitle }}</p>
        @endif
        <div class="mt-6 flex items-center gap-3" aria-hidden="true">
            <span class="h-px w-16 bg-brass"></span>
            <span class="size-1.5 rounded-full bg-forest"></span>
        </div>
    </div>
</section>
