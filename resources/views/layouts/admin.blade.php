@php
    $locale = $locale ?? app()->getLocale();
    $direction = $direction ?? ($locale === 'ar' ? 'rtl' : 'ltr');
    $pageTitle = $title ?? __('messages.admin.dashboard.title');
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" dir="{{ $direction }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $pageTitle }} · {{ __('messages.nav.admin') }}</title>

    {{-- Zero-Flicker Theme Detection & Application --}}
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

    <link rel="preload" as="font" type="font/woff2" href="/fonts/ibm-plex-sans-arabic-arabic-400.woff2" crossorigin>
    <link rel="preload" as="font" type="font/woff2" href="/fonts/ibm-plex-sans-arabic-latin-400.woff2" crossorigin>
    <link rel="stylesheet" href="/fonts/fonts.css">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body class="min-h-screen bg-[var(--canvas)] text-[var(--text-body)] transition-colors duration-300">
    <a href="#admin-content" class="sr-only focus:not-sr-only focus:fixed focus:start-4 focus:top-4 focus:z-[90] focus:rounded-sm focus:bg-primary focus:px-4 focus:py-2 focus:text-white">
        {{ __('messages.nav.skip') }}
    </a>

    <div class="min-h-screen lg:grid lg:grid-cols-[18rem_1fr]" x-data="sidebar()">
        @include('components.admin-sidebar')

        <div class="min-w-0">
            @include('components.admin-topbar')

            <x-flash />

            <main id="admin-content" class="container-madar py-6 sm:py-8">
                @yield('content')
            </main>
        </div>
    </div>

    <div x-data="madarToast" x-cloak x-show="visible" x-transition.opacity.duration.200ms
         class="pointer-events-none fixed inset-x-4 bottom-5 z-[80] flex justify-center sm:inset-x-auto sm:end-6 sm:justify-end"
         aria-live="polite">
        <div class="pointer-events-auto flex items-center gap-3 rounded-sm border bg-surface px-4 py-3 shadow-lift"
             :class="tone === 'error' ? 'border-clay-deep/30' : 'border-secondary/30'">
            <span class="inline-flex size-6 items-center justify-center rounded-full"
                  :class="tone === 'error' ? 'bg-clay/15 text-clay-deep' : 'bg-secondary/10 text-secondary'"
                  aria-hidden="true">
                <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="m5 13 4 4L19 7"/></svg>
            </span>
            <p class="text-sm font-semibold text-primary" x-text="message"></p>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
