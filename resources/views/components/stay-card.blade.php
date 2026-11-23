@props([
    'hotel' => null,
    'variant' => 'feature',
    'position' => 'center',
    'priority' => false,
])

@include('components.helpers')

@if ($hotel)
    @php
        $isFeature = $variant === 'feature';
        $locale = app()->getLocale();

        $name = madar_field($hotel, 'name', $locale, '');
        $city = $hotel->city ? madar_field($hotel->city, 'name', $locale, '') : '';
        $countrySource = $hotel->country ?: ($hotel->city ? $hotel->city->country : null);
        $country = $countrySource ? madar_field($countrySource, 'name', $locale, '') : '';
        $locationParts = array_values(array_filter([$city, $country], fn ($part) => $part !== ''));
        $location = implode(__('messages.common.location_separator'), $locationParts);

        $description = madar_field($hotel, 'description', $locale, '');
        $rating = $hotel->rating;
        $roomType = $hotel->offer ? $hotel->offer->room_type : null;
        $offerId = $hotel->offer ? $hotel->offer->id : null;

        $detailsRoute = $offerId && \Illuminate\Support\Facades\Route::has('hotels.show')
            ? route('hotels.show', $offerId)
            : null;
        $quoteRoute = \Illuminate\Support\Facades\Route::has('contact.create') ? route('contact.create') : null;
        $primaryHref = $detailsRoute ?: ($quoteRoute ?: '#');
        $primaryLabel = $detailsRoute ? __('messages.cta.stay') : __('messages.common.request_quote');
        $currencyCode = $hotel->currency ? $hotel->currency->code : config('madar.base_currency', 'YER');

        // Only values already present in hotel_profiles.amenities are rendered.
        $amenityItems = [];
        foreach ((array) ($hotel->amenities ?? []) as $amenity) {
            if (! is_string($amenity) || trim($amenity) === '') {
                continue;
            }

            $value = trim($amenity);
            $normalized = strtolower(str_replace([' ', '-'], '_', $value));
            $key = \Illuminate\Support\Facades\Lang::has('messages.hotels.amenity.'.$normalized)
                ? $normalized
                : \Illuminate\Support\Str::slug($value, '_');
            $translationKey = 'messages.hotels.amenity.'.$key;
            $amenityItems[] = \Illuminate\Support\Facades\Lang::has($translationKey) ? __($translationKey) : $value;
        }
        $amenityItems = array_values(array_unique($amenityItems));
        if (! $isFeature) {
            $amenityItems = array_slice($amenityItems, 0, 3);
        }
    @endphp

    <article class="stay-card {{ $isFeature ? 'stay-card--feature' : 'stay-card--grid' }}"
             style="--media-position: {{ e($position) }}">
        <div class="stay-card__media">
            <x-responsive-image :image="$hotel->coverMedia ?? 'hotel-grand-lobby'"
                                :alt="$name"
                                :sizes="$isFeature
                                    ? '(max-width: 1023px) 100vw, 58vw'
                                    : '(max-width: 639px) 100vw, (max-width: 1023px) 50vw, 25vw'"
                                :priority="$priority"
                                class="stay-card__image" />

            @unless ($isFeature)
                <div class="stay-card__media-shade" aria-hidden="true"></div>
                @if ($rating !== null)
                    <div class="stay-card__media-badges">
                        <span class="stay-card__chip stay-card__chip--accent">
                            <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                            </svg>
                            <span dir="ltr">{{ $rating }}</span>
                        </span>
                    </div>
                @endif
                @if ($location !== '')
                    <div class="stay-card__media-footer">
                        <span class="stay-card__chip !border-white/20 !bg-carbon/70 !text-white">{{ $location }}</span>
                    </div>
                @endif
            @endunless
        </div>

        <div class="stay-card__panel">
            {{-- 1 — Identity --}}
            <div class="stay-card__group">
                @if ($isFeature)
                    <p class="stay-card__group-title">{{ __('messages.hotels.show.property') }}</p>
                @endif
                <h3 class="stay-card__title">{{ $name }}</h3>
                @if ($location !== '')
                    <p class="stay-card__location">
                        <svg class="size-3.5 shrink-0 text-accent" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path d="M12 2a8 8 0 0 0-8 8c0 5.25 8 12 8 12s8-6.75 8-12a8 8 0 0 0-8-8Z" />
                            <circle cx="12" cy="10" r="2.5" />
                        </svg>
                        <span>{{ $location }}</span>
                    </p>
                @endif
                @if ($rating !== null || $roomType)
                    <div class="stay-card__meta">
                        @if ($rating !== null)
                            <span class="stay-card__chip stay-card__chip--accent">
                                <svg class="size-3 text-accent" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                </svg>
                                <span>{{ $rating }} / 5 {{ __('messages.common.stars') }}</span>
                            </span>
                        @endif
                        @if ($roomType)
                            <span class="stay-card__chip">{{ __('messages.hotels.show.room_type') }}: {{ $roomType }}</span>
                        @endif
                    </div>
                @endif
            </div>

            {{-- 2 — Description --}}
            @if ($description !== '')
                <div class="stay-card__group">
                    @if ($isFeature)
                        <p class="stay-card__group-title">{{ __('messages.common.overview') }}</p>
                    @endif
                    <p class="stay-card__description {{ $isFeature ? '' : 'line-clamp-2' }}">{{ $description }}</p>
                </div>
            @endif

            {{-- 3 — Amenities — real database values only --}}
            @if (count($amenityItems) > 0)
                <div class="stay-card__group">
                    @if ($isFeature)
                        <p class="stay-card__group-title">{{ __('messages.stays.amenities') }}</p>
                    @endif
                    <ul class="stay-card__amenities">
                        @foreach ($amenityItems as $amenity)
                            <li class="stay-card__amenity"><span>{{ $amenity }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- 4 — Price: amount, currency, basis and honest demo note --}}
            <div class="stay-card__group">
                @if ($isFeature)
                    <p class="stay-card__group-title">{{ __('messages.common.price_from') }}</p>
                @endif
                <div class="stay-card__price">
                    <div class="stay-card__price-main">
                        @unless ($isFeature)
                            <span class="stay-card__price-label">{{ __('messages.common.price_from') }} · {{ __('messages.common.per_night') }}</span>
                        @endunless
                        <span class="stay-card__price-value">
                            <x-price :amount="$hotel->price_from" :currency="$currencyCode" :estimated="true" />
                        </span>
                        @if ($isFeature)
                            <span class="text-xs text-muted">{{ __('messages.common.per_night') }}</span>
                        @endif
                    </div>
                    <p class="stay-card__note">{{ __('messages.stays.note') }}</p>
                </div>
            </div>

            {{-- 5 — Action --}}
            <div class="stay-card__group">
                <div class="stay-card__actions">
                    <a href="{{ $primaryHref }}" class="btn-primary">
                        <span>{{ $primaryLabel }}</span>
                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </a>
                    @if ($isFeature && $detailsRoute && $quoteRoute)
                        <a href="{{ $quoteRoute }}" class="btn border border-border-card text-heading hover:border-accent hover:text-accent">
                            {{ __('messages.common.request_quote') }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </article>
@endif
