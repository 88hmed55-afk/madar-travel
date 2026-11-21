@props([
    'title' => '',
    'subtitle' => null,
    'eyebrow' => null,
    'index' => null,
    'actionRoute' => null,
    'route' => null,
    'actionLabel' => null,
    'actionParams' => [],
    'tone' => 'light',
])

@php
    $targetRoute = $actionRoute ?: $route;
@endphp

<div {{ $attributes->except(['class']) }}
     class="mb-9 flex flex-col gap-5 reveal sm:flex-row sm:items-end sm:justify-between {{ $attributes->get('class') }}">
    <div class="max-w-3xl">
        @if ($index)
            <span class="section-index">{{ $index }}</span>
        @endif
        @if ($eyebrow)
            <p class="eyebrow mt-3">{{ $eyebrow }}</p>
        @endif
        <h2 class="section-title mt-2 {{ $tone === 'dark' ? '!text-ivory' : '' }}">{{ $title }}</h2>
        @if ($subtitle)
            <p class="section-lede {{ $tone === 'dark' ? '!text-ivory/65' : '' }}">{{ $subtitle }}</p>
        @endif
    </div>
    @if ($targetRoute && $actionLabel && \Illuminate\Support\Facades\Route::has($targetRoute))
        <a class="group inline-flex shrink-0 items-center gap-2 self-start border-b border-[var(--accent-gold)]/60 pb-1.5 text-xs font-bold text-[var(--accent-gold)] transition-all duration-200 hover:text-[var(--accent-gold-hover)] hover:border-[var(--accent-gold)] sm:self-auto {{ $tone === 'dark' ? '!border-ivory/40 !text-ivory hover:!text-brass' : '' }}"
           href="{{ route($targetRoute, $actionParams) }}">
            {{ $actionLabel }}
            <span class="flip-icon transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">&rarr;</span>
        </a>
    @endif
</div>
