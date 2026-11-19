@props(['items' => []])

<div class="divide-y divide-sand overflow-hidden rounded-sm border border-sand bg-surface"
     x-data="{ open: null }">
    @forelse ($items as $index => $item)
        @php
            $question = is_array($item) ? ($item['question'] ?? '') : (string) $item;
            $answer = is_array($item) ? ($item['answer'] ?? '') : '';
        @endphp
        <div>
            <h3>
                <button type="button"
                        class="flex w-full items-center justify-between gap-4 px-5 py-4 text-start font-semibold text-primary transition hover:bg-canvas"
                        aria-controls="accordion-panel-{{ $loop->index }}"
                        x-bind:aria-expanded="open === {{ $loop->index }} ? 'true' : 'false'"
                        x-on:click="open = open === {{ $loop->index }} ? null : {{ $loop->index }}">
                    <span>{{ $question }}</span>
                    <svg class="size-5 shrink-0 text-forest transition-transform duration-200"
                         :class="open === {{ $loop->index }} ? 'rotate-180' : ''"
                         viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m6 9 6 6 6-6"/>
                    </svg>
                </button>
            </h3>
            <div id="accordion-panel-{{ $loop->index }}"
                 x-show="open === {{ $loop->index }}"
                 x-transition.opacity.duration.150ms
                 class="whitespace-pre-line px-5 pb-5 text-sm leading-relaxed text-muted">
                {{ $answer }}
            </div>
        </div>
    @empty
        <p class="p-5 muted">{{ __('messages.common.no_data') }}</p>
    @endforelse
</div>
