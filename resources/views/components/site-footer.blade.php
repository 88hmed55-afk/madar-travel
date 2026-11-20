@php
    $year = date('Y');
    $demoMode = function_exists('madar_setting') && madar_setting('demo_content_enabled', false);
@endphp

<footer class="relative mt-32 overflow-hidden border-t border-[var(--border-subtle)] bg-[var(--surface-elevated)] text-[var(--text-body)]" aria-label="{{ __('messages.footer.title') }}">
    {{-- Ambient Orbit Background Glows --}}
    <div class="pointer-events-none absolute -start-40 -top-52 size-[36rem] rounded-full border border-[var(--accent-gold)]/10 bg-[var(--accent-gold)]/5 blur-3xl" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -end-32 bottom-0 size-[30rem] rounded-full border border-[var(--accent-tech)]/10 bg-[var(--accent-tech)]/5 blur-3xl" aria-hidden="true"></div>

    <div class="orbit-rule absolute inset-x-0 top-0" aria-hidden="true"></div>

    <div class="container-madar relative py-16 sm:py-20">
        <div class="grid gap-12 lg:grid-cols-12 lg:gap-10">
            {{-- Brand Column --}}
            <div class="lg:col-span-4">
                <div class="flex items-center gap-3">
                    <div class="flex size-11 items-center justify-center rounded-xl border border-[var(--border-accent)] bg-[var(--surface)] shadow-[var(--glow-gold)]">
                        <x-orbit-mark class="size-8 text-[var(--accent-gold)]" :showNodes="false" />
                    </div>
                    <span class="font-display text-2xl font-extrabold tracking-[0.16em] text-[var(--text-heading)]">MADAR</span>
                </div>
                <p class="type-editorial mt-6 max-w-md !text-2xl leading-snug !text-[var(--text-heading)]">
                    {{ __('messages.tagline') }}
                </p>
                <p class="mt-4 max-w-sm text-xs leading-relaxed text-[var(--text-muted)]">{{ __('messages.footer.about') }}</p>
                
                <div class="mt-8 flex flex-wrap gap-3">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary !px-5 !py-2.5 text-xs">{{ __('messages.cta.talk') }}</a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('track.create'))
                        <a href="{{ route('track.create') }}" class="btn-secondary !px-5 !py-2.5 text-xs">{{ __('messages.nav.track') }}</a>
                    @endif
                </div>
            </div>

            {{-- Explore Column --}}
            <div class="lg:col-span-2">
                <h2 class="type-meta !text-[var(--accent-gold)]">{{ __('messages.footer.explore') }}</h2>
                <ul class="mt-6 space-y-3.5 text-sm">
                    <li><x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="packages.index" :label="__('messages.nav.packages')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="flights.search" :label="__('messages.nav.flights')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="offers.index" :label="__('messages.nav.offers')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                </ul>
            </div>

            {{-- Services Column --}}
            <div class="lg:col-span-2">
                <h2 class="type-meta !text-[var(--accent-gold)]">{{ __('messages.footer.services') }}</h2>
                <ul class="mt-6 space-y-3.5 text-sm">
                    <li><x-nav-link route="services.index" :label="__('messages.nav.services')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="blog.index" :label="__('messages.nav.blog')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    <li><x-nav-link route="faq.index" :label="__('messages.nav.faq')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    @if (\Illuminate\Support\Facades\Route::has('pages.show'))
                        <li><x-nav-link route="pages.show" :params="['slug' => 'about']" :label="__('messages.footer.about_us')" class="!px-0 !py-0 text-sm text-[var(--text-muted)] hover:!text-[var(--accent-gold)]" /></li>
                    @endif
                </ul>
            </div>

            {{-- Live Atelier Box & Trust --}}
            <div class="lg:col-span-4">
                <h2 class="type-meta !text-[var(--accent-gold)]">{{ __('messages.footer.stay_close') }}</h2>
                <p class="mt-4 max-w-sm text-xs leading-relaxed text-[var(--text-muted)]">{{ __('messages.footer.stay_close_text') }}</p>
                <div class="mt-6 border border-[var(--border-card)] bg-[var(--surface)] p-5 rounded-xl shadow-lg">
                    <div class="flex items-center gap-2">
                        <span class="size-2 rounded-full bg-emerald-500 animate-pulse"></span>
                        <p class="text-xs font-bold text-[var(--text-heading)]">{{ __('messages.contact.hours') }}</p>
                    </div>
                    <p class="mt-2 text-xs text-[var(--text-muted)]">{{ __('messages.footer.response_note') }}</p>
                </div>
                @if ($demoMode)
                    <div class="mt-5">
                        <span class="badge-demo">{{ __('messages.footer.demo_notice') }}</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Copyright & Legal --}}
        <div class="mt-16 flex flex-col gap-4 border-t border-[var(--border-subtle)] pt-8 text-xs text-[var(--text-muted)] sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ $year }} {{ __('messages.app.name') }}. {{ __('messages.footer.rights') }}</p>
            <div class="flex flex-col gap-2 sm:items-end">
                <div class="flex flex-wrap items-center gap-4">
                    @if (\Illuminate\Support\Facades\Route::has('legal.show'))
                        <a class="hover:!text-[var(--accent-gold)]" href="{{ route('legal.show', ['key' => 'terms']) }}">{{ __('messages.legal.terms.title') }}</a>
                        <a class="hover:!text-[var(--accent-gold)]" href="{{ route('legal.show', ['key' => 'privacy']) }}">{{ __('messages.legal.privacy.title') }}</a>
                        <a class="hover:!text-[var(--accent-gold)]" href="{{ route('legal.show', ['key' => 'cancellation-refund']) }}">{{ __('messages.legal.cancellation.title') }}</a>
                    @endif
                </div>
                <div class="flex items-center gap-4">
                    <span>{{ __('messages.footer.built_for') }}</span>
                    <span class="text-[var(--accent-gold)]">★ MADAR ATELIER 2.0</span>
                </div>
            </div>
        </div>
    </div>
</footer>
