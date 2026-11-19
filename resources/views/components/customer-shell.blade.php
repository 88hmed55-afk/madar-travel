@props([
    'title' => '',
    'subtitle' => null,
    'eyebrow' => null,
    'image' => null,
])

<div class="container-madar py-10 sm:py-14">
    <x-page-banner class="mb-6" :title="$title" :subtitle="$subtitle" :eyebrow="$eyebrow ?? __('messages.nav.dashboard')" :image="$image" />

    <nav class="mb-6 flex flex-wrap items-center gap-2 border border-sand bg-surface p-2 shadow-card"
         style="border-radius: var(--radius-card)"
         aria-label="{{ __('messages.nav.account') }}">
        <x-orbit-mark class="mx-2 size-6 text-brass" :showNodes="false" />
        <x-nav-link route="customer.dashboard" :label="__('messages.customer.dashboard.title')" />
        <x-nav-link route="customer.bookings.index" :label="__('messages.customer.bookings.title')" pattern="customer.bookings.*" />
        <x-nav-link route="customer.notifications.index" :label="__('messages.common.notifications')" pattern="customer.notifications.*" />
        <x-nav-link route="customer.profile.edit" :label="__('messages.common.profile')" pattern="customer.profile.*" />
    </nav>

    {{ $slot }}
</div>
