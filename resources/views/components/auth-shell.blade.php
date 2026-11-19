@props([
    'title' => '',
    'intro' => null,
    'image' => 'hero-secondary',
    'eyebrow' => null,
])

<section class="container-madar py-10 sm:py-14 lg:py-16">
    <div class="grid overflow-hidden border border-sand bg-surface shadow-lift lg:grid-cols-[0.88fr_1.12fr]"
         style="border-radius: var(--radius-card)">
        <div class="relative hidden min-h-[32rem] overflow-hidden bg-obsidian lg:block">
            <x-responsive-image :image="$image" :alt="''" sizes="(max-width: 1024px) 100vw, 44vw" class="size-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-obsidian via-obsidian/45 to-transparent" aria-hidden="true"></div>
            <x-orbit-mark animated class="absolute start-8 top-8 size-24 text-brass/70" />

            <div class="absolute inset-x-0 bottom-0 p-9 text-ivory">
                <p class="type-meta !text-brass">{{ __('messages.app.name') }}</p>
                <p class="type-editorial mt-4 !text-ivory">{{ __('messages.tagline') }}</p>
                <div class="orbit-rule mt-6 max-w-xs opacity-60"></div>
                <p class="mt-5 text-xs text-ivory/60">{{ __('messages.footer.built_for') }}</p>
            </div>
        </div>

        <div class="bg-surface p-6 sm:p-10 lg:p-12">
            @if ($eyebrow)
                <p class="eyebrow">{{ $eyebrow }}</p>
            @endif
            <h1 class="type-section mt-2">{{ $title }}</h1>
            @if ($intro)
                <p class="section-lede">{{ $intro }}</p>
            @endif
            <div class="orbit-rule my-7 opacity-70"></div>
            <div>{{ $slot }}</div>
        </div>
    </div>
</section>
