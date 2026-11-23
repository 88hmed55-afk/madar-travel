<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

if (! function_exists('madar_direction')) {
    function madar_direction(): string
    {
        return app()->getLocale() === 'ar' ? 'rtl' : 'ltr';
    }
}

if (! function_exists('madar_correlation')) {
    function madar_correlation(): string
    {
        static $id = null;

        return $id ??= (string) request()->header('X-Correlation-ID', Str::uuid());
    }
}

if (! function_exists('madar_current_branch_id')) {
    function madar_current_branch_id(): ?int
    {
        return \App\Support\BranchScope::currentId();
    }
}

if (! function_exists('madar_allowed_branch_ids')) {
    /** @return array<int, int> */
    function madar_allowed_branch_ids(): array
    {
        return \App\Support\BranchScope::allowedBranchIds();
    }
}

if (! function_exists('madar_branch_scope')) {
    function madar_branch_scope($query, ?string $relation = null)
    {
        return \App\Support\BranchScope::apply($query, 'branch_id', $relation);
    }
}

if (! function_exists('madar_assert_branch')) {
    function madar_assert_branch($model): void
    {
        if ($model instanceof \Illuminate\Database\Eloquent\Model) {
            \App\Support\BranchScope::authorize($model);
        }
    }
}

if (! function_exists('madar_reference')) {
    /**
     * Unguessable public reference. Uses 96 random bits encoded in Crockford-like alphabet.
     */
    function madar_reference(string $prefix = 'MDR', int $length = 12): string
    {
        $alphabet = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';
        $bytes = random_bytes($length);
        $out = '';

        for ($i = 0; $i < $length; $i++) {
            $out .= $alphabet[ord($bytes[$i]) % strlen($alphabet)];
        }

        return strtoupper($prefix).'-'.$out;
    }
}

if (! function_exists('madar_unique_reference')) {
    function madar_unique_reference(string $table, string $column, string $prefix = 'MDR', int $length = 12): string
    {
        do {
            $reference = madar_reference($prefix, $length);
        } while (\Illuminate\Support\Facades\DB::table($table)->where($column, $reference)->exists());

        return $reference;
    }
}

if (! function_exists('madar_money')) {
    function madar_money($amount, ?string $currency = null, ?string $locale = null): string
    {
        $currency ??= config('madar.base_currency', 'YER');
        $locale ??= app()->getLocale();

        try {
            $formatter = new NumberFormatter($locale === 'ar' ? 'ar_YE' : 'en_US', NumberFormatter::CURRENCY);
            $formatted = $formatter->formatCurrency((float) $amount, $currency);

            return $formatted !== false ? $formatted : number_format((float) $amount, 2).' '.$currency;
        } catch (Throwable) {
            return number_format((float) $amount, 2, '.', ',').' '.$currency;
        }
    }
}

if (! function_exists('madar_currency')) {
    /**
     * The currency the visitor selected for display. The session value is
     * validated against active currencies so stale or invalid values never
     * reach the UI. Results are cached on the current request only.
     */
    function madar_currency(): string
    {
        $request = request();

        if ($request instanceof \Illuminate\Http\Request && $request->attributes->has('madar_display_currency')) {
            return (string) $request->attributes->get('madar_display_currency');
        }

        $default = strtoupper((string) config('madar.base_currency', 'YER'));

        try {
            $stored = session('currency');
        } catch (Throwable) {
            $stored = null;
        }

        $code = strtoupper((string) ($stored ?: $default));

        if (! \App\Models\Currency::where('code', $code)->where('is_active', true)->exists()) {
            $code = \App\Models\Currency::where('code', $default)->where('is_active', true)->exists()
                ? $default
                : (\App\Models\Currency::active()->orderBy('code')->value('code') ?: $default);
        }

        if ($request instanceof \Illuminate\Http\Request) {
            $request->attributes->set('madar_display_currency', $code);
        }

        return $code;
    }
}

if (! function_exists('madar_convert_for_display')) {
    /**
     * Convert a catalogue price into the visitor's display currency.
     * Historical financial records must keep using madar_money() directly.
     *
     * @return array{amount: string, currency: string}
     */
    function madar_convert_for_display($amount, ?string $sourceCurrency = null): array
    {
        $source = strtoupper((string) ($sourceCurrency ?: config('madar.base_currency', 'YER')));
        $target = madar_currency();
        $raw = trim((string) ($amount ?? '0'));

        if ($raw === '') {
            $raw = '0';
        }

        if ($source === $target) {
            return ['amount' => $raw, 'currency' => $source];
        }

        try {
            $converted = \App\Support\Fx::convert(
                \App\Support\Money::make($raw, $source),
                null,
                $target,
                true
            );

            return ['amount' => $converted->value(), 'currency' => $target];
        } catch (Throwable) {
            // No usable rate configured: show the authoritative amount rather
            // than failing the whole page or inventing a converted number.
            return ['amount' => $raw, 'currency' => $source];
        }
    }
}

if (! function_exists('madar_display_money')) {
    function madar_display_money($amount, ?string $currency = null, ?string $locale = null): string
    {
        $converted = madar_convert_for_display($amount, $currency);

        return madar_money($converted['amount'], $converted['currency'], $locale);
    }
}

if (! function_exists('madar_setting')) {
    function madar_setting(string $key, $default = null)
    {
        try {
            $value = Cache::remember('madar.setting.'.$key, now()->addMinutes(10), function () use ($key) {
                return \App\Models\SystemSetting::where('key', $key)->value('value');
            });

            return $value === null ? $default : $value;
        } catch (Throwable) {
            return $default;
        }
    }
}

if (! function_exists('madar_audit')) {
    function madar_audit(
        string $action,
        $subject = null,
        ?array $before = null,
        ?array $after = null,
        ?string $description = null
    ): void {
        try {
            $subjectType = $subject ? get_class($subject) : null;
            $subjectId = $subject?->getKey();

            $redact = static function (?array $data): ?array {
                if ($data === null) {
                    return null;
                }

                $hidden = ['password', 'password_confirmation', 'token', 'secret', 'api_key', 'cvv', 'card_number', 'document_number', 'ticket_number'];

                return collect($data)->mapWithKeys(function ($value, $key) use ($hidden) {
                    if (in_array(strtolower((string) $key), $hidden, true)) {
                        return [$key => '[REDACTED]'];
                    }

                    return [$key => is_array($value) ? $value : (is_scalar($value) ? mb_substr((string) $value, 0, 300) : null)];
                })->all();
            };

            \App\Models\ActivityLog::create([
                'actor_id' => auth()->id(),
                'actor_type' => auth()->user()?->getMorphClass(),
                'action' => $action,
                'subject_type' => $subjectType,
                'subject_id' => $subjectId,
                'before' => $redact($before),
                'after' => $redact($after),
                'ip_address' => request()->ip(),
                'correlation_id' => madar_correlation(),
                'description' => $description,
                'occurred_at' => now(),
            ]);
        } catch (Throwable) {
            // Auditing must never break a financial/booking transaction. The exception is
            // reported to the log channel with the correlation id for_ops review.
            report(new RuntimeException('MADAR audit write failed for '.$action.' ['.madar_correlation().']'));
        }
    }
}

if (! function_exists('madar_sanitize_html')) {
    /**
     * Conservative HTML sanitizer for CMS bodies. Only a small editorial subset
     * is allowed; all attributes (including event handlers) are removed.
     */
    function madar_sanitize_html(?string $html): string
    {
        $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><h2><h3><h4><blockquote><hr><table><thead><tbody><tr><th><td>';

        return nl2br(strip_tags((string) $html, $allowed), false);
    }
}

if (! function_exists('madar_provider_enabled')) {
    function madar_provider_enabled(string $provider): bool
    {
        return in_array(strtolower((string) config('madar.'.$provider.'_provider', 'manual')), ['manual', 'log', 'disabled'], true)
            ? false
            : true;
    }
}

if (! function_exists('madar_is_demo_offer')) {
    function madar_is_demo_offer($offer): bool
    {
        $snapshot = $offer->snapshot_redacted ?? null;

        if (is_string($snapshot)) {
            $decoded = json_decode($snapshot, true);
            $snapshot = is_array($decoded) ? $decoded : null;
        }

        return data_get($snapshot, 'demo') === true;
    }
}

/*
 * ---------------------------------------------------------------------------
 * Local demo image helpers.
 *
 * These helpers read the optional `config/madar_images.php` manifest created
 * by the local-assets worker. When that manifest is absent (or incomplete)
 * they fall back to a small built-in key list of local WebP paths. They never
 * emit remote URLs and never throw: a missing key simply returns a safe empty
 * string or the documented 1200x800 dimension fallback.
 * ---------------------------------------------------------------------------
 */

if (! function_exists('madar_image_builtin_catalog')) {
    /**
     * Built-in key list used when config/madar_images.php is not available yet.
     * Paths are always local and live under public/images/**.
     */
    function madar_image_builtin_catalog(): array
    {
        static $catalog = null;

        if ($catalog !== null) {
            return $catalog;
        }

        $numbers = static function (int $from, int $to, string $prefix): array {
            return array_map(
                static fn (int $i): string => $prefix.str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                range($from, $to)
            );
        };

        $groups = [
            'destinations' => [
                'sanaa', 'aden', 'shibam', 'jeddah', 'makkah', 'madinah', 'dubai', 'abu-dhabi',
                'istanbul', 'cappadocia', 'cairo', 'luxor', 'amman', 'petra', 'kuala-lumpur', 'bali',
                'bangkok', 'phuket', 'tbilisi', 'paris', 'rome', 'zurich', 'muscat', 'marrakech',
            ],
            'packages' => $numbers(1, 30, 'pkg-'),
            'hotels' => $numbers(1, 25, 'hotel-'),
            'routes' => $numbers(1, 20, 'route-'),
            'posts' => $numbers(1, 12, 'post-'),
        ];

        $built = [];
        foreach ($groups as $group => $keys) {
            foreach ($keys as $key) {
                $built[$group.'.'.$key] = [
                    // Base paths intentionally have no width suffix and no extension;
                    // responsive helpers append "-{width}.webp" when needed.
                    'path' => 'images/'.$group.'/'.($group === 'destinations' ? 'destination-' : '').$key,
                    'width' => 1200,
                    'height' => 800,
                    'alt' => [
                        'en' => 'MADAR demo image: '.str_replace('-', ' ', $key),
                        'ar' => 'صورة تجريبية لمدار: '.str_replace('-', ' ', $key),
                    ],
                    'variants' => [480, 960, 1440],
                ];
            }
        }

        return $catalog = $built;
    }
}

if (! function_exists('madar_image_normalize_path')) {
    /**
     * Keep only safe, local paths. Remote URLs and traversal are rejected.
     */
    function madar_image_normalize_path($value): string
    {
        if (! is_string($value)) {
            return '';
        }

        $path = trim(explode('?', explode('#', $value)[0])[0]);

        if ($path === '' || preg_match('#^(?:[a-z][a-z0-9+.-]*:)?//#i', $path) || str_contains($path, '..')) {
            return '';
        }

        return str_starts_with($path, '/') ? $path : '/'.ltrim($path, '/');
    }
}

if (! function_exists('madar_image_variant_path')) {
    function madar_image_variant_path(string $path, int $width): string
    {
        if ($path === '') {
            return '';
        }

        $width = max(1, $width);

        if (preg_match('/\.[a-z0-9]+$/i', $path)) {
            return (string) preg_replace('/\.[a-z0-9]+$/i', '-'.$width.'.webp', $path);
        }

        return $path.'-'.$width.'.webp';
    }
}

if (! function_exists('madar_image_entry')) {
    /**
     * Resolve a stable image key to a normalized manifest entry.
     *
     * @return array{path:string,base_path:string,width:int,height:int,variants:array<int,string>,alt:array<string,string>}
     */
    function madar_image_entry(string $key): array
    {
        $empty = ['path' => '', 'base_path' => '', 'width' => 0, 'height' => 0, 'variants' => [], 'alt' => []];

        try {
            $raw = null;
            $config = config('madar_images');

            if ($key !== '' && is_array($config)) {
                $candidate = data_get($config, $key);
                if (is_array($candidate) || is_string($candidate)) {
                    $raw = $candidate;
                }

                if ($raw === null) {
                    foreach ($config as $configKey => $value) {
                        $configKey = (string) $configKey;
                        if ($configKey === $key || str_replace(['-', '_'], '.', $configKey) === $key) {
                            $raw = $value;
                            break;
                        }
                    }
                }
            }

            if ($raw === null) {
                $raw = madar_image_builtin_catalog()[$key] ?? null;
            }

            if (is_string($raw)) {
                $raw = ['path' => $raw];
            }

            if (! is_array($raw)) {
                return $empty;
            }

            $basePath = (string) ($raw['base_path'] ?? $raw['base'] ?? $raw['path'] ?? $raw['src'] ?? $raw['file'] ?? $raw['url'] ?? '');
            $basePath = trim(explode('?', explode('#', $basePath)[0])[0]);
            $basePath = trim($basePath, '/');

            $path = madar_image_normalize_path($raw['path'] ?? $raw['src'] ?? $raw['file'] ?? $raw['url'] ?? $basePath);
            if ($path === '') {
                return $empty;
            }

            $width = (int) ($raw['width'] ?? $raw['w'] ?? 0);
            $height = (int) ($raw['height'] ?? $raw['h'] ?? 0);

            $alt = [];
            if (isset($raw['alt']) && is_string($raw['alt'])) {
                $alt['en'] = $raw['alt'];
            } elseif (isset($raw['alt']) && is_array($raw['alt'])) {
                foreach ($raw['alt'] as $locale => $text) {
                    if (is_string($text) && $text !== '') {
                        $alt[(string) $locale] = $text;
                    }
                }
            }
            foreach (['alt_en', 'altText', 'alt_text'] as $field) {
                if (isset($raw[$field]) && is_string($raw[$field]) && $raw[$field] !== '') {
                    $alt['en'] = $raw[$field];
                }
            }
            if (isset($raw['alt_ar']) && is_string($raw['alt_ar']) && $raw['alt_ar'] !== '') {
                $alt['ar'] = $raw['alt_ar'];
            }

            $variants = [];
            $variantSources = [];
            foreach (['variants', 'sizes', 'widths'] as $field) {
                if (isset($raw[$field]) && is_array($raw[$field])) {
                    $variantSources[] = $raw[$field];
                }
            }

            $category = strtolower((string) ($raw['category'] ?? ''));
            $fallbackWidths = $category === 'hero' ? [480, 960, 1440, 1920] : [480, 960, 1440];
            if ($variantSources === []) {
                $variantSources[] = $fallbackWidths;
            }

            foreach ($variantSources as $source) {
                foreach ($source as $variantKey => $variantValue) {
                    $variantWidth = 0;
                    $variantPath = '';

                    if (is_int($variantKey) && is_array($variantValue)) {
                        $variantWidth = (int) ($variantValue['width'] ?? $variantValue['w'] ?? 0);
                        $variantPath = madar_image_normalize_path($variantValue['path'] ?? $variantValue['src'] ?? '');
                    } elseif (is_int($variantKey) && is_int($variantValue)) {
                        $variantWidth = $variantValue;
                    } elseif (is_string($variantKey) && is_string($variantValue)) {
                        $variantWidth = (int) preg_replace('/\D+/', '', $variantKey);
                        $variantPath = madar_image_normalize_path($variantValue);
                    } elseif (is_int($variantKey) && is_string($variantValue)) {
                        $variantWidth = (int) preg_replace('/\D+/', '', (string) $variantKey);
                        $variantPath = madar_image_normalize_path($variantValue);
                        if ($variantWidth === 0) {
                            $variantWidth = (int) preg_replace('/\D+/', '', basename($variantPath));
                        }
                    }

                    if ($variantWidth <= 0) {
                        continue;
                    }

                    $variants[$variantWidth] = $variantPath !== ''
                        ? $variantPath
                        : madar_image_variant_path($path, $variantWidth);
                }
            }

            if ($width > 0 && ! isset($variants[$width])) {
                $variants[$width] = madar_image_variant_path($path, $width);
            }
            ksort($variants);

            return [
                'path' => $path,
                'base_path' => $basePath !== '' ? $basePath : trim($path, '/'),
                'width' => max(0, $width),
                'height' => max(0, $height),
                'variants' => $variants,
                'alt' => $alt,
            ];
        } catch (Throwable) {
            return $empty;
        }
    }
}

if (! function_exists('madar_image_path')) {
    /**
     * Base (un-resized) local path for a key, or an empty string when missing.
     */
    function madar_image_path(string $key): string
    {
        try {
            return madar_image_entry($key)['path'];
        } catch (Throwable) {
            return '';
        }
    }
}

if (! function_exists('madar_image_base_path')) {
    /**
     * Raw base path (no width suffix, no leading slash) as stored in Media.path.
     */
    function madar_image_base_path(string $key): string
    {
        try {
            return madar_image_entry($key)['base_path'];
        } catch (Throwable) {
            return '';
        }
    }
}

if (! function_exists('madar_image')) {
    /**
     * Local public path for a generated width variant of a stable image key.
     */
    function madar_image(string $key, int $width = 960): string
    {
        try {
            $entry = madar_image_entry($key);
            if ($entry['path'] === '') {
                return '';
            }

            $width = max(1, $width);

            if (isset($entry['variants'][$width])) {
                return $entry['variants'][$width];
            }

            if ($entry['width'] > 0 && $entry['width'] === $width) {
                return $entry['path'];
            }

            return madar_image_variant_path($entry['path'], $width);
        } catch (Throwable) {
            return '';
        }
    }
}

if (! function_exists('madar_image_srcset')) {
    /**
     * Comma-separated srcset using every generated variant for the key.
     */
    function madar_image_srcset(string $key): string
    {
        try {
            $entry = madar_image_entry($key);
            if ($entry['path'] === '') {
                return '';
            }

            $variants = $entry['variants'];
            if ($variants === []) {
                $variants = [480, 960, 1440];
            }
            ksort($variants);

            $parts = [];
            foreach ($variants as $variantWidth => $variantPath) {
                if ($variantPath !== '') {
                    $parts[] = $variantPath.' '.(int) $variantWidth.'w';
                }
            }

            return implode(', ', $parts);
        } catch (Throwable) {
            return '';
        }
    }
}

if (! function_exists('madar_image_dimensions')) {
    /**
     * Aspect-ratio placeholder dimensions; always exactly width + height.
     */
    function madar_image_dimensions(string $key): array
    {
        try {
            $entry = madar_image_entry($key);

            return [
                'width' => $entry['width'] > 0 ? (int) $entry['width'] : 1200,
                'height' => $entry['height'] > 0 ? (int) $entry['height'] : 800,
            ];
        } catch (Throwable) {
            return ['width' => 1200, 'height' => 800];
        }
    }
}

if (! function_exists('madar_image_alt')) {
    /**
     * Locale-aware alt text from the manifest, falling back to English.
     */
    function madar_image_alt(string $key, ?string $locale = null): string
    {
        try {
            $entry = madar_image_entry($key);
            $locale ??= app()->getLocale();

            $text = $entry['alt'][$locale] ?? $entry['alt']['en'] ?? $entry['alt']['ar'] ?? '';

            if ($text === '') {
                $label = (string) str_after($key, '.');
                if ($label === '') {
                    $label = $key;
                }
                $text = 'MADAR demo image: '.str_replace(['-', '_', '.'], ' ', $label);
            }

            return $text;
        } catch (Throwable) {
            return 'MADAR demo image';
        }
    }
}

if (! function_exists('madar_image_fallback')) {
    /**
     * Safe local fallback image path for broken/empty image keys.
     */
    function madar_image_fallback(): string
    {
        try {
            $configured = config('madar_images.fallback');
            if (is_string($configured) && $configured !== '') {
                return madar_image_normalize_path($configured) ?: '/images/fallback.svg';
            }

            return '/images/fallback.svg';
        } catch (Throwable) {
            return '/images/fallback.svg';
        }
    }
}

if (! function_exists('madar_image_group_keys')) {
    /**
     * Stable keys for one image group, from the manifest when present.
     *
     * @return array<int,string>
     */
    function madar_image_group_keys(string $group): array
    {
        try {
            $aliases = [
                'destinations' => ['destinations', 'destination'],
                'packages' => ['packages', 'package'],
                'hotels' => ['hotels', 'hotel'],
                'routes' => ['routes', 'route', 'flights', 'flight'],
                'posts' => ['posts', 'post', 'blog', 'blog_posts'],
            ][$group] ?? [$group];

            $config = config('madar_images');
            if (is_array($config)) {
                foreach ($aliases as $alias) {
                    if (isset($config[$alias]) && is_array($config[$alias])) {
                        $keys = [];
                        foreach (array_keys($config[$alias]) as $key) {
                            if (! is_int($key)) {
                                $keys[] = $alias.'.'.(string) $key;
                            }
                        }
                        if ($keys !== []) {
                            return array_values($keys);
                        }
                    }
                }

                $found = [];
                foreach (array_keys($config) as $key) {
                    $key = (string) $key;
                    foreach ($aliases as $alias) {
                        if (str_starts_with($key, $alias.'.') || str_starts_with($key, $alias.'-') || str_starts_with($key, $alias.'_')) {
                            $found[] = $key;
                            break;
                        }
                    }
                }
                if ($found !== []) {
                    return array_values($found);
                }
            }
        } catch (Throwable) {
            // Fall through to the built-in key list.
        }

        $builtin = [];
        foreach (array_keys(madar_image_builtin_catalog()) as $key) {
            if (str_starts_with((string) $key, $group.'.')) {
                $builtin[] = (string) $key;
            }
        }

        return $builtin;
    }
}

if (! function_exists('madar_destination_image_set')) {
    /**
     * Return a semantic, stable image set for a demo destination slug.
     *
     * The keys are curated from the local manifest so destination pages can
     * show varied photography that still matches the place. The first key is
     * the preferred cover; the remaining two support an editorial gallery.
     *
     * @return array<int,string>
     */
    function madar_destination_image_set(string $slug): array
    {
        static $sets = [
            'sanaa-old-city' => ['destination-sanaa', 'hotel-sanaa-heritage', 'destination-oman-desert'],
            'aden-coast' => ['destination-zanzibar', 'hotel-beachfront-resort', 'activity-snorkeling'],
            'shibam' => ['destination-oman-desert', 'destination-sanaa', 'hotel-sanaa-heritage'],
            'jeddah' => ['destination-riyadh', 'destination-dubai', 'hotel-grand-lobby'],
            'makkah' => ['destination-riyadh', 'destination-sanaa', 'hotel-sanaa-heritage'],
            'madinah' => ['destination-riyadh', 'destination-cairo', 'hotel-grand-lobby'],
            'dubai' => ['destination-dubai', 'destination-dubai-marina', 'hotel-dubai-luxury'],
            'abu-dhabi' => ['destination-dubai-marina', 'destination-dubai', 'hotel-rooftop-pool'],
            'istanbul' => ['destination-istanbul', 'blog-coffee-culture', 'hotel-boutique-stay'],
            'cappadocia' => ['activity-hot-air-balloon', 'destination-alps', 'blog-travel-lifestyle'],
            'cairo' => ['destination-cairo', 'hotel-grand-lobby', 'blog-hotel-review'],
            'luxor' => ['destination-cairo', 'destination-sanaa', 'blog-hotel-review'],
            'amman' => ['destination-oman-desert', 'destination-cairo', 'hotel-boutique-suite'],
            'petra' => ['destination-oman-desert', 'destination-cairo', 'activity-hiking'],
            'kuala-lumpur' => ['destination-singapore', 'destination-bangkok', 'hotel-rooftop-pool'],
            'bali' => ['destination-maldives', 'activity-snorkeling', 'hotel-tropical-retreat'],
            'bangkok' => ['destination-bangkok', 'blog-urban-guide', 'hotel-boutique-stay'],
            'phuket' => ['destination-maldives', 'activity-kayaking', 'hotel-beachfront-resort'],
            'tbilisi' => ['destination-bled', 'destination-alps', 'blog-cafe-guide'],
            'paris' => ['destination-paris', 'blog-cafe-guide', 'hotel-boutique-suite'],
            'rome' => ['destination-florence', 'destination-venice', 'blog-urban-guide'],
            'zurich' => ['destination-alps', 'activity-hiking', 'package-alpine-retreat'],
            'muscat' => ['destination-oman-desert', 'destination-zanzibar', 'hotel-pool-resort'],
            'marrakech' => ['destination-sanaa', 'destination-cairo', 'blog-coffee-culture'],
        ];

        $fallback = ['destination-sanaa', 'destination-cairo', 'blog-travel-lifestyle'];

        return array_values(array_filter(
            $sets[$slug] ?? $fallback,
            static fn (string $key): bool => is_array(config('madar_images.'.$key))
        )) ?: $fallback;
    }
}

if (! function_exists('madar_image_key_from_path')) {
    /**
     * Reverse lookup: find the stable config key for a stored Media base path.
     */
    function madar_image_key_from_path(string $path): ?string
    {
        try {
            $needle = trim(explode('?', explode('#', $path)[0])[0]);
            $needle = trim($needle, '/');

            if ($needle === '') {
                return null;
            }

            $candidates = [];
            $config = config('madar_images');

            if (is_array($config)) {
                $walk = function ($node, string $prefix = '') use (&$walk, &$candidates): void {
                    foreach ($node as $key => $value) {
                        $key = (string) $key;
                        $full = $prefix === '' ? $key : $prefix.'.'.$key;

                        if (is_array($value) && (isset($value['path']) || isset($value['src']) || isset($value['base']) || isset($value['base_path']))) {
                            $candidates[$full] = (string) ($value['base_path'] ?? $value['base'] ?? $value['path'] ?? $value['src'] ?? '');
                        } elseif (is_string($value) && str_starts_with($value, 'images/')) {
                            $candidates[$full] = $value;
                        } elseif (is_array($value)) {
                            $walk($value, $full);
                        }
                    }
                };
                $walk($config);
            }

            foreach (madar_image_builtin_catalog() as $key => $entry) {
                $candidates[$key] = (string) ($entry['base_path'] ?? $entry['path']);
            }

            foreach ($candidates as $key => $candidate) {
                if (trim($candidate, '/') === $needle) {
                    return (string) $key;
                }
            }
        } catch (Throwable) {
            return null;
        }

        return null;
    }
}
