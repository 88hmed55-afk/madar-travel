@props(['package' => null, 'variant' => 'standard'])

@include('components.helpers')

@if ($package)
    @php
        $cover = null;
        foreach (($package->media ?? collect()) as $medium) {
            $candidate = $medium->media ?? null;
            if ($candidate && $candidate->path) {
                $cover = $candidate;
                if ($medium->is_cover) { break; }
            }
        }
        if (!$cover && $package->destination) {
            $cover = $package->destination->coverMedia ?? null;
        }

        $title = madar_field($package, 'title');
        $summary = madar_field($package, 'summary', app()->getLocale(), '');
        $destinationTitle = $package->destination ? madar_field($package->destination, 'title') : '';

        $departure = null;
        if ($package->nearest_departure ?? null) {
            $departure = $package->nearest_departure;
        } elseif (isset($package->departures) && is_iterable($package->departures)) {
            $departure = collect($package->departures)
                ->where('sale_open', true)
                ->where('status', 'scheduled')
                ->sortBy('starts_at')
                ->first();
        }

        $activePrice = null;
        if ($departure && isset($departure->prices) && is_iterable($departure->prices)) {
            $activePrice = collect($departure->prices)->where('is_active', true)->sortBy('price')->first();
        }
        $currencyCode = $activePrice ? data_get($activePrice, 'currency.code') : null;
        $inventory = $departure->inventory ?? null;
        $seatsLeft = $inventory ? max(0, (int) $inventory->total_capacity - (int) $inventory->held_count - (int) $inventory->confirmed_count) : null;
        $demoMode = function_exists('madar_setting') && madar_setting('demo_content_enabled', false);
        $wide = $variant === 'wide';
    @endphp

    <a href="{{ route('packages.show', madar_field($package, 'slug', app()->getLocale(), (string) $package->slug)) }}"
       class="travel-card group reveal" style="--stagger-index: {{ $loop->index ?? 0 }}">

        <div class="relative overflow-hidden bg-sand {{ $wide ? 'aspect-[16/9]' : 'aspect-[16/10]' }}" data-image-skeleton>
            <div class="skeleton absolute inset-0"></div>
            <x-responsive-image :image="$cover" :alt="$title"
                                :sizes="'(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw'"
                                class="relative size-full object-cover transition-transform duration-700 ease-out group-hover:scale-105" />
            <div class="absolute inset-x-0 top-0 flex items-start justify-between gap-2 p-3">
                @if ($package->is_featured)
                    <span class="rounded-full bg-gradient-to-r from-amber-500 to-amber-600 px-3 py-1 text-[10px] font-black uppercase tracking-wider text-black shadow-md">{{ __('messages.home.featured_packages') }}</span>
                @else
                    <span></span>
                @endif
                @if ($demoMode)
                    <span class="badge-demo bg-surface/90">{{ __('messages.common.demo') }}</span>
                @endif
            </div>
            @if ($seatsLeft !== null && $seatsLeft <= 6)
                <span class="absolute bottom-3 start-3 rounded-full bg-red-600/90 px-2.5 py-1 text-[10px] font-bold text-white shadow-sm">
                    {{ $seatsLeft }} {{ __('messages.packages.seats_left') }}
                </span>
            @endif
        </div>

        <div class="flex flex-1 flex-col p-5 sm:p-6">
            @if ($destinationTitle !== '')
                <p class="flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-[0.14em] text-accent">
                    <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    {{ $destinationTitle }}
                </p>
            @endif
            <h3 class="mt-1.5 text-base font-bold leading-snug text-heading group-hover:text-accent transition-colors duration-200">{{ $title }}</h3>
            @if ($summary !== '')
                <p class="muted mt-2 line-clamp-2 text-xs leading-relaxed">{{ $summary }}</p>
            @endif

            <div class="mt-4 flex flex-wrap items-center gap-2 text-[11px] text-muted">
                <span class="chip !py-1">
                    <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    {{ $package->duration_days }} {{ __('messages.common.days') }} / {{ $package->duration_nights }} {{ __('messages.packages.nights') }}
                </span>
                @if ($departure)
                    <span class="chip !py-1">
                        <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                        {{ madar_date_label($departure->starts_at) }}
                    </span>
                @endif
            </div>

            <div class="mt-auto flex items-end justify-between gap-3 border-t border-border-card pt-4">
                <div>
                    @if ($activePrice && $currencyCode)
                        <x-price :amount="$activePrice->price" :currency="$currencyCode" />
                        <p class="text-[10px] text-muted">{{ __('messages.common.per_person') }}{{ $demoMode ? ' · '.__('messages.common.demo_price') : '' }}</p>
                    @else
                        <x-price :amount="null" />
                    @endif
                </div>
                <span class="inline-flex size-9 items-center justify-center rounded-full bg-accent/15 text-accent transition-transform duration-200 group-hover:scale-110" aria-hidden="true">
                    <svg class="size-4 flip-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                </span>
            </div>
        </div>
    </a>
@endif
