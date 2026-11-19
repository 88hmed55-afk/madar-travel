@props(['destination' => null, 'count' => null, 'variant' => 'feature'])

@include('components.helpers')

@if ($destination)
    @php
        $cover = $destination->coverMedia ?? null;
        $title = madar_field($destination, 'title');
        $summary = madar_field($destination, 'summary', app()->getLocale(), '');
        $country = $destination->city?->country ? madar_field($destination->city->country, 'name') : '';
        $slug = madar_field($destination, 'slug', app()->getLocale(), (string) $destination->slug);
        $overlay = in_array($variant, ['feature', 'wide', 'tall'], true);
        $ratio = match ($variant) {
            'tall' => 'aspect-[4/5] sm:aspect-[3/4]',
            'wide' => 'aspect-[16/10]',
            'compact' => 'aspect-[4/3]',
            default => 'aspect-[4/5]',
        };
    @endphp
    <a href="{{ route('destinations.show', $slug) }}"
       class="group {{ $overlay ? 'editorial-card' : 'travel-card' }} reveal"
       style="--stagger-index: {{ $loop->index ?? 0 }}">

        <div class="relative overflow-hidden bg-sand {{ $ratio }}" data-image-skeleton>
            <div class="skeleton absolute inset-0"></div>
            <x-responsive-image :image="$cover" :alt="$title"
                                :sizes="'(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw'"
                                class="relative size-full" />
            <span class="absolute inset-0 bg-obsidian/10 transition-colors duration-300 group-hover:bg-transparent" aria-hidden="true"></span>
        </div>

        @if ($overlay)
            <div class="editorial-card-content">
                @if ($country !== '')
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-brass">{{ $country }}</p>
                @endif
                <h3 class="mt-1 text-lg font-bold text-white sm:text-xl">{{ $title }}</h3>
                @if ($summary !== '' && $variant !== 'compact')
                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-white/75">{{ $summary }}</p>
                @endif
                <div class="mt-3 flex items-center justify-between gap-2 text-xs font-semibold text-white">
                    @if ($count !== null)
                        <span class="rounded-full bg-ivory/15 px-2.5 py-1 backdrop-blur-sm">{{ $count }} {{ __('messages.destinations.count') }}</span>
                    @endif
                    <span class="inline-flex items-center gap-1">{{ __('messages.common.view_details') }} <span class="flip-icon" aria-hidden="true">&rarr;</span></span>
                </div>
            </div>
        @else
            <div class="flex flex-1 flex-col p-4">
                @if ($country !== '')
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-forest">{{ $country }}</p>
                @endif
                <h3 class="mt-1 text-base font-bold group-hover:text-forest">{{ $title }}</h3>
                @if ($summary !== '')
                    <p class="muted mt-1 line-clamp-2 text-xs">{{ $summary }}</p>
                @endif
                <span class="mt-auto inline-flex items-center gap-1 pt-3 text-xs font-semibold text-forest">
                    {{ __('messages.common.view_details') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                </span>
            </div>
        @endif
    </a>
@endif
