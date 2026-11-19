@php
    $year = date('Y');
    $demoMode = function_exists('madar_setting') && madar_setting('demo_content_enabled', false);
@endphp

<footer class="relative mt-24 overflow-hidden bg-obsidian text-ivory" aria-label="{{ __('messages.footer.title') }}">
    <div class="pointer-events-none absolute -start-40 -top-52 size-[34rem] rounded-full border border-brass/10" aria-hidden="true"></div>
    <div class="pointer-events-none absolute -end-32 bottom-0 size-[26rem] rounded-full border border-brass/10" aria-hidden="true"></div>

    <div class="orbit-rule absolute inset-x-0 top-0 opacity-50" aria-hidden="true"></div>

    <div class="container-madar relative py-14 sm:py-16">
        <div class="grid gap-10 lg:grid-cols-12 lg:gap-8">
            <div class="lg:col-span-4">
                <div class="flex items-center gap-3">
                    <x-orbit-mark class="size-11 text-brass" :showNodes="false" />
                    <span class="font-display text-xl font-semibold tracking-[0.16em] text-ivory">MADAR</span>
                </div>
                <p class="type-editorial mt-6 max-w-md !text-2xl leading-snug !text-ivory/90">
                    {{ __('messages.tagline') }}
                </p>
                <p class="mt-4 max-w-sm text-xs leading-relaxed text-ivory/55">{{ __('messages.footer.about') }}</p>
                <div class="mt-6 flex flex-wrap gap-2">
                    @if (\Illuminate\Support\Facades\Route::has('contact.create'))
                        <a href="{{ route('contact.create') }}" class="btn-primary btn-sm">{{ __('messages.cta.talk') }}</a>
                    @endif
                    @if (\Illuminate\Support\Facades\Route::has('track.create'))
                        <a href="{{ route('track.create') }}" class="btn border border-ivory/25 px-3 py-1.5 text-xs text-ivory hover:border-brass hover:text-brass">{{ __('messages.nav.track') }}</a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-2">
                <h2 class="type-meta !text-brass">{{ __('messages.footer.explore') }}</h2>
                <ul class="mt-5 space-y-3 text-sm text-ivory/65">
                    <li><x-nav-link route="destinations.index" :label="__('messages.nav.destinations')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    <li><x-nav-link route="packages.index" :label="__('messages.nav.packages')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    <li><x-nav-link route="hotels.search" :label="__('messages.nav.hotels')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    <li><x-nav-link route="flights.search" :label="__('messages.nav.flights')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    <li><x-nav-link route="offers.index" :label="__('messages.nav.offers')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h2 class="type-meta !text-brass">{{ __('messages.footer.services') }}</h2>
                <ul class="mt-5 space-y-3 text-sm text-ivory/65">
                    <li><x-nav-link route="services.index" :label="__('messages.nav.services')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    <li><x-nav-link route="blog.index" :label="__('messages.nav.blog')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    <li><x-nav-link route="faq.index" :label="__('messages.nav.faq')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    @if (\Illuminate\Support\Facades\Route::has('pages.show'))
                        <li><x-nav-link route="pages.show" :params="['slug' => 'about']" :label="__('messages.footer.about_us')" class="!px-0 !py-0 !text-sm !text-ivory/65 hover:!text-ivory" /></li>
                    @endif
                </ul>
            </div>

            <div class="lg:col-span-4">
                <h2 class="type-meta !text-brass">{{ __('messages.footer.stay_close') }}</h2>
                <p class="mt-5 max-w-sm text-xs leading-relaxed text-ivory/55">{{ __('messages.footer.stay_close_text') }}</p>
                <div class="mt-5 border border-ivory/15 bg-ivory/5 p-4" style="border-radius: var(--radius-card)">
                    <p class="text-xs font-semibold text-ivory">{{ __('messages.contact.hours') }}</p>
                    <p class="mt-1 text-xs text-ivory/55">{{ __('messages.footer.response_note') }}</p>
                </div>
                @if ($demoMode)
                    <p class="badge-demo mt-5 bg-brass/20 text-ivory">{{ __('messages.footer.demo_notice') }}</p>
                @endif
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-3 border-t border-ivory/10 pt-6 text-xs text-ivory/45 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ $year }} {{ __('messages.app.name') }}. {{ __('messages.footer.rights') }}</p>
            <p>{{ __('messages.footer.built_for') }}</p>
        </div>
    </div>
</footer>
