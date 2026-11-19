@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.services.title').' #'.$order->id)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.services.index') }}">{{ __('messages.admin.services.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">#{{ $order->id }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-mono text-2xl font-bold text-primary" dir="ltr">#{{ $order->id }}</h1>
                <p class="muted mt-1">{{ madar_field($order->product ?? null, 'name', app()->getLocale(), __('messages.common.not_available')) }}</p>
            </div>
            <x-status-pill :status="$order->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.title') }}</dt><dd class="font-mono font-semibold text-primary" dir="ltr">{{ data_get($order, 'booking.booking_no', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.customers.title') }}</dt><dd class="font-semibold text-primary">{{ data_get($order, 'booking.customer.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.suppliers.title') }}</dt><dd class="font-semibold text-primary">{{ data_get($order, 'supplier.name', __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.reference') }}</dt><dd class="font-mono text-xs text-primary" dir="ltr">{{ $order->external_reference ?? __('messages.common.not_available') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.due_at') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($order->due_at, true) }}</dd></div>
        </dl>

        @can('manage.suppliers')
            <details class="mt-6 border-t border-sand pt-5" open>
                <summary class="cursor-pointer text-sm font-bold text-primary">{{ __('messages.admin.services.update') }}</summary>
                <form method="POST" action="{{ route('admin.services.update', $order) }}" class="mt-4 grid gap-4 sm:grid-cols-3">
                    @csrf
                    @method('PUT')
                    <x-field name="status" type="select" :label="__('messages.common.status')" :value="old('status', $order->status)" :options="[
                        'requested' => 'requested', 'in_progress' => 'in_progress', 'awaiting_documents' => 'awaiting_documents',
                        'submitted' => 'submitted', 'confirmed' => 'confirmed', 'rejected' => 'rejected', 'cancelled' => 'cancelled',
                    ]" required />
                    <x-field name="supplier_id" type="select" :label="__('messages.admin.suppliers.title')" :value="old('supplier_id', $order->supplier_id)" :options="$suppliers->pluck('name', 'id')->all()" />
                    <x-field name="external_reference" :label="__('messages.common.reference')" :value="old('external_reference', $order->external_reference)" />
                    <button class="btn-primary btn-sm sm:col-span-3" type="submit">{{ __('messages.common.save') }}</button>
                </form>
            </details>
        @endcan
    </div>

    <section class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.services.documents') }}</h2>
        @if ($order->documents->isEmpty())
            <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
        @else
            <ul class="mt-4 divide-y divide-sand">
                @foreach ($order->documents as $document)
                    @php $url = madar_media_url($document->media ?? null); @endphp
                    <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                        <span class="font-semibold text-primary">{{ $document->document_type ?? __('messages.common.details') }}</span>
                        @if ($url)
                            <a class="link text-xs" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ __('messages.common.open') }}</a>
                        @else
                            <span class="muted text-xs">{{ __('messages.common.not_available') }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
