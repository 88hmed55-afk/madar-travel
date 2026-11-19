@props([
    'message' => null,
    'title' => null,
    'actionRoute' => null,
    'actionLabel' => null,
    'actionParams' => [],
])

<div class="flex flex-col items-center justify-center border border-dashed border-sand bg-surface/70 px-6 py-12 text-center">
    <div class="mb-4 inline-flex size-12 items-center justify-center bg-forest/10 text-forest" aria-hidden="true">
        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 7.5h16v11a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-11Z"/>
            <path d="M4 7.5 6.5 4h11L20 7.5"/><path d="M9 12h6"/>
        </svg>
    </div>
    @if ($title)
        <h3 class="type-card text-primary">{{ $title }}</h3>
    @endif
    <p class="muted max-w-md">{{ $message ?? __('messages.common.no_data') }}</p>
    @if ($actionRoute && $actionLabel && \Illuminate\Support\Facades\Route::has($actionRoute))
        <a class="btn-ghost mt-5" href="{{ route($actionRoute, $actionParams) }}">{{ $actionLabel }}</a>
    @endif
</div>
