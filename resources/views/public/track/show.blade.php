@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.track.show.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <div class="mx-auto max-w-3xl">
            <x-section-heading :title="__('messages.track.show.title')" />
            <x-alert tone="info">{{ __('messages.track.limited_notice') }}</x-alert>

            <div class="card-pad mt-6">
                <dl class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <dt class="text-xs text-muted">{{ __('messages.booking.confirmation.reference') }}</dt>
                        <dd class="mt-1 font-mono text-base font-bold text-primary" dir="ltr">{{ $request->public_reference }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">{{ __('messages.common.status') }}</dt>
                        <dd class="mt-1"><x-status-pill :status="$request->status" /></dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">{{ __('messages.common.created_at') }}</dt>
                        <dd class="mt-1 font-medium text-primary">{{ madar_date_label($request->created_at, true) }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">{{ __('messages.booking.service_type') }}</dt>
                        <dd class="mt-1 font-medium text-primary">{{ $request->service_type }}</dd>
                    </div>
                </dl>
            </div>

            @if ($request->booking)
                <div class="card-pad mt-5">
                    <h2 class="text-base font-bold text-primary">{{ __('messages.customer.bookings.show.title') }}</h2>
                    <p class="muted mt-2">{{ __('messages.track.limited_notice') }}</p>
                </div>
            @endif

            <div class="mt-6">
                <a class="btn-ghost" href="{{ route('track.create') }}">{{ __('messages.common.back') }}</a>
            </div>
        </div>
    </div>
@endsection
