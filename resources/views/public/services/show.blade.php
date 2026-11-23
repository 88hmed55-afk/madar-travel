@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($service, 'name'))

@section('content')
    @php
        $description = madar_field($service, 'description', app()->getLocale(), '');
        $requirements = is_array($service->requirements) ? $service->requirements : [];
        $typeLabel = madar_field($service->serviceType ?? null, 'name', app()->getLocale(), __('messages.common.service'));

        // Choose an atmospheric frame from the collection using the type/service name; never invent content.
        $serviceImage = 'blog-travel-planning';
        $imageHints = strtolower(
            (string) data_get($service, 'serviceType.slug', '')
            .' '.(string) data_get($service, 'slug', '')
            .' '.madar_field($service, 'name', app()->getLocale(), '')
        );
        $imageMap = [
            'flight' => 'flight-terminal',
            'air' => 'flight-above-clouds',
            'hotel' => 'hotel-boutique-suite',
            'stay' => 'hotel-boutique-suite',
            'tour' => 'activity-forest-walk',
            'excursion' => 'activity-forest-walk',
            'transfer' => 'destination-dubai-marina',
        ];
        foreach ($imageMap as $needle => $mappedImage) {
            if (str_contains($imageHints, $needle)) {
                $serviceImage = $mappedImage;
                break;
            }
        }
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted" aria-label="{{ __('messages.nav.services') }}">
            <a class="link" href="{{ route('services.index') }}">{{ __('messages.services.index.title') }}</a>
            <span aria-hidden="true">/</span>
            <span>{{ madar_field($service, 'name') }}</span>
        </nav>

        {{-- EDITORIAL HEADER BAND — banner-less, image-led --}}
        <section class="relative isolate overflow-hidden rounded-3xl border border-border-card bg-carbon text-ivory" aria-labelledby="service-title">
            <div class="grid lg:grid-cols-12">
                <div class="px-6 py-10 sm:px-10 sm:py-14 lg:col-span-7 lg:px-12 lg:py-16">
                    <span class="section-index !text-brass">01</span>
                    <p class="eyebrow mt-5 !text-brass">{{ __('messages.services.show.eyebrow') }}</p>
                    <h1 id="service-title" class="type-editorial mt-3 !text-ivory">{{ madar_field($service, 'name') }}</h1>
                    @if ($description !== '')
                        <p class="mt-5 max-w-2xl whitespace-pre-line text-sm leading-relaxed text-ivory/75 sm:text-base">{{ $description }}</p>
                    @endif
                    <div class="mt-7 flex flex-wrap items-center gap-4">
                        <span class="chip !border-brass/40 !bg-brass/10 !text-brass">{{ $typeLabel }}</span>
                        <span class="h-px w-14 bg-brass/60" aria-hidden="true"></span>
                    </div>
                </div>
                <div class="relative min-h-[240px] overflow-hidden bg-canvas lg:col-span-5 lg:min-h-[420px]">
                    <x-responsive-image :image="$serviceImage" :alt="''" sizes="(max-width: 1024px) 100vw, 42vw" class="absolute inset-0 size-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-carbon/40 to-transparent" aria-hidden="true"></div>
                </div>
            </div>
        </section>

        <div class="mt-10 grid gap-8 lg:grid-cols-[1fr_20rem]">
            <article class="min-w-0 space-y-8">
                {{-- OUTCOME / PROCESS / CONCIERGE — ruled editorial notes --}}
                <section class="grid gap-6 border-y border-border-card py-8 lg:grid-cols-12" aria-labelledby="service-notes-title">
                    <div class="lg:col-span-4">
                        <p class="eyebrow">{{ __('messages.editorial.services.eyebrow') }}</p>
                        <h2 id="service-notes-title" class="type-section mt-2">{{ __('messages.editorial.concierge.title') }}</h2>
                    </div>
                    <dl class="divide-y divide-border-subtle lg:col-span-8">
                        <div class="grid gap-2 py-4 first:pt-0 sm:grid-cols-12">
                            <dt class="type-meta sm:col-span-4">{{ __('messages.services.show.outcome') }}</dt>
                            <dd class="text-sm leading-relaxed text-body sm:col-span-8">{{ __('messages.services.index.lead') }}</dd>
                        </div>
                        <div class="grid gap-2 py-4 sm:grid-cols-12">
                            <dt class="type-meta sm:col-span-4">{{ __('messages.services.show.process') }}</dt>
                            <dd class="text-sm leading-relaxed text-body sm:col-span-8">{{ __('messages.editorial.services.text') }}</dd>
                        </div>
                        <div class="grid gap-2 py-4 last:pb-0 sm:grid-cols-12">
                            <dt class="type-meta sm:col-span-4">{{ __('messages.services.show.concierge') }}</dt>
                            <dd class="text-sm leading-relaxed text-body sm:col-span-8">{{ __('messages.editorial.concierge.text') }}</dd>
                        </div>
                    </dl>
                </section>

                @if (count($requirements) > 0)
                    <section class="card-pad">
                        <h2 class="text-lg font-bold text-primary">{{ __('messages.services.requirements') }}</h2>
                        <ul class="mt-4 space-y-2 text-sm text-muted">
                            @foreach ($requirements as $requirement)
                                <li class="flex gap-2">
                                    <span class="mt-1.5 size-1.5 shrink-0 rounded-full bg-brass" aria-hidden="true"></span>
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
                                <a class="card p-4 transition hover:border-brass" href="{{ route('services.show', $item) }}">
                                    <p class="font-semibold text-primary">{{ madar_field($item, 'name') }}</p>
                                    <span class="link mt-2 inline-block text-xs">{{ __('messages.common.view_details') }}</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </article>

            <aside class="h-fit space-y-4 lg:sticky sticky-below-header">
                <div class="card-pad">
                    <p class="text-xs text-muted">{{ __('messages.services.fee_from') }}</p>
                    <p class="mt-1 text-2xl font-bold text-primary">
                        @if ($service->default_fee !== null)
                            {{ madar_display_money($service->default_fee, data_get($service, 'currency.code')) }}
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
