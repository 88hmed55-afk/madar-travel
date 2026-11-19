@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.requests.title').' '.$request->public_reference)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.requests.index') }}">{{ __('messages.admin.requests.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">{{ $request->public_reference }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-mono text-2xl font-bold text-primary" dir="ltr">{{ $request->public_reference }}</h1>
                <p class="muted mt-1">{{ madar_date_label($request->created_at, true) }}</p>
            </div>
            <x-status-pill :status="$request->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.customer') }}</dt><dd class="font-semibold text-primary">{{ data_get($request, 'customer.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.booking.service_type') }}</dt><dd class="font-semibold text-primary">{{ $request->service_type }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.assigned') }}</dt><dd class="font-semibold text-primary">{{ data_get($request, 'assignee.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.source') }}</dt><dd class="font-semibold text-primary">{{ $request->source ?? __('messages.common.not_available') }}</dd></div>
        </dl>

        @if (! empty($request->notes))
            <div class="mt-6 border-t border-sand pt-5">
                <p class="text-xs text-muted">{{ __('messages.common.notes') }}</p>
                <p class="muted mt-1 whitespace-pre-line">{{ $request->notes }}</p>
            </div>
        @endif

        @if ($request->booking)
            <div class="mt-6 rounded-sm bg-forest/5 p-4 text-sm">
                {{ __('messages.customer.bookings.show.title') }}:
                <a class="link font-mono" href="{{ route('admin.bookings.show', $request->booking) }}" dir="ltr">{{ $request->booking->booking_no }}</a>
            </div>
        @endif

        <div class="mt-6 flex flex-wrap gap-2 border-t border-sand pt-5">
            @unless ($request->booking)
                <form method="POST" action="{{ route('admin.requests.convert', $request) }}">
                    @csrf
                    <button class="btn-primary btn-sm" type="submit">{{ __('messages.admin.requests.convert') }}</button>
                </form>
            @endunless
            <details>
                <summary class="btn-danger btn-sm cursor-pointer list-none">{{ __('messages.admin.requests.reject') }}</summary>
                <form method="POST" action="{{ route('admin.requests.reject', $request) }}" class="mt-3 grid gap-3 rounded-sm border border-clay-deep/30 p-4">
                    @csrf
                    <x-field name="reason" type="textarea" :label="__('messages.common.reason')" required />
                    <button class="btn-danger btn-sm" type="submit">{{ __('messages.common.confirm') }}</button>
                </form>
            </details>
        </div>
    </div>

    <section class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.requests.contact') }}</h2>
        @php $snapshot = is_array($request->contact_snapshot) ? $request->contact_snapshot : []; @endphp
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.common.name') }}</dt><dd class="font-semibold text-primary">{{ data_get($snapshot, 'contact_name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.email') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ data_get($snapshot, 'email', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.phone') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ data_get($snapshot, 'phone', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.travelers') }}</dt><dd class="font-semibold text-primary">{{ data_get($snapshot, 'travelers_count', __('messages.common.not_available')) }}</dd></div>
        </dl>
    </section>
@endsection
