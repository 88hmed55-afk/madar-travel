@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.refunds.create'))

@section('content')
    <x-section-heading :title="__('messages.admin.refunds.create')" />

    <form method="POST" action="{{ route('admin.refunds.store', $booking) }}" class="card-pad max-w-3xl space-y-6">
        @csrf
        <p class="muted">{{ __('messages.common.reference') }}: <span dir="ltr">{{ $booking->booking_no }}</span></p>

        <x-field name="payment_id" type="select" :label="__('messages.admin.payments.title')" :value="old('payment_id')" :options="$payments->mapWithKeys(fn ($payment) => [$payment->id => $payment->payment_no.' — '.madar_money($payment->amount, data_get($payment, 'currency.code'))])->all()" required />
        <x-field name="amount" type="number" :label="__('messages.common.amount')" :value="old('amount')" :step="'0.01'" :min="'0.01'" required />
        <x-field name="reason" type="textarea" :label="__('messages.common.reason')" :value="old('reason')" :rows="4" required />

        <div class="flex flex-wrap gap-2">
            <button class="btn-primary" type="submit">{{ __('messages.common.confirm') }}</button>
            <a class="btn-ghost" href="{{ route('admin.bookings.show', $booking) }}">{{ __('messages.common.cancel') }}</a>
        </div>
    </form>
@endsection
