@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.services.index.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.services.index.title')"
                       :subtitle="__('messages.services.index.intro')"
                       :eyebrow="__('messages.home.services.eyebrow')" />

        @if ($types->isEmpty() && $services->isEmpty())
            <x-empty-state :message="__('messages.services.empty')" />
        @else
            <div class="space-y-10">
                @foreach ($types as $type)
                    @php $typeServices = $services->get($type->id, collect()); @endphp
                    @if ($typeServices->isNotEmpty())
                        <section aria-labelledby="service-type-{{ $type->id }}">
                            <h2 id="service-type-{{ $type->id }}" class="text-xl font-bold text-primary">{{ madar_field($type, 'name') }}</h2>
                            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($typeServices as $service)
                                    <article class="card flex h-full flex-col gap-3 p-5">
                                        <h3 class="text-base font-bold text-primary">{{ madar_field($service, 'name') }}</h3>
                                        @php $description = madar_field($service, 'description', app()->getLocale(), ''); @endphp
                                        @if ($description !== '')
                                            <p class="muted line-clamp-3">{{ $description }}</p>
                                        @endif
                                        <div class="mt-auto flex items-end justify-between gap-3">
                                            <div>
                                                <p class="text-xs text-muted">{{ __('messages.services.fee_from') }}</p>
                                                <p class="font-semibold text-primary">
                                                    @if ($service->default_fee !== null)
                                                        {{ madar_money($service->default_fee, data_get($service, 'currency.code')) }}
                                                    @else
                                                        {{ __('messages.common.price_on_request') }}
                                                    @endif
                                                </p>
                                            </div>
                                            <a class="btn-ghost btn-sm" href="{{ route('services.show', $service) }}">{{ __('messages.common.view_details') }}</a>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </section>
                    @endif
                @endforeach

                @foreach ($services->keys()->diff($types->pluck('id')) as $orphanTypeId)
                    <section>
                        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($services->get($orphanTypeId) as $service)
                                <article class="card flex h-full flex-col gap-3 p-5">
                                    <h3 class="text-base font-bold text-primary">{{ madar_field($service, 'name') }}</h3>
                                    <a class="link mt-auto text-sm" href="{{ route('services.show', $service) }}">{{ __('messages.common.view_details') }} <span aria-hidden="true">&rarr;</span></a>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endif
    </div>
@endsection
