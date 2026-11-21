@php
    $flashMessages = [];
    if (session('success')) {
        $flashMessages[] = ['tone' => 'success', 'text' => session('success')];
    }
    if (session('error')) {
        $flashMessages[] = ['tone' => 'danger', 'text' => session('error')];
    }
@endphp

@if ($flashMessages)
    <div class="pointer-events-none fixed inset-x-4 top-4 z-[70] flex flex-col gap-2 sm:inset-x-auto sm:end-6 sm:w-full sm:max-w-sm"
         aria-live="polite"
         x-data="{ visible: true }"
         x-init="setTimeout(() => visible = false, 8000)"
         x-show="visible"
         x-transition.opacity.duration.200ms>
        @foreach ($flashMessages as $flash)
            <div class="pointer-events-auto flex items-start gap-3 border bg-obsidian p-4 text-ivory shadow-lift"
                 style="border-radius: var(--radius-card)"
                 :class="{{ \Illuminate\Support\Js::from($flash['tone'] === 'danger' ? 'border-clay/60' : 'border-brass/50') }}"
                 role="{{ $flash['tone'] === 'danger' ? 'alert' : 'status' }}">
                <span class="mt-0.5 inline-flex size-6 shrink-0 items-center justify-center rounded-full"
                      :class="{{ \Illuminate\Support\Js::from($flash['tone'] === 'danger' ? 'bg-clay/20 text-clay' : 'bg-brass/20 text-brass') }}"
                      aria-hidden="true">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                        @if ($flash['tone'] === 'danger')
                            <circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16.5h.01"/>
                        @else
                            <path d="m5 13 4 4L19 7"/>
                        @endif
                    </svg>
                </span>
                <p class="flex-1 text-sm leading-relaxed text-ivory/90">{{ $flash['text'] }}</p>
                <button type="button" class="shrink-0 p-1 text-ivory/50 transition hover:text-brass"
                        x-on:click="visible = false"
                        aria-label="{{ __('messages.common.close') }}">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>
        @endforeach
    </div>
@endif
