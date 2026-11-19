@php
    $navGroups = [
        ['label' => __('messages.admin.nav.overview'), 'links' => [
            ['admin.dashboard', __('messages.admin.dashboard.title'), 'admin.dashboard'],
        ]],
        ['label' => __('messages.admin.nav.operations'), 'links' => [
            ['admin.requests.index', __('messages.admin.nav.requests'), 'admin.requests.*'],
            ['admin.bookings.index', __('messages.admin.nav.bookings'), 'admin.bookings.*'],
            ['admin.quotes.index', __('messages.admin.nav.quotes'), 'admin.quotes.*'],
            ['admin.payments.index', __('messages.admin.nav.payments'), 'admin.payments.*'],
            ['admin.invoices.index', __('messages.admin.nav.invoices'), 'admin.invoices.*'],
            ['admin.refunds.index', __('messages.admin.nav.refunds'), 'admin.refunds.*'],
        ]],
        ['label' => __('messages.admin.nav.catalog'), 'links' => [
            ['admin.destinations.index', __('messages.admin.nav.destinations'), 'admin.destinations.*'],
            ['admin.packages.index', __('messages.admin.nav.packages'), 'admin.packages.*'],
            ['admin.departures.index', __('messages.admin.nav.departures'), 'admin.departures.*'],
            ['admin.service-products.index', __('messages.admin.nav.service_products'), 'admin.service-products.*'],
        ]],
        ['label' => __('messages.admin.nav.finance'), 'links' => [
            ['admin.currencies.index', __('messages.admin.nav.currencies'), 'admin.currencies.*'],
            ['admin.payment-methods.index', __('messages.admin.nav.payment_methods'), 'admin.payment-methods.*'],
            ['admin.promotions.index', __('messages.admin.nav.promotions'), 'admin.promotions.*'],
            ['admin.policies.index', __('messages.admin.nav.policies'), 'admin.policies.*'],
        ]],
        ['label' => __('messages.admin.nav.desks'), 'links' => [
            ['admin.flight-desk.index', __('messages.admin.nav.flight_desk'), 'admin.flight-desk.*'],
            ['admin.hotel-desk.index', __('messages.admin.nav.hotel_desk'), 'admin.hotel-desk.*'],
            ['admin.services.index', __('messages.admin.nav.services'), 'admin.services.*'],
            ['admin.suppliers.index', __('messages.admin.nav.suppliers'), 'admin.suppliers.*'],
        ]],
        ['label' => __('messages.admin.nav.customers'), 'links' => [
            ['admin.customers.index', __('messages.admin.nav.customers_list'), 'admin.customers.*'],
            ['admin.travelers.index', __('messages.admin.nav.travelers'), 'admin.travelers.*'],
            ['admin.contacts.index', __('messages.admin.nav.contacts'), 'admin.contacts.*'],
            ['admin.reviews.index', __('messages.admin.nav.reviews'), 'admin.reviews.*'],
        ]],
        ['label' => __('messages.admin.nav.content'), 'links' => [
            ['admin.pages.index', __('messages.admin.nav.pages'), 'admin.pages.*'],
            ['admin.blog.index', __('messages.admin.nav.blog'), 'admin.blog.*'],
            ['admin.faqs.index', __('messages.admin.nav.faq'), 'admin.faqs.*'],
            ['admin.media.index', __('messages.admin.nav.media'), 'admin.media.*'],
            ['admin.notifications.index', __('messages.admin.nav.notifications'), 'admin.notifications.*'],
        ]],
        ['label' => __('messages.admin.nav.system'), 'links' => [
            ['admin.reports.index', __('messages.admin.nav.reports'), 'admin.reports.*'],
            ['admin.logs.index', __('messages.admin.nav.logs'), 'admin.logs.*'],
            ['admin.users.index', __('messages.admin.nav.users'), 'admin.users.*'],
            ['admin.branches.index', __('messages.admin.nav.branches'), 'admin.branches.*'],
            ['admin.roles.index', __('messages.admin.nav.roles'), 'admin.roles.*'],
            ['admin.settings.index', __('messages.admin.nav.settings'), 'admin.settings.*'],
        ]],
    ];
@endphp

<aside class="fixed inset-y-0 start-0 z-50 flex w-72 flex-col border-e border-sand bg-surface shadow-card transition-transform duration-200 lg:sticky lg:top-0 lg:h-screen lg:translate-x-0 lg:shadow-none motion-reduce:transform-none"
       :class="open ? 'translate-x-0' : '-translate-x-full'"
       aria-label="{{ __('messages.nav.admin') }}">
    <div class="flex h-16 shrink-0 items-center justify-between border-b border-sand px-5">
        <a href="{{ \Illuminate\Support\Facades\Route::has('admin.dashboard') ? route('admin.dashboard') : url('/') }}" class="flex items-center gap-2.5">
            <span class="admin-brand" aria-hidden="true">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3.5 9.5h17M3.5 14.5h17"/></svg>
            </span>
            <span>
                <span class="block font-display text-base font-bold leading-tight text-primary">{{ __('messages.app.name') }}</span>
                <span class="block text-[10px] font-semibold uppercase tracking-[0.16em] text-muted">{{ __('messages.nav.admin') }}</span>
            </span>
        </a>
        <button type="button" class="btn-quiet lg:hidden" x-on:click="close()" aria-label="{{ __('messages.common.close') }}">
            <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M6 6l12 12M18 6 6 18"/></svg>
        </button>
    </div>

    <nav class="admin-nav min-h-0 flex-1 space-y-5 overflow-y-auto px-3 py-5" aria-label="{{ __('messages.nav.menu') }}">
        @foreach ($navGroups as $group)
            <div>
                <p class="px-3 pb-1.5 text-[10px] font-bold uppercase tracking-[0.18em] text-brass">{{ $group['label'] }}</p>
                <div class="space-y-0.5">
                    @foreach ($group['links'] as $link)
                        <x-nav-link :route="$link[0]" :label="$link[1]" :pattern="$link[2]" x-on:click="close()" />
                    @endforeach
                </div>
            </div>
        @endforeach
    </nav>

    <div class="shrink-0 border-t border-sand p-4">
        <div class="rounded-sm bg-canvas px-3 py-2.5">
            <p class="text-[11px] font-bold text-primary">{{ __('messages.app.name') }}</p>
            <p class="mt-0.5 text-[10px] leading-relaxed text-muted">{{ __('messages.app.tagline') }}</p>
        </div>
    </div>
</aside>

<div x-cloak x-show="open" x-on:click="close()" class="fixed inset-0 z-40 bg-primary/40 backdrop-blur-sm lg:hidden" aria-hidden="true"></div>
