@props([
    'id' => 'confirm',
    'title' => null,
    'message' => null,
    'action' => '#',
    'method' => 'POST',
    'label' => null,
    'confirmLabel' => null,
])

<div x-data="{ open: false }" class="inline-flex">
    <button type="button" class="{{ $attributes->get('class') ?: 'btn-ghost btn-sm' }}"
            x-on:click="open = true">
        {{ $label ?? __('messages.common.confirm') }}
    </button>

    <div x-cloak
         x-show="open"
         x-transition.opacity.duration.150ms
         x-on:keydown.escape.window="open = false"
         class="fixed inset-0 z-[80] flex items-center justify-center bg-obsidian/60 p-4 backdrop-blur-sm"
         role="dialog"
         aria-modal="true"
         aria-labelledby="{{ $id }}-title">
        <div class="relative w-full max-w-md overflow-hidden border border-sand bg-surface p-6 shadow-lift"
             style="border-radius: var(--radius-card)"
             x-on:click.outside="open = false">
            <div class="orbit-rule absolute inset-x-0 top-0 opacity-70" aria-hidden="true"></div>
            <h2 id="{{ $id }}-title" class="type-card mt-2">{{ $title ?? __('messages.common.are_you_sure') }}</h2>
            <p class="muted mt-2">{{ $message ?? __('messages.common.confirm_action') }}</p>

            <div class="mt-6 flex flex-wrap justify-end gap-2">
                <button type="button" class="btn-ghost" x-on:click="open = false">{{ __('messages.common.cancel') }}</button>
                <form method="POST" action="{{ $action }}">
                    @csrf
                    @if (strtoupper($method) !== 'POST')
                        @method($method)
                    @endif
                    <button type="submit" class="btn-danger">{{ $confirmLabel ?? __('messages.common.confirm') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
