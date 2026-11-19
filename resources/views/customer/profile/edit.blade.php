@extends('layouts.app')

@section('title', __('messages.customer.profile.title'))

@section('content')
    <x-customer-shell :title="__('messages.customer.profile.title')"
                      :subtitle="__('messages.customer.profile.intro')"
                      :eyebrow="__('messages.common.profile')">
        <div class="grid gap-6 lg:grid-cols-[1fr_18rem]">
            <form method="POST" action="{{ route('customer.profile.update') }}" class="surface-card space-y-6 p-6 reveal">
                @csrf
                @method('PATCH')

                <section>
                    <h2 class="font-display text-base font-bold text-primary">{{ __('messages.customer.profile.contact') }}</h2>
                    <div class="mt-4 space-y-5">
                        <x-field name="name" :label="__('messages.auth.name')" :value="old('name', $user->name)" required />
                        <x-field name="email" type="email" :label="__('messages.auth.email')" :value="$user->email" :help="__('messages.customer.profile.intro')" disabled />
                        <x-field name="phone" type="tel" :label="__('messages.common.phone')" :value="old('phone', $user->phone)" />
                    </div>
                </section>

                <section class="border-t border-sand pt-6">
                    <h2 class="font-display text-base font-bold text-primary">{{ __('messages.customer.profile.preferences') }}</h2>
                    <div class="mt-4 grid gap-5 sm:grid-cols-2">
                        <x-field name="preferred_locale" type="select" :label="__('messages.customer.profile.locale')" :value="old('preferred_locale', $user->preferred_locale)" :options="[
                            'ar' => __('messages.nav.language').' — العربية',
                            'en' => __('messages.nav.language').' — English',
                        ]" required />
                        <x-field name="timezone" :label="__('messages.common.time')" :value="old('timezone', $user->timezone)" />
                    </div>
                </section>

                <button class="btn-primary" type="submit">{{ __('messages.customer.profile.save') }}</button>
            </form>

            <aside class="h-fit surface-card p-6">
                <div class="inline-flex size-11 items-center justify-center rounded-sm bg-secondary/10 text-secondary" aria-hidden="true">
                    <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg>
                </div>
                <h2 class="mt-4 font-display text-base font-bold text-primary">{{ __('messages.common.profile') }}</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-muted">{{ __('messages.common.reference') }}</dt>
                        <dd class="font-mono font-semibold text-primary" dir="ltr">{{ $customer?->customer_no ?? __('messages.common.not_available') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">{{ __('messages.customer.profile.locale') }}</dt>
                        <dd class="font-semibold text-primary">{{ strtoupper((string) $user->preferred_locale) }}</dd>
                    </div>
                </dl>
                @if (\Illuminate\Support\Facades\Route::has('2fa.setup'))
                    <a class="btn-ghost btn-sm mt-6 w-full" href="{{ route('2fa.setup') }}">{{ __('messages.auth.2fa.setup.title') }}</a>
                @endif
            </aside>
        </div>
    </x-customer-shell>
@endsection
