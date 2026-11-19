@props([
    'label' => '',
    'value' => '—',
    'hint' => null,
    'icon' => 'chart',
    'stagger' => 0,
])

@php
    $iconPaths = [
        'chart' => 'M4 19V9m6 10V5m6 14v-7m4 7H2',
        'booking' => 'M7 4v3m10-3v3M4.5 9h15M5 5h14a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1V6a1 1 0 0 1 1-1Z',
        'request' => 'M12 8v4m0 4h.01M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18Z',
        'payment' => 'M3 7h18v10H3zM3 11h18M7 15h4',
        'alert' => 'M12 9v4m0 4h.01M10.3 4.3 2.6 17.5A2 2 0 0 0 4.3 20.5h15.4a2 2 0 0 0 1.7-3L13.7 4.3a2 2 0 0 0-3.4 0Z',
        'users' => 'M16 20v-1.5a3.5 3.5 0 0 0-3.5-3.5h-5A3.5 3.5 0 0 0 4 18.5V20m13-14.5a3.5 3.5 0 0 1 0 7M10 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Z',
    ];
    $path = $iconPaths[$icon] ?? $iconPaths['chart'];
@endphp

<div {{ $attributes->except(['class', 'style']) }}
     class="stat-card reveal {{ $attributes->get('class') }}"
     style="--stagger-index: {{ (int) $stagger }}; {{ $attributes->get('style') }}">
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-muted">{{ $label }}</p>
            <p class="mt-2 font-display text-3xl font-bold tabular-nums text-primary">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1.5 text-xs text-muted">{{ $hint }}</p>
            @endif
        </div>
        <span class="inline-flex size-11 shrink-0 items-center justify-center rounded-sm bg-secondary/10 text-secondary" aria-hidden="true">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                <path d="{{ $path }}"/>
            </svg>
        </span>
    </div>
</div>
