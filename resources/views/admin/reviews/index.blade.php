@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.reviews.title'))

@section('content')
    <x-section-heading :title="__('messages.admin.reviews.title')" />

    <form method="GET" action="{{ route('admin.reviews.index') }}" class="card-pad mb-6">
        <x-field name="status" type="select" :label="__('messages.common.status')" :value="data_get($filters, 'status')" :options="[
            'pending' => 'pending', 'approved' => 'approved', 'rejected' => 'rejected',
        ]" />
        <div class="mt-5 flex flex-wrap gap-2">
            <button class="btn-primary btn-sm" type="submit">{{ __('messages.common.filter') }}</button>
            <a class="btn-ghost btn-sm" href="{{ route('admin.reviews.index') }}">{{ __('messages.common.clear_filters') }}</a>
        </div>
    </form>

    @if ($reviews->isEmpty())
        <x-empty-state :message="__('messages.common.no_data')" />
    @else
        <div class="table-wrap">
            <table class="table-madar">
                <thead>
                    <tr>
                        <th>{{ __('messages.admin.customers.title') }}</th>
                        <th>{{ __('messages.admin.bookings.title') }}</th>
                        <th>{{ __('messages.admin.reviews.rating') }}</th>
                        <th>{{ __('messages.common.status') }}</th>
                        <th>{{ __('messages.common.date') }}</th>
                        <th class="text-end">{{ __('messages.common.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($reviews as $review)
                        <tr>
                            <td>{{ data_get($review, 'customer.name', __('messages.common.not_available')) }}</td>
                            <td class="font-mono text-xs text-primary" dir="ltr">{{ data_get($review, 'booking.booking_no', __('messages.common.not_available')) }}</td>
                            <td>{{ $review->rating }} / 5</td>
                            <td><x-status-pill :status="$review->status" /></td>
                            <td>{{ madar_date_label($review->created_at) }}</td>
                            <td class="text-end">
                                @can('manage.content')
                                    <form method="POST" action="{{ route('admin.reviews.update', $review) }}" class="flex flex-wrap justify-end gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <x-field name="status" type="select" :value="$review->status" :options="[
                                            'pending' => 'pending', 'approved' => 'approved', 'rejected' => 'rejected',
                                        ]" />
                                        <button class="btn-ghost btn-sm" type="submit">{{ __('messages.admin.reviews.moderate') }}</button>
                                    </form>
                                @else
                                    {{ __('messages.common.not_available') }}
                                @endcan
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <x-pagination :paginator="$reviews" />
    @endif
@endsection
