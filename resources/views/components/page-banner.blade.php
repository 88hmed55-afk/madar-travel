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
         class="relative isolate overflow-hidden rounded-3xl border border-border-card bg-carbon text-white shadow-xl {{ $compact ? 'px-6 py-8 sm:px-10' : 'px-8 py-12 sm:px-12 sm:py-16' }} {{ $attributes->get('class') }}">
    @if ($hasImage)
        <div class="absolute inset-0 -z-20 overflow-hidden" aria-hidden="true">
            <x-responsive-image :image="$image" :alt="''" sizes="100vw" class="size-full object-cover opacity-40 scale-105 transition-transform duration-1000" />
            <div class="absolute inset-0 bg-gradient-to-t from-carbon via-carbon/80 to-carbon/40"></div>
        </div>
    @else
        <div class="absolute inset-0 -z-20 bg-gradient-to-br from-carbon via-surface to-carbon opacity-90"></div>
    @endif

    {{-- Subtle glowing orbits --}}
    <div class="pointer-events-none absolute -end-20 -top-24 size-80 rounded-full border border-accent/20 blur-[1px]" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -bottom-36 start-1/3 size-96 rounded-full border border-tech/15" aria-hidden="true"></div>
    <div class="orbit-rule absolute inset-x-0 top-0 opacity-70" aria-hidden="true"></div>

    <div class="relative z-10 max-w-3xl reveal">
        @if ($eyebrow)
            <div class="inline-flex items-center gap-2 rounded-full border border-accent/40 bg-surface/60 px-3.5 py-1 text-[11px] font-bold uppercase tracking-widest text-accent backdrop-blur-md">
                <span class="relative flex size-2">
                    <span class="absolute inline-flex size-full animate-ping rounded-full bg-accent opacity-75"></span>
                    <span class="relative inline-flex size-2 rounded-full bg-accent"></span>
                </span>
                <span>{{ $eyebrow }}</span>
            </div>
        @endif

        <h1 class="mt-4 font-display font-black leading-tight text-white {{ $compact ? 'text-2xl sm:text-3xl' : 'text-3xl sm:text-5xl' }} tracking-tight">
            {{ $title }}
        </h1>

        @if ($subtitle)
            <p class="mt-4 max-w-2xl text-sm leading-relaxed text-white/80 sm:text-base">
                {{ $subtitle }}
            </p>
        @endif

        <div class="mt-6 flex items-center gap-3" aria-hidden="true">
            <span class="h-0.5 w-16 bg-gradient-to-r from-accent to-tech"></span>
            <span class="size-2 rounded-full bg-accent"></span>
        </div>
    </div>
</section>
