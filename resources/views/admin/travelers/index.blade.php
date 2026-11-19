@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.travelers.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.travelers.title')" />

    <form method="GET" action="{{ route('admin.travelers.index') }}" class="card-pad mb-6">
        <x-field name="q" :label="__('messages.common.search')" :value="data_get($filters, 'q')" :placeholder="__('messages.admin.travelers.search_placeholder')" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.travelers.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    <p class="muted mb-4 text-xs">{{ __('messages.admin.travelers.privacy_note') }}</p>

    @if ($travelers->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.common.name') }}</th>
                        <th>{{ __('messages.admin.customers.title') }}</th>
                        <th>{{ __('messages.common.nationality') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($travelers as $traveler)
                        <tr>
                            <td class="font-semibold text-primary">{{ trim($traveler->first_name.' '.$traveler->last_name) }}</td>
                            <td>
                                @if ($traveler->customer)
                                    <a class="link" href="{{ route('admin.customers.show', $traveler->customer) }}">{{ $traveler->customer->name }}</a>
                                @else
                                    {{ __('messages.common.not_available') }}
                                @endif
                            </td>
                            <td>{{ $traveler->nationality ?? __('messages.common.not_available') }}</td>
                            <td>{{ madar_date_label($traveler->created_at) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$travelers" />
    @endif
@endsection
