@props(['tone' => 'info', 'title' => null])

@php
    $styles = [
        'info' => 'border-forest/30 bg-forest/10 text-forest-deep',
        'success' => 'border-forest/40 bg-forest/12 text-forest-deep',
        'warning' => 'border-brass/50 bg-brass/15 text-primary',
        'danger' => 'border-clay-deep/40 bg-clay/12 text-clay-deep',
    ];
@endphp

<div class="border-s-2 border p-4 {{ $styles[$tone] ?? $styles['info'] }}"
     style="border-radius: var(--radius-card)"
     role="{{ $tone === 'danger' ? 'alert' : 'status' }}">
    @if ($title)
        <p class="type-card mb-1">{{ $title }}</p>
    @endif
    <div class="text-sm leading-relaxed">{{ $slot }}</div>
</div>
