@props(['code' => '500'])

<div class="container-madar flex min-h-[70vh] flex-col items-center justify-center py-16 text-center">
    <x-orbit-mark animated class="size-24 text-brass/70" />
    <p class="type-display mt-6 text-forest/20" aria-hidden="true">{{ $code }}</p>
    <h1 class="type-editorial mt-1">{{ __('messages.errors.title') }}</h1>
    <p class="muted mt-4 max-w-md">{{ __('messages.errors.'.$code) }}</p>

    <div class="orbit-rule mt-8 w-full max-w-sm opacity-60"></div>

    <p class="mt-6 text-xs text-muted">
        {{ __('messages.errors.correlation') }}
        <code class="border border-sand bg-surface px-2 py-1 font-mono text-[11px] text-primary" style="border-radius: var(--radius-sm)">{{ madar_correlation() }}</code>
    </p>

    <div class="mt-7 flex flex-wrap justify-center gap-2">
        <x-nav-link route="home" :label="__('messages.errors.home')" class="btn-primary" />
        <x-nav-link route="contact.create" :label="__('messages.errors.support')" class="btn-ghost" />
    </div>
</div>
