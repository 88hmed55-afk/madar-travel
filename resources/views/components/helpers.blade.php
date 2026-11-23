@php
    if (! function_exists('madar_field')) {
        /**
         * Resolve a translated value from an Eloquent model, a translation collection,
         * a locale-suffixed attribute (name_ar / name_en), or a plain array/object.
         */
        function madar_field($source, string $field, string $locale = '', ?string $fallback = null): string
        {
            $locale = $locale !== '' ? $locale : app()->getLocale();
            $fallback = $fallback ?? __('messages.common.not_available');
            $other = $locale === 'ar' ? 'en' : 'ar';
            $value = null;

            if ($source instanceof \Illuminate\Support\Collection || (is_object($source) && isset($source->translations))) {
                $collection = $source instanceof \Illuminate\Support\Collection ? $source : $source->translations;
                $preferred = null;
                $any = null;

                foreach ($collection as $translation) {
                    $any = $any ?? $translation;
                    if (($translation->locale ?? null) === $locale) {
                        $preferred = $translation;
                        break;
                    }
                }

                $chosen = $preferred ?? $any;
                if ($chosen && isset($chosen->{$field}) && $chosen->{$field} !== '') {
                    $value = $chosen->{$field};
                }
            }

            if ($value === null && is_object($source) && method_exists($source, 'translate')) {
                try {
                    $translated = $source->translate($locale);
                    if (is_array($translated)) {
                        $value = $translated[$field] ?? null;
                    } elseif (is_object($translated)) {
                        $value = $translated->{$field} ?? null;
                    }
                } catch (\Throwable $e) {
                    $value = null;
                }
            }

            if ($value === null && is_array($source)) {
                $value = $source[$field.'_'.$locale] ?? $source[$field] ?? $source[$field.'_'.$other] ?? null;
            } elseif ($value === null && is_object($source)) {
                foreach ([$field.'_'.$locale, $field, $field.'_'.$other] as $candidate) {
                    if (isset($source->{$candidate}) && $source->{$candidate} !== '') {
                        $value = $source->{$candidate};
                        break;
                    }
                }
            }

            return is_scalar($value) && (string) $value !== '' ? (string) $value : $fallback;
        }
    }

    if (! function_exists('madar_media_url')) {
        function madar_media_url($media): string
        {
            if (! $media || ! isset($media->path) || ($media->visibility ?? 'public') !== 'public') {
                return '';
            }

            $path = ltrim((string) $media->path, '/');

            // Curated MADAR media is stored as a manifest base path without a
            // width suffix. That base path is not a real file and would 404
            // when used directly as an image source, so resolve it to a
            // generated width variant before emitting the URL.
            if (str_starts_with($path, 'images/')) {
                if (function_exists('madar_image_key_from_path')) {
                    $key = madar_image_key_from_path($path);
                    if ($key !== null && $key !== '' && function_exists('madar_image')) {
                        $variant = madar_image($key, 960);
                        if ($variant !== '') {
                            return str_starts_with($variant, '/') ? $variant : '/'.ltrim($variant, '/');
                        }
                    }
                }

                // A path that already carries an extension points to a real
                // file; otherwise use the safe local fallback.
                if (preg_match('/\.[a-z0-9]+$/i', $path)) {
                    return '/'.$path;
                }

                return function_exists('madar_image_fallback') ? madar_image_fallback() : '/images/fallback.svg';
            }

            try {
                return \Illuminate\Support\Facades\Storage::disk($media->disk ?: 'public')->url($path);
            } catch (\Throwable $e) {
                return '';
            }
        }
    }

    if (! function_exists('madar_date_label')) {
        function madar_date_label($value, bool $withTime = false): string
        {
            if (! $value) {
                return __('messages.common.not_available');
            }

            try {
                $date = \Illuminate\Support\Carbon::parse($value);
                $format = app()->getLocale() === 'ar' ? 'd M Y' : 'd M Y';

                return $withTime ? $date->translatedFormat($format.' H:i') : $date->translatedFormat($format);
            } catch (\Throwable $e) {
                return (string) $value;
            }
        }
    }

    if (! function_exists('madar_destination_media_position')) {
        /**
         * Keep the interesting part of a destination photograph inside a
         * full-bleed card at every aspect ratio. Values are consumed as a CSS
         * custom property by .featured-destination-card__image.
         */
        function madar_destination_media_position($media = null, string $slug = '', string $fallback = 'center'): string
        {
            $key = '';

            if (is_string($media)) {
                $key = $media;
            } elseif (is_object($media) || is_array($media)) {
                $path = (string) (data_get($media, 'path') ?? '');
                if ($path !== '' && function_exists('madar_image_key_from_path')) {
                    $key = (string) (madar_image_key_from_path($path) ?? '');
                }
                if ($key === '' && $path !== '') {
                    $key = basename($path);
                }
            }

            $byImage = [
                'destination-sanaa' => 'center 38%',
                'destination-zanzibar' => 'center 55%',
                'destination-maldives' => 'center 52%',
                'destination-santorini' => 'center 45%',
                'destination-oman-desert' => 'center 50%',
                'destination-dubai' => 'center 45%',
                'destination-dubai-marina' => 'center 45%',
                'destination-riyadh' => 'center 45%',
                'destination-cairo' => 'center 42%',
                'destination-istanbul' => 'center 45%',
                'destination-cinque-terre' => 'center 48%',
            ];

            foreach ($byImage as $needle => $position) {
                if ($key !== '' && str_contains($key, $needle)) {
                    return $position;
                }
            }

            $bySlug = [
                'sanaa-old-city' => 'center 38%',
                'aden-coast' => 'center 55%',
                'jeddah' => 'center 50%',
                'makkah' => 'center 45%',
                'dubai' => 'center 45%',
                'abu-dhabi' => 'center 45%',
                'istanbul' => 'center 45%',
                'cairo' => 'center 42%',
                'petra' => 'center 48%',
                'bali' => 'center 52%',
                'bangkok' => 'center 48%',
                'paris' => 'center 45%',
            ];

            return $bySlug[$slug] ?? $fallback;
        }
    }

    if (! function_exists('madar_pill_class')) {
        function madar_pill_class($status): string
        {
            $status = strtolower(str_replace([' ', '_'], '-', (string) $status));

            if (str_contains($status, 'cancel') || str_contains($status, 'reject') || str_contains($status, 'fail') || str_contains($status, 'expire')) {
                return 'pill-danger';
            }
            if (str_contains($status, 'verify') || str_contains($status, 'confirm') || str_contains($status, 'approve') || str_contains($status, 'publish') || str_contains($status, 'paid') || str_contains($status, 'success')) {
                return 'pill-success';
            }
            if (str_contains($status, 'pending') || str_contains($status, 'review') || str_contains($status, 'hold') || str_contains($status, 'await') || str_contains($status, 'draft')) {
                return 'pill-warning';
            }
            if (str_contains($status, 'new') || str_contains($status, 'quoted') || str_contains($status, 'sent')) {
                return 'pill-info';
            }

            return 'pill-neutral';
        }
    }
@endphp
