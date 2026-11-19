@props(['items' => []])

@include('components.helpers')

<div class="relative space-y-5 ps-6">
    <span class="absolute inset-y-2 start-[7px] w-px bg-canvas" aria-hidden="true"></span>
    @forelse ($items as $item)
        @php
            $item = is_array($item) ? $item : ['title' => (string) $item];
        @endphp
        <div class="relative">
            <span class="absolute -start-6 top-1.5 size-3.5 rounded-full border-2 border-white bg-forest shadow-sm" aria-hidden="true"></span>
            <p class="text-sm font-semibold text-primary">{{ $item['title'] ?? __('messages.common.status') }}</p>
            @if (! empty($item['time']))
                <p class="text-xs text-muted">{{ madar_date_label($item['time'], true) }}</p>
            @endif
            @if (! empty($item['description']))
                <p class="mt-1 text-sm text-muted">{{ $item['description'] }}</p>
            @endif
            @if (! empty($item['badge']))
                <div class="mt-1.5"><x-status-pill :status="$item['badge']" /></div>
            @endif
        </div>
    @empty
        <p class="muted">{{ __('messages.common.no_data') }}</p>
    @endforelse
</div>
