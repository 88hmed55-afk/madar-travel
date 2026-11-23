@php
    $year = date('Y');
    $demoMode = function_exists('madar_setting') && madar_setting('demo_content_enabled', false);
@endphp

<footer class="relative mt-0 overflow-hidden border-t border-[var(--border-subtle)] bg-[var(--surface-elevated)] text-[var(--text-body)]" aria-label="{{ __('messages.footer.title') }}">
    {{-- Ambient Orbit Background Glows --}}
    <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
        <div class="absolute -start-40 -top-52 size-[36rem] rounded-full border border-[var(--accent-gold)]/10 bg-[var(--accent-gold)]/5 blur-3xl"></div>
        <div class="absolute -end-32 bottom-0 size-[30rem] rounded-full border border-[var(--accent-tech)]/10 bg-[var(--accent-tech)]/5 blur-3xl"></div>
    </div>

    <div class="orbit-rule absolute inset-x-0 top-0" aria-hidden="true"></div>

    <div class="container-madar relative pt-12 pb-8 sm:pt-16 sm:pb-10">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
            {{-- Brand Column --}}
            <div class="lg:col-span-4">
                <x-madar-logo />
                <p class="type-editorial mt-5 max-w-md !text-2xl leading-snug !text-[var(--text-heading)]">
                    {{ __('messages.tagline') }}
                </p>
                <p class="mt-3 max-w-sm text-xs leading-relaxed text-[var(--text-muted)]">{{ __('messages.footer.about') }}</p>

                <div class="mt-6 flex flex-wrap gap-3">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary !px-5 !py-2.5 text-xs">{{ __('messages.cta.talk') }}</a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('track.create'))
                        <a href="{{ route('track.create') }}" class="btn border border-[var(--border-card)] bg-[var(--surface)] text-[var(--text-heading)] hover:border-[var(--accent-gold)] hover:text-[var(--accent-gold)] !px-5 !py-2.5 text-xs shadow-sm transition-all">{{ __('messages.nav.track') }}</a>
                    @endif
                </div>
            </div>

            {{-- Explore Column --}}
            <div class="lg:col-span-2">
                <h2 class="type-meta !text-[var(--accent-gold)]">{{ __('messages.footer.explore') }}</h2>
                <ul class="mt-5 space-y-3 text-xs sm:text-sm">
                    <li><x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="packages.index" :label="__('messages.nav.packages')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="flights.search" :label="__('messages.nav.flights')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="offers.index" :label="__('messages.nav.offers')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                </ul>
            </div>

            {{-- Services Column --}}
            <div class="lg:col-span-2">
                <h2 class="type-meta !text-[var(--accent-gold)]">{{ __('messages.footer.services') }}</h2>
                <ul class="mt-5 space-y-3 text-xs sm:text-sm">
                    <li><x-nav-link route="services.index" :label="__('messages.nav.services')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="blog.index" :label="__('messages.nav.blog')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="faq.index" :label="__('messages.nav.faq')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    @if (\Illuminate\Support\Facades\Route::has('pages.show'))
                        <li><x-nav-link route="pages.show" :params="['slug' => 'about']" :label="__('messages.footer.about_us')" class="!px-0 !py-0 text-xs sm:text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    @endif
                </ul>
            </div>

            {{-- Live Atelier Box & Trust --}}
            <div class="lg:col-span-4">
                <h2 class="type-meta !text-[var(--accent-gold)]">{{ __('messages.footer.stay_close') }}</h2>
                <p class="mt-3 max-w-sm text-xs leading-relaxed text-[var(--text-muted)]">{{ __('messages.footer.stay_close_text') }}</p>
                <div class="mt-5 border border-[var(--border-card)] bg-[var(--surface)] p-4 rounded-xl shadow-md space-y-2.5">
                    <div class="flex items-center justify-between pb-2 border-b border-[var(--border-subtle)]">
                        <div class="flex items-center gap-2">
                            <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            <p class="text-xs font-bold text-[var(--text-heading)]">{{ __('hardcoded_home.footer.concierge_office') }}</p>
                        </div>
                        <span class="font-mono text-[10px] text-[var(--accent-gold)] font-bold">GMT+3</span>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-emerald-500 font-bold">{{ __('hardcoded_home.footer.whatsapp') }}</span>
                        <a href="https://wa.me/967770661902" target="_blank" rel="noopener noreferrer" class="font-mono font-bold text-[var(--text-heading)] hover:text-emerald-500" dir="ltr">+967 770 661 902</a>
                    </div>
                    <div class="flex items-center gap-2 text-xs">
                        <span class="text-[var(--accent-gold)] font-bold">{{ __('hardcoded_home.footer.email') }}</span>
                        <a href="mailto:88hmed55@gmail.com" class="font-mono font-semibold text-[var(--text-heading)] hover:text-[var(--accent-gold)] truncate" dir="ltr">88hmed55@gmail.com</a>
                    </div>
                </div>
                @if ($demoMode)
                    <div class="mt-4">
                        <span class="badge-demo">{{ __('messages.footer.demo_notice') }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Luxury Atelier Trust & Partner Accreditation Strip --}}
        <div class="mt-10 border-t border-[var(--border-subtle)] pt-6">
            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div class="flex items-center gap-3 rounded-xl border border-[var(--border-card)]/60 bg-[var(--surface)]/50 p-3">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[var(--accent-gold)]/15 text-[var(--accent-gold)] text-sm font-bold">🏛️</span>
                    <div>
                        <p class="text-[11px] font-bold text-[var(--text-heading)]">{{ __('hardcoded_home.footer.license_title') }}</p>
                        <p class="text-[10px] text-[var(--text-muted)]">{{ __('hardcoded_home.footer.license_text') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-xl border border-[var(--border-card)]/60 bg-[var(--surface)]/50 p-3">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[var(--accent-gold)]/15 text-[var(--accent-gold)] text-sm font-bold">✈️</span>
                    <div>
                        <p class="text-[11px] font-bold text-[var(--text-heading)]">{{ __('hardcoded_home.footer.iata_title') }}</p>
                        <p class="text-[10px] text-[var(--text-muted)]">{{ __('hardcoded_home.footer.iata_text') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-xl border border-[var(--border-card)]/60 bg-[var(--surface)]/50 p-3">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[var(--accent-gold)]/15 text-[var(--accent-gold)] text-sm font-bold">🔒</span>
                    <div>
                        <p class="text-[11px] font-bold text-[var(--text-heading)]">{{ __('hardcoded_home.footer.ssl_title') }}</p>
                        <p class="text-[10px] text-[var(--text-muted)]">{{ __('hardcoded_home.footer.ssl_text') }}</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 rounded-xl border border-[var(--border-card)]/60 bg-[var(--surface)]/50 p-3">
                    <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-[var(--accent-gold)]/15 text-[var(--accent-gold)] text-sm font-bold">💎</span>
                    <div>
                        <p class="text-[11px] font-bold text-[var(--text-heading)]">{{ __('hardcoded_home.footer.transparency_title') }}</p>
                        <p class="text-[10px] text-[var(--text-muted)]">{{ __('hardcoded_home.footer.transparency_text') }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Accepted Payment Brands & Social Connectivity --}}
        <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-t border-[var(--border-subtle)] pt-5">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-[11px] font-bold text-[var(--text-muted)] me-2">{{ __('hardcoded_home.footer.payment_methods') }}</span>
                <span class="rounded-md border border-[var(--border-card)] bg-[var(--surface)] px-2.5 py-1 text-[11px] font-mono font-bold text-[var(--text-heading)]">VISA</span>
                <span class="rounded-md border border-[var(--border-card)] bg-[var(--surface)] px-2.5 py-1 text-[11px] font-mono font-bold text-[var(--text-heading)]">MasterCard</span>
                <span class="rounded-md border border-[var(--border-card)] bg-[var(--surface)] px-2.5 py-1 text-[11px] font-mono font-bold text-[var(--text-heading)]">Al-Kuraimi</span>
                <span class="rounded-md border border-[var(--border-card)] bg-[var(--surface)] px-2.5 py-1 text-[11px] font-mono font-bold text-[var(--text-heading)]">Bank Transfer</span>
                <span class="rounded-md border border-[var(--border-card)] bg-[var(--surface)] px-2.5 py-1 text-[11px] font-mono font-bold text-[var(--text-heading)]">Cash</span>
            </div>

            <div class="flex items-center gap-3 text-xs text-[var(--text-muted)]">
                <span class="flex items-center gap-1.5 font-medium">
                    <span class="size-2 rounded-full bg-emerald-500"></span>
                    <span>{{ __('hardcoded_home.footer.concierge_active') }}</span>
                </span>
                <span class="text-[var(--border-subtle)]">|</span>
                <span class="font-mono text-[11px] text-[var(--accent-gold)]">MADAR TRAVEL ATELIER v2.0</span>
            </div>
        </div>

        {{-- Copyright & Legal --}}
        <div class="mt-6 flex flex-col gap-3 border-t border-[var(--border-subtle)] pt-6 text-xs text-[var(--text-muted)] sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ $year }} {{ __('messages.app.name') }}. {{ __('messages.footer.rights') }}</p>
            <div class="flex flex-wrap items-center gap-4">
                @if (\Illuminate\Support\Facades\Route::has('legal.show'))
                    <a class="hover:!text-[var(--accent-gold)] transition-colors" href="{{ route('legal.show', ['key' => 'terms']) }}">{{ __('messages.legal.terms.title') }}</a>
                    <a class="hover:!text-[var(--accent-gold)] transition-colors" href="{{ route('legal.show', ['key' => 'privacy']) }}">{{ __('messages.legal.privacy.title') }}</a>
                    <a class="hover:!text-[var(--accent-gold)] transition-colors" href="{{ route('legal.show', ['key' => 'cancellation-refund']) }}">{{ __('messages.legal.cancellation.title') }}</a>
                @endif
                <span class="text-[var(--border-subtle)] hidden sm:inline">|</span>
                <span class="text-[var(--accent-gold)] font-bold">✦ {{ __('messages.footer.signature') }}</span>
            </div>
        </div>
    </div>
</footer>
