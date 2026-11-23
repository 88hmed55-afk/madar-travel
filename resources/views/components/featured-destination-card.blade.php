@props([
    'destination' => null,
    'variant' => 'feature',
    'badge' => null,
    'badgeTone' => 'accent',
    'ctaStyle' => 'button',
    'fallback' => 'destination-santorini',
    'count' => null,
    'tall' => false,
    'stagger' => 0,
])

@include('components.helpers')

@if ($destination)
    @php
        $cover = $destination->coverMedia ?? $fallback;
        $title = madar_field($destination, 'title');
        $summary = madar_field($destination, 'summary', app()->getLocale(), '');
        $country = $destination->city?->country ? madar_field($destination->city->country, 'name') : '';
        $slug = madar_field($destination, 'slug', app()->getLocale(), (string) $destination->slug);
        $bestTime = madar_field($destination, 'best_time', app()->getLocale(), __('messages.common.not_available'));
        $mediaPosition = madar_destination_media_position($cover, (string) $destination->slug, 'center');
        $compact = $variant === 'compact';
        $minHeight = $compact ? '' : ($tall ? 'min-h-[320px]' : 'min-h-[280px] sm:min-h-0');
        $callerClass = trim($attributes->get('class', ''));
    @endphp
    <a href="{{ route('destinations.show', $slug) }}"
       class="featured-destination-card group {{ $compact ? 'aspect-[4/3]' : 'aspect-[16/10] sm:aspect-[16/9]' }} {{ $minHeight }} {{ $callerClass }}"
       style="--destination-media-position: {{ e($mediaPosition) }}; --stagger-index: {{ (int) $stagger }}"
       data-image-skeleton
       {{ $attributes->except(['class', 'style']) }}>
        <span class="skeleton absolute inset-0" aria-hidden="true"></span>
        <x-responsive-image :image="$cover" :alt="$title"
                            :sizes="'(max-width: 640px) 100vw, (max-width: 1024px) 58vw, 33vw'"
                            class="featured-destination-card__image" />

        <span class="featured-destination-card__overlay" aria-hidden="true"></span>

        <div class="featured-destination-card__content {{ $compact ? '!p-5' : '!p-6 sm:!p-8' }}">
            @if ($badge && ! $compact)
                <div class="flex items-start justify-between gap-2">
                    <span class="featured-destination-card__badge text-[11px] font-bold uppercase tracking-wider {{ $badgeTone === 'accent' ? 'featured-destination-card__badge--accent' : '' }}">{{ $badge }}</span>
                    <span class="featured-destination-card__badge font-mono text-xs text-white/90">{{ __('messages.hero.coordinate_label') }}</span>
                </div>
            @endif

            <div class="featured-destination-card__footer">
                @if (! $compact && $country !== '')
                    <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-brass">{{ $country }}</p>
                @endif

                @if ($compact)
                    <h4 class="mt-1 font-display text-lg font-bold text-white transition-colors group-hover:text-brass">{{ $title }}</h4>
                @else
                    <h3 class="mt-1.5 font-display text-2xl font-bold text-white sm:text-3xl">{{ $title }}</h3>
                    @if ($summary !== '')
                        <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-white/80 sm:text-sm">{{ $summary }}</p>
                    @endif
                @endif

                @if ($count !== null)
                    <span class="mt-3 inline-flex rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] font-semibold text-white backdrop-blur-sm sm:text-xs">
                        {{ $count }} {{ __('messages.destinations.count') }}
                    </span>
                @endif

                <div class="{{ $compact ? 'mt-2.5' : 'mt-4' }} flex items-center justify-between gap-3">
                    <span class="{{ $compact ? 'text-xs text-white/80' : 'text-xs font-semibold '.($ctaStyle === 'button' ? 'text-brass' : 'text-white/90') }}">
                        {{ __('messages.hero.best_time', ['period' => $bestTime]) }}
                    </span>

                    @if ($ctaStyle === 'button')
                        <span class="btn-primary btn-sm featured-destination-card__cta">
                            {{ __('messages.common.view_details') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </span>
                    @elseif ($ctaStyle === 'circle')
                        <span class="featured-destination-card__cta size-8 rounded-full bg-accent text-carbon transition-colors group-hover:bg-brass">
                            <span class="flip-icon text-xs font-bold" aria-hidden="true">&rarr;</span>
                        </span>
                    @else
                        <span class="featured-destination-card__cta gap-1 text-accent text-xs font-semibold">
                            <span>{{ __('messages.hero.explore') }}</span>
                            <span class="flip-icon" aria-hidden="true">&rarr;</span>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </a>
@endif
