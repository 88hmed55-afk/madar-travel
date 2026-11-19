@php
    $locale = app()->getLocale();
    $currentCurrency = session('currency', config('madar.base_currency', 'YER'));
    try {
        $currencies = \App\Models\Currency::active()->orderBy('code')->get();
    } catch (\Throwable $e) {
        $currencies = collect();
    }
@endphp

<header class="site-header" x-data="madarHeader" :class="{ 'is-scrolled': scrolled }">
    {{-- Top utility bar --}}
    <div class="hidden border-b border-[var(--border-subtle)] bg-[var(--surface-elevated)]/60 text-[var(--text-muted)] lg:block backdrop-blur-md">
        <div class="container-madar flex h-9 items-center justify-between text-xs font-semibold">
            <div class="flex items-center gap-3">
                <span class="inline-flex size-2 rounded-full bg-emerald-500 animate-pulse" aria-hidden="true"></span>
                <span class="text-[var(--text-heading)] font-bold">{{ __('messages.app.name') }} — {{ __('messages.tagline') }}</span>
                <span class="text-[var(--border-subtle)]">|</span>
                <span class="text-xs text-[var(--text-muted)]">{{ __('messages.contact.hours') }}</span>
            </div>
            <div class="flex items-center gap-4">
                @if (\Illuminate\Support\Facades\Route::has('track.create'))
                    <a href="{{ route('track.create') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-[var(--accent-gold)] hover:text-[var(--accent-gold-hover)] transition-colors">
                        <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>{{ __('messages.nav.track') }}</span>
                    </a>
                @endif
                <span class="text-[var(--border-subtle)]">|</span>
                <span class="text-[11px] font-mono text-[var(--accent-tech)]">LIVE ATELIER 24/7</span>
            </div>
        </div>
    </div>

    {{-- Main Navbar --}}
    <div class="container-madar flex h-[76px] items-center justify-between gap-4">
        {{-- Brand / Logo --}}
        <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}"
           class="group flex shrink-0 items-center gap-3"
           x-on:click="closeMobile()"
           aria-label="{{ __('messages.app.name') }}">
            <div class="relative flex size-10 items-center justify-center rounded-xl border border-[var(--border-accent)] bg-[var(--surface)] shadow-[var(--glow-gold)] transition-transform duration-500 group-hover:scale-105">
                <x-orbit-mark class="size-7 text-[var(--accent-gold)] transition-transform duration-700 group-hover:rotate-45" :showNodes="false" />
            </div>
            <div class="flex flex-col leading-none">
                <span class="font-display text-xl font-extrabold tracking-[0.16em] text-[var(--text-heading)]">MADAR</span>
                <span class="mt-1 text-[8px] font-bold uppercase tracking-[0.28em] text-[var(--accent-gold)]">{{ __('messages.brand.travel_tourism') }}</span>
            </div>
        </a>

        {{-- Desktop Navigation --}}
        <nav class="hidden items-center gap-1 lg:flex" aria-label="{{ __('messages.nav.menu') }}">
            <x-nav-link route="home" :label="__('messages.nav.home')" pattern="home" />
            <x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" pattern="destinations.*" />
            <x-nav-link route="packages.index" :label="__('messages.nav.packages')" pattern="packages.*" />
            <x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" pattern="hotels.*" />
            <x-nav-link route="flights.search" :label="__('messages.nav.flights')" pattern="flights.*" />
            <x-nav-link route="services.index" :label="__('messages.nav.services')" pattern="services.*" />
            <x-nav-link route="offers.index" :label="__('messages.nav.offers')" pattern="offers.*" />
            <x-nav-link route="blog.index" :label="__('messages.nav.blog')" pattern="blog.*" />
            <x-nav-link route="contact.create" :label="__('messages.nav.contact')" pattern="contact.*" />
        </nav>

        {{-- Controls & Actions --}}
        <div class="flex items-center gap-2">
            {{-- Theme Toggle Switcher (Dark / Light) --}}
            <div x-data="madarTheme" class="relative">
                <button type="button"
                        x-on:click="toggle()"
                        class="flex size-9 items-center justify-center rounded-lg border border-[var(--border-card)] bg-[var(--surface)] text-[var(--text-heading)] transition-all duration-300 hover:border-[var(--accent-gold)] hover:shadow-[0_0_15px_rgba(212,175,55,0.3)]"
                        :title="dark ? 'تفعيل الوضع النهاري (Light Theme)' : 'تفعيل الوضع الفاخر (Dark Theme)'"
                        aria-label="Toggle Theme">
                    <template x-if="dark">
                        {{-- Sun Icon for Dark Mode (click to switch to light) --}}
                        <svg class="size-4 text-amber-400 animate-spin-slow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"></circle>
                            <path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                        </svg>
                    </template>
                    <template x-if="!dark">
                        {{-- Moon Icon for Light Mode (click to switch to dark) --}}
                        <svg class="size-4 text-slate-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"></path>
                        </svg>
                    </template>
                </button>
            </div>

            {{-- Language Selector --}}
            <div class="relative hidden sm:block" x-on:click.outside="languageOpen = false">
                <button type="button" class="flex h-9 items-center gap-1.5 rounded-lg border border-[var(--border-card)] bg-[var(--surface)] px-2.5 text-xs font-bold text-[var(--text-heading)] transition hover:border-[var(--accent-gold)]"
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
                            <button type="submit" class="flex w-full items-center justify-between rounded-lg px-3 py-2 text-start text-xs font-bold transition {{ $locale === $code ? 'bg-[var(--accent-gold)]/15 text-[var(--accent-gold)] font-black' : 'text-[var(--text-body)] hover:bg-[var(--border-subtle)]' }}">
                                <span>{{ $label }}</span>
                                @if ($locale === $code)<span aria-hidden="true">✓</span>@endif
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            {{-- Currency Selector --}}
            <div class="relative hidden sm:block" x-on:click.outside="currencyOpen = false">
                <button type="button" class="flex h-9 items-center gap-1.5 rounded-lg border border-[var(--border-card)] bg-[var(--surface)] px-2.5 text-xs font-bold text-[var(--text-heading)] transition hover:border-[var(--accent-gold)]"
                        x-on:click="currencyOpen = !currencyOpen"
                        x-bind:aria-expanded="currencyOpen ? 'true' : 'false'"
                        aria-haspopup="true">
                    <span class="inline-flex size-4 items-center justify-center rounded-full bg-[var(--accent-gold)]/20 text-[9px] font-black text-[var(--accent-gold)]">{{ substr($currentCurrency, 0, 1) }}</span>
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

            {{-- Auth / Profile Buttons --}}
            @auth
                @if (auth()->user()->can('access.admin'))
                    <a href="{{ route('admin.dashboard') }}" class="btn-tech hidden xl:inline-flex !py-2">
                        <span>{{ __('messages.nav.admin') }}</span>
                    </a>
                @endif
                <a href="{{ route('customer.dashboard') }}" class="btn-secondary hidden !h-9 !py-1.5 md:inline-flex text-xs">
                    <span>{{ __('messages.nav.dashboard') }}</span>
                </a>
                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button type="submit" class="btn-quiet !h-9 text-xs">{{ __('messages.nav.logout') }}</button>
                    </form>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn-ghost hidden !h-9 !py-1.5 md:inline-flex text-xs font-bold">
                    {{ __('messages.nav.login') }}
                </a>
                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary hidden !h-9 !py-1.5 md:inline-flex text-xs">
                        {{ __('messages.nav.register') }}
                    </a>
                @endif
            @endauth

            {{-- Mobile Menu Hamburger --}}
            <button type="button" class="inline-flex size-10 items-center justify-center rounded-lg border border-[var(--border-card)] bg-[var(--surface)] text-[var(--text-heading)] transition hover:border-[var(--accent-gold)] lg:hidden"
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
         class="border-t border-[var(--border-subtle)] bg-[var(--surface-elevated)] backdrop-blur-2xl lg:hidden">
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
                    @foreach (['ar' => 'العربية', 'en' => 'English'] as $code => $label)
                        <form method="POST" action="{{ route('language.switch', ['locale' => $code]) }}" class="inline">
                            @csrf
                            <button type="submit" class="px-2.5 py-1 text-xs font-bold rounded {{ $locale === $code ? 'bg-[var(--accent-gold)] text-slate-950' : 'text-[var(--text-muted)] border border-[var(--border-subtle)]' }}">
                                {{ $code === 'ar' ? 'عربي' : 'EN' }}
                            </button>
                        </form>
                    @endforeach
                </div>

                <div x-data="madarTheme">
                    <button type="button" x-on:click="toggle()" class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-[var(--border-card)] text-xs font-bold">
                        <span x-text="dark ? '☀️ وضع نهاري' : '🌙 وضع فاخر'"></span>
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
                    @if (\Illuminate\Support\Facades\Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary flex-1 text-center">
                            {{ __('messages.nav.register') }}
                        </a>
                    @endif
                @endauth
            </div>
        </nav>
    </div>
</header>
