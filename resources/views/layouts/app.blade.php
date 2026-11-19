@php
    $locale = $locale ?? app()->getLocale();
    $direction = $direction ?? ($locale === 'ar' ? 'rtl' : 'ltr');
    $seoData = $seo ?? [];
    $pageTitle = $title ?? config('app.name');
    $metaDescription = data_get($seoData, 'description', __('messages.app.tagline'));
    $canonicalUrl = data_get($seoData, 'canonical', url()->current());
    $ogImage = data_get($seoData, 'image');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $direction }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $pageTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:locale" content="{{ $locale === 'ar' ? 'ar_YE' : 'en_US' }}">
    @if ($ogImage)
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <link rel="canonical" href="{{ $canonicalUrl }}">
    @if (is_array(data_get($seoData, 'alternates')))
        @foreach (data_get($seoData, 'alternates') as $altLocale => $altUrl)
            <link rel="alternate" hreflang="{{ $altLocale }}" href="{{ $altUrl }}">
        @endforeach
    @endif
    <title>{{ $pageTitle }} · {{ __('messages.app.name') }}</title>

    {{-- Zero-Flicker Theme Detection & Application (Defaults to Signature Luxury Dark Theme) --}}
    <script>
        (function() {
            try {
                const storedTheme = localStorage.getItem('madar_theme');
                if (storedTheme === 'light') {
                    document.documentElement.classList.remove('dark');
                } else {
                    document.documentElement.classList.add('dark');
                }
            } catch (e) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preload" as="font" type="font/woff2" href="/fonts/{{ $locale === 'ar' ? 'alexandria-arabic-400' : 'dm-serif-display-latin-400' }}.woff2" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="/fonts/{{ $locale === 'ar' ? 'ibm-plex-sans-arabic-arabic-400' : 'manrope-latin-400' }}.woff2" crossorigin>
    <link rel="stylesheet" href="/fonts/fonts.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[var(--canvas)] text-[var(--text-body)] transition-colors duration-300">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-[90] focus:rounded-sm focus:bg-[var(--surface)] focus:border focus:border-[var(--accent-gold)] focus:px-4 focus:py-2 focus:text-[var(--text-heading)]">
        {{ __('messages.nav.skip') }}
    </a>

    @include('components.site-header')

    <x-flash />

    <main id="main-content" class="min-h-[60vh]">
        @yield('content')
    </main>

    @include('components.site-footer')

    <div x-data="madarToast" x-cloak x-show="visible" x-transition.opacity.duration.200ms
         class="pointer-events-none fixed inset-x-4 bottom-5 z-[80] flex justify-center sm:inset-x-auto sm:end-6 sm:justify-end"
         aria-live="polite">
        <div class="pointer-events-auto flex items-center gap-3 border bg-[var(--surface)] px-5 py-3.5 shadow-2xl"
             style="border-radius: var(--radius-card)"
             :class="tone === 'error' ? 'border-red-500/40 text-red-400' : 'border-emerald-500/40 text-emerald-400'">
            <span class="inline-flex size-6 shrink-0 items-center justify-center rounded-full"
                  :class="tone === 'error' ? 'bg-red-500/20 text-red-400' : 'bg-emerald-500/20 text-emerald-400'"
                  aria-hidden="true">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="m5 13 4 4L19 7"/></svg>
            </span>
            <p class="text-sm font-bold text-[var(--text-heading)]" x-text="message"></p>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
