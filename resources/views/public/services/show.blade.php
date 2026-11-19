@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($service, 'name'))

@section('content')
    @php
        $description = madar_field($service, 'description', app()->getLocale(), '');
        $requirements = is_array($service->requirements) ? $service->requirements : [];
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted" aria-label="{{ __('messages.nav.services') }}">
            <a class="link" href="{{ route('services.index') }}">{{ __('messages.services.index.title') }}</a>
            <span aria-hidden="true">/</span>
            <span>{{ madar_field($service, 'name') }}</span>
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_20rem]">
            <article class="min-w-0 space-y-8">
                <header>
                    <p class="eyebrow mb-2">{{ madar_field($service->serviceType ?? null, 'name', app()->getLocale(), __('messages.common.service')) }}</p>
                    <h1 class="text-3xl font-bold text-primary sm:text-4xl">{{ madar_field($service, 'name') }}</h1>
                    @if ($description !== '')
                        <p class="muted mt-4 whitespace-pre-line">{{ $description }}</p>
                    @endif
                </header>

                @if (count($requirements) > 0)
                    <section class="card-pad">
                        <h2 class="text-lg font-bold text-primary">{{ __('messages.services.requirements') }}</h2>
                        <ul class="mt-4 space-y-2 text-sm text-muted">
                            @foreach ($requirements as $requirement)
                                <li class="flex gap-2">
                                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-forest" aria-hidden="true"></span>
                                    <span>{{ is_scalar($requirement) ? $requirement : madar_field($requirement, 'label') }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif

                <x-alert tone="warning">{{ __('messages.services.no_guarantee') }}</x-alert>

                @if ($related->isNotEmpty())
                    <section>
                        <h2 class="text-xl font-bold text-primary">{{ __('messages.services.index.title') }}</h2>
                        <div class="mt-4 grid gap-3 sm:grid-cols-2">
                            @foreach ($related as $item)
                                <a class="card p-4 transition hover:border-forest" href="{{ route('services.show', $item) }}">
                                    <p class="font-semibold text-primary">{{ madar_field($item, 'name') }}</p>
                                    <span class="link mt-2 inline-block text-xs">{{ __('messages.common.view_details') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </article>

            <aside class="h-fit space-y-4 lg:sticky lg:top-6">
                <div class="card-pad">
                    <p class="text-xs text-muted">{{ __('messages.services.fee_from') }}</p>
                    <p class="mt-1 text-2xl font-bold text-primary">
                        @if ($service->default_fee !== null)
                            {{ madar_money($service->default_fee, data_get($service, 'currency.code')) }}
                        @else
                            {{ __('messages.common.price_on_request') }}
                        @endif
                    </p>
                    @if (\Illuminate\Support\Facades\Route::has('booking.create'))
                        <a class="btn-primary mt-5 w-full" href="{{ route('booking.create', ['service_type' => 'service', 'service_ref_id' => $service->id]) }}">
                            {{ __('messages.services.request') }}
                        </a>
                    @endif
                </div>
            </aside>
        </div>
    </div>
@endsection
