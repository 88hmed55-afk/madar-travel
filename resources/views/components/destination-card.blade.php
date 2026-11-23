@props(['destination' => null, 'count' => null, 'variant' => 'feature'])

@include('components.helpers')

@if ($destination)
    @php
        $cover = $destination->coverMedia ?? null;
        $title = madar_field($destination, 'title');
        $summary = madar_field($destination, 'summary', app()->getLocale(), '');
        $country = $destination->city?->country ? madar_field($destination->city->country, 'name') : '';
        $slug = madar_field($destination, 'slug', app()->getLocale(), (string) $destination->slug);
        $overlay = in_array($variant, ['feature', 'wide', 'tall', 'compact'], true);
        $mediaPosition = madar_destination_media_position($cover, (string) $destination->slug, 'center');
        $ratio = match ($variant) {
            'tall' => 'aspect-[4/5] sm:aspect-[3/4]',
            'wide' => 'aspect-[16/10]',
            'compact' => 'aspect-[4/3] sm:aspect-[1/1]',
            default => 'aspect-[4/5]',
        };
    @endphp
    <a href="{{ route('destinations.show', $slug) }}"
       class="group {{ $overlay ? 'featured-destination-card' : 'travel-card' }} {{ $overlay ? $ratio : '' }} reveal {{ $overlay ? '' : 'block overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300' }}"
       style="--destination-media-position: {{ e($mediaPosition) }}; --stagger-index: {{ $loop->index ?? 0 }}"
       @if ($overlay) data-image-skeleton @endif>

        @if ($overlay)
            {{-- Full-bleed photo: absolute on every edge, never a shorter media box. --}}
            <span class="skeleton absolute inset-0" aria-hidden="true"></span>
            <x-responsive-image :image="$cover" :alt="$title"
                                :sizes="'(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw'"
                                class="featured-destination-card__image" />
            <span class="featured-destination-card__overlay" aria-hidden="true"></span>

            <div class="featured-destination-card__content {{ $variant === 'compact' ? '!p-4 sm:!p-5' : '!p-5 sm:!p-7' }}">
                @if ($country !== '')
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brass">{{ $country }}</p>
                @endif
                <h3 class="mt-1 font-bold text-white {{ $variant === 'compact' ? 'text-xs sm:text-sm' : 'text-lg sm:text-xl' }}">{{ $title }}</h3>
                @if ($summary !== '' && $variant !== 'compact')
                    <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-white/80">{{ $summary }}</p>
                @endif
                <div class="featured-destination-card__footer mt-2.5 flex items-center justify-between gap-2 text-xs font-semibold text-white">
                    @if ($count !== null)
                        <span class="rounded-full bg-white/15 px-2.5 py-0.5 text-[10px] backdrop-blur-sm sm:text-xs">{{ $count }} {{ __('messages.destinations.count') }}</span>
                    @else
                        <span></span>
                    @endif
                    <span class="featured-destination-card__cta size-7 rounded-full bg-brass/20 text-brass backdrop-blur-sm">
                        <span class="flip-icon text-xs" aria-hidden="true">&rarr;</span>
                    </span>
                </div>
            </div>
        @else
            {{-- Classic split layout (kept as a separate, intentional design). --}}
            <div class="relative overflow-hidden bg-sand {{ $ratio }}" data-image-skeleton>
                <div class="skeleton absolute inset-0"></div>
                <x-responsive-image :image="$cover" :alt="$title"
                                    :sizes="'(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw'"
                                    class="relative size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
                <span class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent transition-opacity duration-300 group-hover:opacity-90" aria-hidden="true"></span>
            </div>

            <div class="flex flex-1 flex-col p-4 bg-surface">
                @if ($country !== '')
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-accent">{{ $country }}</p>
                @endif
                <h3 class="mt-1 text-base font-bold text-heading group-hover:text-accent">{{ $title }}</h3>
                @if ($summary !== '')
                    <p class="muted mt-1 line-clamp-2 text-xs">{{ $summary }}</p>
                @endif
                <span class="mt-auto inline-flex items-center gap-1 pt-3 text-xs font-semibold text-accent">
                    {{ __('messages.common.view_details') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                </span>
            </div>
        @endif
    </a>
@endif
