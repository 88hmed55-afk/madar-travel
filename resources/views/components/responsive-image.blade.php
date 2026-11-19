@props([
    'image' => null,
    'alt' => null,
    'class' => '',
    'sizes' => '(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw',
    'loading' => 'lazy',
    'priority' => false,
    'fallback' => null,
])

@php
    $src = '';
    $srcset = '';
    $width = 1200;
    $height = 800;
    $resolvedAlt = $alt;

    // A Media record may map back to a curated image key, enabling srcset.
    if ((is_object($image) || is_array($image)) && function_exists('madar_image_key_from_path')) {
        $mediaPath = ltrim((string) \Illuminate\Support\Arr::get($image, 'path', ''), '/');
        $matchedKey = $mediaPath !== '' ? madar_image_key_from_path($mediaPath) : null;
        if ($matchedKey) {
            if (!$resolvedAlt) {
                $resolvedAlt = data_get($image, 'alt_text') ?: data_get($image, 'alt_text_ar');
            }
            $image = $matchedKey;
        }
    }

    if (is_string($image) && $image !== '' && function_exists('madar_image')) {
        $src = madar_image($image, 960);
        $srcset = madar_image_srcset($image);
        $dimensions = madar_image_dimensions($image);
        $width = (int) ($dimensions['width'] ?? 1200);
        $height = (int) ($dimensions['height'] ?? 800);
        if (!$resolvedAlt) {
            $resolvedAlt = madar_image_alt($image);
        }
    } elseif (is_object($image) || is_array($image)) {
        $mediaPath = ltrim((string) \Illuminate\Support\Arr::get($image, 'path', ''), '/');
        if ($mediaPath !== '') {
            $src = str_starts_with($mediaPath, 'images/')
                ? '/'.$mediaPath
                : \Illuminate\Support\Facades\Storage::disk(data_get($image, 'disk', 'public'))->url($mediaPath);
            $width = (int) (data_get($image, 'width') ?: 1200);
            $height = (int) (data_get($image, 'height') ?: 800);
            if (!$resolvedAlt) {
                $resolvedAlt = data_get($image, 'alt_text') ?: data_get($image, 'alt_text_ar');
            }
        }
    } elseif (is_string($image) && $image !== '') {
        $src = $image;
    }

    $fallbackUrl = $fallback ?: (function_exists('madar_image_fallback') ? madar_image_fallback() : '/images/fallback.svg');
@endphp

@if ($src !== '')
    <img src="{{ $src }}"
         @if ($srcset !== '') srcset="{{ $srcset }}" sizes="{{ $sizes }}" @endif
         alt="{{ $resolvedAlt ?? '' }}"
         width="{{ $width }}"
         height="{{ $height }}"
         loading="{{ $priority ? 'eager' : $loading }}"
         decoding="{{ $priority ? 'sync' : 'async' }}"
         @if ($priority) fetchpriority="high" @endif
         data-fallback="{{ $fallbackUrl }}"
         class="{{ $class }}"
         {{ $attributes }}>
@endif
