@php
    $locale = app()->getLocale();
    $currentCurrency = madar_currency();
    try {
        $currencies = \App\Models\Currency::active()->orderBy('code')->get();
    } catch (\Throwable $e) {
        $currencies = collect();
    }
@endphp

<header class="site-header" x-data="madarHeader" :class="{ 'is-scrolled': scrolled }">
    {{-- Top Mission Control & Atelier Telemetry Bar --}}
    <div class="hidden border-b border-[var(--border-subtle)] bg-[var(--surface-elevated)]/75 text-[var(--text-muted)] lg:block backdrop-blur-md">
        <div class="container-madar flex h-9 items-center justify-between text-xs font-semibold">
            {{-- Left / Start: Atelier Live Status & Clock --}}
            <div class="flex items-center gap-3">
                <span class="flex items-center gap-1.5 rounded-full bg-[var(--accent-gold)]/15 border border-[var(--accent-gold)]/30 px-2.5 py-0.5 text-[10px] font-bold text-[var(--accent-gold)]">
                    <span class="size-1.5 rounded-full bg-[var(--accent-gold)] animate-ping"></span>
                    <span>LIVE CONCIERGE ACTIVE</span>
                </span>
                <span class="text-[var(--text-heading)] font-bold tracking-wide">MADAR ATELIER 2.0</span>
                <span class="text-[var(--border-subtle)]">|</span>
                <span class="text-[11px] text-[var(--text-muted)] flex items-center gap-1">
                    <svg class="size-3 text-[var(--accent-gold)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>{{ __('hardcoded_home.header.local_time') }}</span>
                </span>
            </div>

            {{-- Right / End: Direct Tracking & Quick Concierge Hotline --}}
            <div class="flex items-center gap-4">
                {{-- Desktop placement of the header tools. The main row keeps its
                     original typography, padding and buttons; tools are simply
                     spread across the two existing header bars so nothing
                     overlaps, gets cut off, or needs horizontal scrolling. --}}
                <div class="flex items-center gap-2.5">
                    {{-- Language Selector Dropdown --}}
                    <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                        <button type="button" class="flex h-9 items-center gap-1.5 rounded-xl border border-[var(--border-card)] bg-[var(--surface)] px-2.5 text-xs font-bold text-[var(--text-heading)] transition-all hover:border-[var(--accent-gold)] hover:shadow-sm cursor-pointer"
                                x-on:click="open = !open"
                                x-bind:aria-expanded="open ? 'true' : 'false'"
                                aria-haspopup="true">
                            <svg class="size-3.5 text-[var(--accent-gold)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.7 3.9 5.7 3.9 9s-1.3 6.3-3.9 9c-2.6-2.7-3.9-5.7-3.9-9S9.4 5.7 12 3Z"/></svg>
                            <span>{{ strtoupper($locale) }}</span>
                            <svg class="size-3 transition-transform duration-200" :class="{ 'rotate-180': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-cloak x-show="open" x-transition.opacity.duration.180ms
                             class="absolute end-0 top-full z-50 mt-2 w-36 rounded-xl border border-[var(--border-card)] bg-[var(--surface-elevated)] p-1.5 shadow-2xl backdrop-blur-xl">
                            @foreach (['ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en')] as $code => $label)
                                <form method="POST" action="{{ route('language.switch', ['locale' => $code]) }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-start text-xs font-bold transition {{ $locale === $code ? 'bg-[var(--accent-gold)]/15 text-[var(--accent-gold)] font-bold' : 'text-[var(--text-body)] hover:bg-[var(--border-subtle)]' }}">
                                        <span>{{ $label }}</span>
                                        @if ($locale === $code)<span aria-hidden="true">✓</span>@endif
                                    </button>
                                </form>
                            @endforeach
                        </div>
                    </div>

                    {{-- Currency Selector Dropdown --}}
                    <div class="relative" x-data="{ open: false }" x-on:click.outside="open = false">
                        <button type="button" class="flex h-9 items-center gap-1.5 rounded-xl border border-[var(--border-card)] bg-[var(--surface)] px-2.5 text-xs font-bold text-[var(--text-heading)] transition-all hover:border-[var(--accent-gold)] hover:shadow-sm cursor-pointer"
                                x-on:click="open = !open"
                                x-bind:aria-expanded="open ? 'true' : 'false'"
                                aria-haspopup="true">
                            <span class="inline-flex size-4 items-center justify-center rounded-full bg-[var(--accent-gold)]/20 text-[9px] font-bold text-[var(--accent-gold)]">{{ substr($currentCurrency, 0, 1) }}</span>
                            <span>{{ $currentCurrency }}</span>
                            <svg class="size-3 transition-transform duration-200" :class="{ 'rotate-180': open }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div x-cloak x-show="open" x-transition.opacity.duration.180ms
                             class="absolute end-0 top-full z-50 mt-2 max-h-64 w-44 overflow-auto rounded-xl border border-[var(--border-card)] bg-[var(--surface-elevated)] p-1.5 shadow-2xl backdrop-blur-xl">
                            @forelse ($currencies as $currency)
                                <form method="POST" action="{{ route('currency.switch', ['currency' => $currency->code]) }}">
                                    @csrf
                                    <button type="submit" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-start text-xs font-bold transition {{ $currentCurrency === $currency->code ? 'bg-[var(--accent-gold)]/15 text-[var(--accent-gold)]' : 'text-[var(--text-body)] hover:bg-[var(--border-subtle)]' }}">
                                        <span>{{ $currency->code }}</span>
                                        <span class="text-[10px] text-[var(--text-muted)]">{{ $currency->name }}</span>
                                    </button>
                                </form>
                            @empty
                                <p class="px-3 py-2 text-xs text-muted">{{ __('messages.common.none') }}</p>
                            @endforelse
                        </div>
                    </div>

                    {{-- High-Tech Segmented Theme Switcher Dock --}}
                    <div class="flex items-center rounded-xl border border-[var(--border-card)] bg-[var(--surface)] p-0.5 shadow-sm" x-data="madarTheme">
                        <button type="button" x-on:click="setMode('dark')" class="flex size-7 items-center justify-center rounded-lg transition-all cursor-pointer" :class="mode === 'dark' ? 'bg-[var(--accent-gold)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text-heading)]'" title="Dark Luxury Theme" aria-label="Dark Luxury Theme">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                        </button>
                        <button type="button" x-on:click="setMode('light')" class="flex size-7 items-center justify-center rounded-lg transition-all cursor-pointer" :class="mode === 'light' ? 'bg-[var(--accent-gold)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text-heading)]'" title="Light Platinum Theme" aria-label="Light Platinum Theme">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                        </button>
                        <button type="button" x-on:click="setMode('system')" class="flex size-7 items-center justify-center rounded-lg transition-all cursor-pointer" :class="mode === 'system' ? 'bg-[var(--accent-gold)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text-heading)]'" title="System Preference" aria-label="System Preference">
                            <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>
                        </button>
                    </div>

                    {{-- Admin panel button (desktop only in the original design) --}}
                    @auth
                        @if (auth()->user()->can('access.admin'))
                            <a href="{{ route('admin.dashboard') }}" class="btn-tech hidden xl:inline-flex !h-9 !py-1.5 text-xs font-bold shadow-sm">
                                <span>{{ __('messages.nav.admin') }}</span>
                            </a>
                        @endif
                    @endauth
                </div>
                @if (\Illuminate\Support\Facades\Route::has('track.create'))
                    <a href="{{ route('track.create') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--text-heading)] hover:text-[var(--accent-gold)] transition-colors">
                        <svg class="size-3.5 text-[var(--accent-gold)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="22" y1="12" x2="18" y2="12"/><line x1="6" y1="12" x2="2" y2="12"/><line x1="12" y1="6" x2="12" y2="2"/><line x1="12" y1="22" x2="12" y2="18"/></svg>
                        <span>{{ __('messages.nav.track') }}</span>
                    </a>
                @endif
                <span class="text-[var(--border-subtle)]">|</span>
                <a href="https://wa.me/967770661902" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--accent-gold)] hover:text-[var(--accent-gold-hover)] transition-colors" title="+967 770 661 902">
                    <span class="size-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>{{ __('hardcoded_home.header.whatsapp') }}</span>
                </a>
                <span class="text-[var(--border-subtle)]">|</span>
                <span class="text-[10px] font-mono text-[var(--text-muted)] flex items-center gap-1">
                    <span>🔒</span>
                    <span>256-BIT SSL ENCRYPTED</span>
                </span>
            </div>
        </div>
    </div>

    {{-- Main Luxury Navigation Bar --}}
    <div class="container-madar header-main-row flex h-[80px] items-center justify-between gap-2 md:gap-2 lg:gap-4">
        {{-- Brand / Logo --}}
        <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}"
           class="group flex shrink-0 items-center gap-3"
           x-on:click="closeMobile()"
           aria-label="{{ __('messages.app.name') }}">
            <x-madar-logo compact class="transition-transform duration-500 group-hover:-translate-y-0.5" />
            <span class="hidden xl:inline-block rounded-full border border-[var(--border-accent)] bg-[var(--surface-elevated)]/60 px-2 py-0.5 font-mono text-[9px] font-bold uppercase tracking-widest text-[var(--accent-gold)]">
                ATELIER
            </span>
        </a>

        {{-- Desktop Navigation (Spacious, Elegant, Technical with Micro-Badges) --}}
        <nav class="header-nav hidden items-center gap-1 lg:flex xl:gap-1.5" aria-label="{{ __('messages.nav.menu') }}">
            <x-nav-link route="home" :label="__('messages.nav.home')" pattern="home" />

            <div class="relative group/nav">
                <x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" pattern="destinations.*" />
                <span class="absolute -top-1 -end-1 rounded-full bg-[var(--accent-gold)]/20 px-1 py-0.2 font-mono text-[8px] font-bold text-[var(--accent-gold)] border border-[var(--accent-gold)]/40 pointer-events-none">
                    50+
                </span>
            </div>

            <div class="relative group/nav">
                <x-nav-link route="packages.index" :label="__('messages.nav.packages')" pattern="packages.*" />
                <span class="absolute -top-1 -end-1 rounded-full bg-emerald-500/20 px-1 py-0.2 font-mono text-[8px] font-bold text-emerald-500 border border-emerald-500/40 pointer-events-none">
                    2026
                </span>
            </div>

            <x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" pattern="hotels.*" />
            <x-nav-link route="flights.search" :label="__('messages.nav.flights')" pattern="flights.*" />
            <div class="hidden 2xl:inline-flex">
                <x-nav-link route="services.index" :label="__('messages.nav.services')" pattern="services.*" />
            </div>

            <div class="relative group/nav">
                <x-nav-link route="offers.index" :label="__('messages.nav.offers')" pattern="offers.*" />
                <span class="absolute -top-1 -end-1 rounded-full bg-[var(--color-clay)]/20 px-1 py-0.2 font-mono text-[8px] font-bold text-[var(--color-clay)] border border-[var(--color-clay)]/40 pointer-events-none">
                    VIP
                </span>
            </div>

            <div class="hidden xl:inline-flex">
                <x-nav-link route="blog.index" :label="__('messages.nav.blog')" pattern="blog.*" />
            </div>
            <x-nav-link route="contact.create" :label="__('messages.nav.contact')" pattern="contact.*" />
        </nav>

        {{-- Controls & Actions Cluster --}}
        <div class="header-actions flex shrink-0 items-center gap-2 sm:gap-2.5 md:gap-1.5 lg:gap-2.5">
            {{-- Language Selector Dropdown --}}
            <div class="relative hidden sm:block lg:hidden" x-on:click.outside="languageOpen = false">
                <button type="button" class="flex h-9 items-center gap-1.5 rounded-xl border border-[var(--border-card)] bg-[var(--surface)] px-2.5 text-xs font-bold text-[var(--text-heading)] transition-all hover:border-[var(--accent-gold)] hover:shadow-sm cursor-pointer"
                        x-on:click="languageOpen = !languageOpen"
                        x-bind:aria-expanded="languageOpen ? 'true' : 'false'"
                        aria-haspopup="true">
                    <svg class="size-3.5 text-[var(--accent-gold)]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.7 3.9 5.7 3.9 9s-1.3 6.3-3.9 9c-2.6-2.7-3.9-5.7-3.9-9S9.4 5.7 12 3Z"/></svg>
                    <span>{{ strtoupper($locale) }}</span>
                    <svg class="size-3 transition-transform duration-200" :class="{ 'rotate-180': languageOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div x-cloak x-show="languageOpen" x-transition.opacity.duration.180ms
                     class="absolute end-0 top-full z-50 mt-2 w-36 rounded-xl border border-[var(--border-card)] bg-[var(--surface-elevated)] p-1.5 shadow-2xl backdrop-blur-xl">
                    @foreach (['ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en')] as $code => $label)
                        <form method="POST" action="{{ route('language.switch', ['locale' => $code]) }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-start text-xs font-bold transition {{ $locale === $code ? 'bg-[var(--accent-gold)]/15 text-[var(--accent-gold)] font-bold' : 'text-[var(--text-body)] hover:bg-[var(--border-subtle)]' }}">
                                <span>{{ $label }}</span>
                                @if ($locale === $code)<span aria-hidden="true">✓</span>@endif
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            {{-- Currency Selector Dropdown --}}
            <div class="relative hidden sm:block lg:hidden" x-on:click.outside="currencyOpen = false">
                <button type="button" class="flex h-9 items-center gap-1.5 rounded-xl border border-[var(--border-card)] bg-[var(--surface)] px-2.5 text-xs font-bold text-[var(--text-heading)] transition-all hover:border-[var(--accent-gold)] hover:shadow-sm cursor-pointer"
                        x-on:click="currencyOpen = !currencyOpen"
                        x-bind:aria-expanded="currencyOpen ? 'true' : 'false'"
                        aria-haspopup="true">
                    <span class="inline-flex size-4 items-center justify-center rounded-full bg-[var(--accent-gold)]/20 text-[9px] font-bold text-[var(--accent-gold)]">{{ substr($currentCurrency, 0, 1) }}</span>
                    <span>{{ $currentCurrency }}</span>
                    <svg class="size-3 transition-transform duration-200" :class="{ 'rotate-180': currencyOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div x-cloak x-show="currencyOpen" x-transition.opacity.duration.180ms
                     class="absolute end-0 top-full z-50 mt-2 max-h-64 w-44 overflow-auto rounded-xl border border-[var(--border-card)] bg-[var(--surface-elevated)] p-1.5 shadow-2xl backdrop-blur-xl">
                    @forelse ($currencies as $currency)
                        <form method="POST" action="{{ route('currency.switch', ['currency' => $currency->code]) }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-start text-xs font-bold transition {{ $currentCurrency === $currency->code ? 'bg-[var(--accent-gold)]/15 text-[var(--accent-gold)]' : 'text-[var(--text-body)] hover:bg-[var(--border-subtle)]' }}">
                                <span>{{ $currency->code }}</span>
                                <span class="text-[10px] text-[var(--text-muted)]">{{ $currency->name }}</span>
                            </button>
                        </form>
                    @empty
                        <p class="px-3 py-2 text-xs text-muted">{{ __('messages.common.none') }}</p>
                    @endforelse
                </div>
            </div>

            {{-- High-Tech Segmented Theme Switcher Dock --}}
            <div class="flex items-center rounded-xl border border-[var(--border-card)] bg-[var(--surface)] p-0.5 shadow-sm lg:hidden" x-data="madarTheme">
                <button type="button"
                        x-on:click="setMode('dark')"
                        class="flex size-7 items-center justify-center rounded-lg transition-all cursor-pointer"
                        :class="mode === 'dark' ? 'bg-[var(--accent-gold)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text-heading)]'"
                        title="Dark Luxury Theme"
                        aria-label="Dark Luxury Theme">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </button>
                <button type="button"
                        x-on:click="setMode('light')"
                        class="flex size-7 items-center justify-center rounded-lg transition-all cursor-pointer"
                        :class="mode === 'light' ? 'bg-[var(--accent-gold)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text-heading)]'"
                        title="Light Platinum Theme"
                        aria-label="Light Platinum Theme">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </button>
                <button type="button"
                        x-on:click="setMode('system')"
                        class="flex size-7 items-center justify-center rounded-lg transition-all cursor-pointer"
                        :class="mode === 'system' ? 'bg-[var(--accent-gold)] text-white shadow-sm' : 'text-[var(--text-muted)] hover:text-[var(--text-heading)]'"
                        title="System Preference"
                        aria-label="System Preference">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="20" height="14" x="2" y="3" rx="2"/><line x1="8" x2="16" y1="21" y2="21"/><line x1="12" x2="12" y1="17" y2="21"/></svg>
                </button>
            </div>

            {{-- Auth / Profile & VIP Concierge Button --}}
            @auth
                <a href="{{ route('customer.dashboard') }}" class="btn-secondary hidden !h-9 !py-1.5 md:inline-flex text-xs font-bold shadow-sm">
                    <span class="size-2 rounded-full bg-emerald-400"></span>
                    <span>{{ __('messages.nav.dashboard') }}</span>
                </a>
                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button type="submit" class="btn-quiet !h-9 !px-2.5 text-xs text-[var(--text-muted)] hover:text-[var(--text-heading)] cursor-pointer">{{ __('messages.nav.logout') }}</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-ghost hidden !h-9 !py-1.5 md:inline-flex text-xs font-bold border border-transparent hover:border-[var(--border-card)]">
                    {{ __('messages.nav.login') }}
                </a>
                @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                    <a href="{{ route('contact.create') }}" class="btn-primary hidden !h-9 !py-1.5 md:inline-flex text-xs font-bold shadow-[var(--glow-gold)]">
                        <span>{{ __('hardcoded_home.header.plan_private_trip') }}</span>
                        <span class="flip-icon" aria-hidden="true">&rarr;</span>
                    </a>
                @elseif (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary hidden !h-9 !py-1.5 md:inline-flex text-xs font-bold shadow-[var(--glow-gold)]">
                        {{ __('messages.nav.register') }}
                    </a>
                @endif
            @endauth

            {{-- Mobile Menu Hamburger --}}
            <button type="button" class="inline-flex size-10 items-center justify-center rounded-xl border border-[var(--border-card)] bg-[var(--surface)] text-[var(--text-heading)] transition hover:border-[var(--accent-gold)] lg:hidden cursor-pointer"
                    x-on:click="toggleMobile()"
                    x-bind:aria-expanded="mobileOpen ? 'true' : 'false'"
                    aria-controls="madar-mobile-menu"
                    aria-label="{{ __('messages.nav.menu') }}">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                    <path x-show="!mobileOpen" d="M4 7h16M4 12h16M4 17h16"/>
                    <path x-cloak x-show="mobileOpen" d="M6 6l12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Dropdown Drawer --}}
    <div id="madar-mobile-menu" x-cloak x-show="mobileOpen" x-transition.opacity.duration.220ms
         class="border-t border-[var(--border-subtle)] bg-[var(--surface-elevated)] backdrop-blur-2xl lg:hidden shadow-2xl">
        <nav class="container-madar grid gap-2 py-6" aria-label="{{ __('messages.nav.menu') }}">
            <x-nav-link route="home" :label="__('messages.nav.home')" pattern="home" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" pattern="destinations.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="packages.index" :label="__('messages.nav.packages')" pattern="packages.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" pattern="hotels.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="flights.search" :label="__('messages.nav.flights')" pattern="flights.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="services.index" :label="__('messages.nav.services')" pattern="services.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="offers.index" :label="__('messages.nav.offers')" pattern="offers.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="blog.index" :label="__('messages.nav.blog')" pattern="blog.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />
            <x-nav-link route="contact.create" :label="__('messages.nav.contact')" pattern="contact.*" x-on:click="closeMobile()" class="!py-2.5 text-base" />

            <div class="mt-4 border-t border-[var(--border-subtle)] pt-4 flex flex-wrap items-center justify-between gap-3">
                <div class="flex items-center gap-2">
                    <span class="text-xs text-[var(--text-muted)]">{{ __('messages.nav.language') }}:</span>
                    @foreach (['ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en')] as $code => $label)
                        <form method="POST" action="{{ route('language.switch', ['locale' => $code]) }}" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 text-xs font-bold rounded-lg cursor-pointer {{ $locale === $code ? 'bg-[var(--accent-gold)] text-white' : 'text-[var(--text-muted)] border border-[var(--border-subtle)]' }}">
                                {{ $label }}
                            </button>
                        </form>
                    @endforeach
                </div>

                {{-- Mobile Theme Dock --}}
                <div class="flex items-center rounded-lg border border-[var(--border-card)] bg-[var(--surface)] p-0.5" x-data="madarTheme">
                    <button type="button" x-on:click="setMode('dark')" class="px-2.5 py-1 text-xs font-bold rounded-md flex items-center gap-1 cursor-pointer" :class="mode === 'dark' ? 'bg-[var(--accent-gold)] text-white' : 'text-[var(--text-muted)]'">
                        <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                        <span>Dark</span>
                    </button>
                    <button type="button" x-on:click="setMode('light')" class="px-2.5 py-1 text-xs font-bold rounded-md flex items-center gap-1 cursor-pointer" :class="mode === 'light' ? 'bg-[var(--accent-gold)] text-white' : 'text-[var(--text-muted)]'">
                        <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2"/></svg>
                        <span>Light</span>
                    </button>
                    <button type="button" x-on:click="setMode('system')" class="px-2.5 py-1 text-xs font-bold rounded-md flex items-center gap-1 cursor-pointer" :class="mode === 'system' ? 'bg-[var(--accent-gold)] text-white' : 'text-[var(--text-muted)]'">
                        <svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="12" x="3" y="4" rx="2"/></svg>
                        <span>Auto</span>
                    </button>
                </div>
            </div>

            <div class="mt-4 border-t border-[var(--border-subtle)] pt-4 flex flex-wrap gap-2">
                @auth
                    <a href="{{ route('customer.dashboard') }}" class="btn-primary w-full text-center">
                        {{ __('messages.nav.dashboard') }}
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn-secondary flex-1 text-center">
                        {{ __('messages.nav.login') }}
                    </a>
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary flex-1 text-center">
                            {{ __('hardcoded_home.header.plan_private_trip') }}
                        </a>
                    @elseif (\Illuminate\Support\Facades\Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary flex-1 text-center">
                            {{ __('messages.nav.register') }}
                        </a>
                    @endif
                @endauth
            </div>
        </nav>
    </div>
</header>
