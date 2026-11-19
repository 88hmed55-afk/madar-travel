@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.suppliers.title').' '.$supplier->name)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.suppliers.index') }}">{{ __('messages.admin.nav.suppliers') }}</a>
        <span aria-hidden="true">/</span>
        <span>{{ $supplier->name }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-primary">{{ $supplier->name }}</h1>
                <p class="muted mt-1">{{ data_get($supplier, 'country.name', __('messages.common.not_available')) }}</p>
            </div>
            <x-status-pill :status="$supplier->status ?? 'active'" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.common.email') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $supplier->email ?? __('messages.common.not_available') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.phone') }}</dt><dd class="font-semibold text-primary" dir="ltr">{{ $supplier->phone ?? __('messages.common.not_available') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.reference') }}</dt><dd class="font-mono text-xs text-primary" dir="ltr">{{ $supplier->code ?? __('messages.common.not_available') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.date') }}</dt><dd class="font-semibold text-primary">{{ madar_date_label($supplier->created_at) }}</dd></div>
        </dl>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.suppliers.contacts') }}</h2>
            @if ($supplier->contacts->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($supplier->contacts as $contact)
                        <li class="py-3 first:pt-0 text-sm">
                            <p class="font-semibold text-primary">{{ $contact->name ?? __('messages.common.not_available') }}</p>
                            <p class="muted text-xs" dir="ltr">{{ $contact->email ?? $contact->phone ?? __('messages.common.not_available') }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.suppliers.services') }}</h2>
            @if ($supplier->services->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($supplier->services as $service)
                        <li class="flex flex-wrap items-center justify-between gap-3 py-3 first:pt-0 text-sm">
                            <span class="font-semibold text-primary">{{ madar_field($service, 'name', app()->getLocale(), __('messages.common.not_available')) }}</span>
                            <x-status-pill :status="$service->status ?? 'active'" />
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>

    <section class="card-pad mt-6">
        <h2 class="text-base font-bold text-primary">{{ __('messages.admin.suppliers.requests') }}</h2>
        @if ($supplier->requests->isEmpty())
            <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
        @else
            <div class="table-wrap mt-4">
                <table class="table-madar">
                    <thead>
                        <tr>
                            <th>{{ __('messages.common.reference') }}</th>
                            <th>{{ __('messages.common.type') }}</th>
                            <th>{{ __('messages.admin.bookings.title') }}</th>
                            <th>{{ __('messages.common.status') }}</th>
                            <th>{{ __('messages.common.date') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($supplier->requests as $requestItem)
                            <tr>
                                <td class="font-mono text-xs text-primary" dir="ltr">{{ $requestItem->external_reference ?? '#'.$requestItem->id }}</td>
                                <td>{{ $requestItem->request_type ?? __('messages.common.not_available') }}</td>
                                <td class="font-mono text-xs text-primary" dir="ltr">{{ data_get($requestItem, 'booking.booking_no', __('messages.common.not_available')) }}</td>
                                <td><x-status-pill :status="$requestItem->status" /></td>
                                <td>{{ madar_date_label($requestItem->created_at) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @can('manage.suppliers')
                <details class="mt-6 border-t border-sand pt-5">
                    <summary class="cursor-pointer text-sm font-bold text-primary">{{ __('messages.admin.suppliers.update_status') }}</summary>
                    <form method="POST" action="{{ route('admin.supplier-requests.update', $supplier->requests->first()) }}" class="mt-4 grid gap-4 sm:grid-cols-3">
                        @csrf
                        @method('PATCH')
                        <x-field name="status" type="select" :label="__('messages.common.status')" :value="old('status', $supplier->requests->first()->status)" :options="[
                            'pending' => 'pending', 'sent' => 'sent', 'confirmed' => 'confirmed',
                            'rejected' => 'rejected', 'cancelled' => 'cancelled',
                        ]" required />
                        <x-field name="external_reference" :label="__('messages.common.reference')" :value="old('external_reference', $supplier->requests->first()->external_reference)" />
                        <x-field name="notes" type="textarea" :label="__('messages.common.notes')" :value="old('notes', $supplier->requests->first()->notes)" :rows="2" />
                        <button class="btn-primary btn-sm sm:col-span-3" type="submit">{{ __('messages.common.save') }}</button>
                    </form>
                </details>
            @endcan
        @endif
    </section>
@endsection
