@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.services.index.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        {{-- High-End Cinematic Page Banner --}}
        <x-page-banner class="mb-10"
                       :title="__('messages.services.index.title')"
                       :subtitle="__('messages.services.index.intro')"
                       :eyebrow="__('messages.home.services.eyebrow')"
                       image="hero-cta" />

        @if ($types->isEmpty() && $services->isEmpty())
            <x-empty-state :message="__('messages.services.empty')" />
        @else
            <div class="space-y-12">
                @foreach ($types as $type)
                    @php $typeServices = $services->get($type->id, collect()); @endphp
                    @if ($typeServices->isNotEmpty())
                        <section aria-labelledby="service-type-{{ $type->id }}">
                            <div class="flex items-center gap-3 mb-6">
                                <span class="size-2 rounded-full bg-accent"></span>
                                <h2 id="service-type-{{ $type->id }}" class="font-display text-2xl font-black text-heading">{{ madar_field($type, 'name') }}</h2>
                            </div>
                            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($typeServices as $service)
                                    <article class="card flex h-full flex-col justify-between p-6 sm:p-7 border border-border-card bg-surface shadow-sm hover:border-accent hover:-translate-y-1 transition-all duration-300">
                                        <div>
                                            <span class="inline-flex size-10 items-center justify-center rounded-xl bg-accent/15 text-accent font-bold mb-4">
                                                ✦
                                            </span>
                                            <h3 class="font-display text-lg font-bold text-heading">{{ madar_field($service, 'name') }}</h3>
                                            @php $description = madar_field($service, 'description', app()->getLocale(), ''); @endphp
                                            @if ($description !== '')
                                                <p class="muted mt-2 text-xs leading-relaxed line-clamp-3">{{ $description }}</p>
                                            @endif
                                        </div>

                                        <div class="mt-6 pt-4 border-t border-border-subtle flex items-end justify-between gap-3">
                                            <div>
                                                <p class="text-[11px] text-muted">{{ __('messages.services.fee_from') }}</p>
                                                <p class="font-display text-base font-bold text-heading mt-0.5">
                                                    @if ($service->default_fee !== null)
                                                        {{ madar_money($service->default_fee, data_get($service, 'currency.code')) }}
                                                    @else
                                                        {{ __('messages.common.price_on_request') }}
                                                    @endif
                                                </p>
                                            </div>
                                            <a class="btn-primary btn-sm" href="{{ route('services.show', $service) }}">
                                                <span>{{ __('messages.common.view_details') }}</span>
                                                <span class="flip-icon" aria-hidden="true">&rarr;</span>
                                            </a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach
            </div>
        @endif
    </div>
@endsection
