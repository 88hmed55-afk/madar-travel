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
    <div class="hidden border-b border-obsidian bg-obsidian text-ivory/70 lg:block">
        <div class="container-madar flex h-8 items-center justify-between text-[10px] font-semibold tracking-wide">
            <p class="flex items-center gap-2">
                <span class="size-1.5 rounded-full bg-brass" aria-hidden="true"></span>
                {{ __('messages.tagline') }}
            </p>
            <div class="flex items-center gap-5">
                <span>{{ __('messages.contact.hours') }}</span>
                @if (\Illuminate\Support\Facades\Route::has('track.create'))
                    <x-nav-link route="track.create" :label="__('messages.nav.track')" class="!px-0 !py-0 !text-[10px] !text-ivory/70 hover:!text-ivory" />
                @endif
            </div>
        </div>
    </div>

    <div class="container-madar flex h-[72px] items-center justify-between gap-3">
        <a href="{{ \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/') }}"
           class="group flex shrink-0 items-center gap-2.5"
           x-on:click="closeMobile()"
           aria-label="{{ __('messages.app.name') }}">
            <x-orbit-mark class="size-9 text-brass transition-transform duration-500 group-hover:rotate-12 motion-reduce:transform-none" :showNodes="false" />
            <span class="flex flex-col leading-none">
                <span class="font-display text-lg font-semibold tracking-[0.16em] text-primary">MADAR</span>
                <span class="mt-1 text-[8px] font-bold uppercase tracking-[0.24em] text-muted">{{ __('messages.brand.travel_tourism') }}</span>
            </span>
        </a>

        <nav class="hidden items-center gap-0.5 lg:flex" aria-label="{{ __('messages.nav.menu') }}">
            <x-nav-link route="home" :label="__('messages.nav.home')" pattern="home" />
            <x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" pattern="destinations.*" />
            <x-nav-link route="packages.index" :label="__('messages.nav.packages')" pattern="packages.*" />
            <x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" pattern="hotels.*" />
            <x-nav-link route="services.index" :label="__('messages.nav.services')" pattern="services.*" />
            <x-nav-link route="blog.index" :label="__('messages.nav.blog')" pattern="blog.*" />
            <x-nav-link route="contact.create" :label="__('messages.nav.contact')" pattern="contact.*" />
        </nav>

        <div class="flex items-center gap-1.5">
            <div class="relative hidden sm:block" x-on:click.outside="languageOpen = false">
                <button type="button" class="flex items-center gap-1.5 border border-sand px-2.5 py-2 text-xs font-bold text-primary transition hover:border-forest/50 hover:text-forest"
                        style="border-radius: var(--radius-sm)"
                        x-on:click="languageOpen = !languageOpen"
                        x-bind:aria-expanded="languageOpen ? 'true' : 'false'"
                        aria-haspopup="true">
                    <svg class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.6 2.7 3.9 5.7 3.9 9s-1.3 6.3-3.9 9c-2.6-2.7-3.9-5.7-3.9-9S9.4 5.7 12 3Z"/></svg>
                    {{ strtoupper($locale) }}
                    <svg class="size-3 transition-transform duration-200" :class="{ 'rotate-180': languageOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div x-cloak x-show="languageOpen" x-transition.opacity.duration.180ms
                     class="absolute end-0 top-full z-50 mt-2 w-36 border border-sand bg-surface p-1.5 shadow-lift"
                     style="border-radius: var(--radius-card)">
                    @foreach (['ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en')] as $code => $label)
                        <form method="POST" action="{{ route('language.switch', ['locale' => $code]) }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-between px-3 py-2 text-start text-sm transition {{ $locale === $code ? 'bg-forest/10 font-bold text-forest' : 'text-body hover:bg-canvas' }}"
                                    style="border-radius: var(--radius-sm)">
                                <span>{{ $label }}</span>
                                @if ($locale === $code)<span aria-hidden="true">✓</span>@endif
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            <div class="relative hidden sm:block" x-on:click.outside="currencyOpen = false">
                <button type="button" class="flex items-center gap-1.5 border border-sand px-2.5 py-2 text-xs font-bold text-primary transition hover:border-brass hover:text-primary"
                        style="border-radius: var(--radius-sm)"
                        x-on:click="currencyOpen = !currencyOpen"
                        x-bind:aria-expanded="currencyOpen ? 'true' : 'false'"
                        aria-haspopup="true">
                    <span class="inline-flex size-4 items-center justify-center rounded-full bg-brass/20 text-[9px] font-black text-primary">{{ substr($currentCurrency, 0, 1) }}</span>
                    {{ $currentCurrency }}
                    <svg class="size-3 transition-transform duration-200" :class="{ 'rotate-180': currencyOpen }" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                </button>
                <div x-cloak x-show="currencyOpen" x-transition.opacity.duration.180ms
                     class="absolute end-0 top-full z-50 mt-2 max-h-64 w-40 overflow-auto border border-sand bg-surface p-1.5 shadow-lift"
                     style="border-radius: var(--radius-card)">
                    @forelse ($currencies as $currency)
                        <form method="POST" action="{{ route('currency.switch', ['currency' => $currency->code]) }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center justify-between px-3 py-2 text-start text-sm transition {{ $currentCurrency === $currency->code ? 'bg-brass/15 font-bold text-primary' : 'text-body hover:bg-canvas' }}"
                                    style="border-radius: var(--radius-sm)">
                                <span>{{ $currency->code }}</span>
                                <span class="text-[11px] text-muted">{{ $currency->name }}</span>
                            </button>
                        </form>
                    @empty
                        <p class="px-3 py-2 text-xs text-muted">{{ __('messages.common.none') }}</p>
                    @endforelse
                </div>
            </div>

            @auth
                @if (auth()->user()->can('access.admin'))
                    <x-nav-link route="admin.dashboard" :label="__('messages.nav.admin')" class="hidden !px-2.5 !py-2 xl:inline-flex" />
                @endif
                <x-nav-link route="customer.dashboard" :label="__('messages.nav.dashboard')" class="hidden !px-2.5 !py-2 md:inline-flex" />
                @if (\Illuminate\Support\Facades\Route::has('logout'))
                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button type="submit" class="btn-quiet !px-2.5 !py-2">{{ __('messages.nav.logout') }}</button>
                    </form>
                @endif
            @else
                <x-nav-link route="login" :label="__('messages.nav.login')" class="hidden !px-2.5 !py-2 md:inline-flex" />
                @if (\Illuminate\Support\Facades\Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-primary hidden !px-3.5 !py-2 md:inline-flex">{{ __('messages.nav.register') }}</a>
                @endif
            @endauth

            <button type="button" class="inline-flex size-10 items-center justify-center border border-sand text-primary transition hover:border-forest/50 lg:hidden"
                    style="border-radius: var(--radius-sm)"
                    x-on:click="toggleMobile()"
                    x-bind:aria-expanded="mobileOpen ? 'true' : 'false'"
                    aria-controls="madar-mobile-menu"
                    aria-label="{{ __('messages.nav.menu') }}">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true">
                    <path x-show="!mobileOpen" d="M4 7h16M4 12h16M4 17h16"/>
                    <path x-cloak x-show="mobileOpen" d="M6 6l12 12M18 6 6 18"/>
                </svg>
            </button>
        </div>
    </div>

    <div id="madar-mobile-menu" x-cloak x-show="mobileOpen" x-transition.opacity.duration.220ms
         class="border-t border-sand bg-surface lg:hidden">
        <nav class="container-madar grid gap-1 py-4" aria-label="{{ __('messages.nav.menu') }}">
            <x-nav-link route="home" :label="__('messages.nav.home')" pattern="home" x-on:click="closeMobile()" />
            <x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" pattern="destinations.*" x-on:click="closeMobile()" />
            <x-nav-link route="packages.index" :label="__('messages.nav.packages')" pattern="packages.*" x-on:click="closeMobile()" />
            <x-nav-link route="flights.search" :label="__('messages.nav.flights')" pattern="flights.*|flight-offers.*" x-on:click="closeMobile()" />
            <x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" pattern="hotels.*" x-on:click="closeMobile()" />
            <x-nav-link route="services.index" :label="__('messages.nav.services')" pattern="services.*" x-on:click="closeMobile()" />
            <x-nav-link route="offers.index" :label="__('messages.nav.offers')" pattern="offers.*" x-on:click="closeMobile()" />
            <x-nav-link route="blog.index" :label="__('messages.nav.blog')" pattern="blog.*" x-on:click="closeMobile()" />
            <x-nav-link route="faq.index" :label="__('messages.nav.faq')" x-on:click="closeMobile()" />
            <x-nav-link route="contact.create" :label="__('messages.nav.contact')" pattern="contact.*" x-on:click="closeMobile()" />
            <x-nav-link route="track.create" :label="__('messages.nav.track')" x-on:click="closeMobile()" />

            <div class="mt-3 flex flex-wrap gap-2 border-t border-sand pt-4">
                @foreach (['ar' => __('messages.languages.ar'), 'en' => __('messages.languages.en')] as $code => $label)
                    <form method="POST" action="{{ route('language.switch', ['locale' => $code]) }}">
                        @csrf
                        <button type="submit" class="chip {{ $locale === $code ? '!border-forest/40 !text-forest' : '' }}">{{ $label }}</button>
                    </form>
                @endforeach
                @foreach ($currencies as $currency)
                    <form method="POST" action="{{ route('currency.switch', ['currency' => $currency->code]) }}">
                        @csrf
                        <button type="submit" class="chip {{ $currentCurrency === $currency->code ? '!border-brass/60 !text-primary' : '' }}">{{ $currency->code }}</button>
                    </form>
                @endforeach
            </div>

            <div class="mt-3 grid gap-2 border-t border-sand pt-4">
                @auth
                    <x-nav-link route="customer.dashboard" :label="__('messages.nav.dashboard')" x-on:click="closeMobile()" />
                    @if (auth()->user()->can('access.admin'))
                        <x-nav-link route="admin.dashboard" :label="__('messages.nav.admin')" x-on:click="closeMobile()" />
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('logout'))
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-ghost w-full">{{ __('messages.nav.logout') }}</button>
                        </form>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-ghost w-full" x-on:click="closeMobile()">{{ __('messages.nav.login') }}</a>
                    <a href="{{ route('register') }}" class="btn-primary w-full" x-on:click="closeMobile()">{{ __('messages.nav.register') }}</a>
                @endauth
            </div>
        </nav>
    </div>
</header>
