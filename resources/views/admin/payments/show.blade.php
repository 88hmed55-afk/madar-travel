@extends('layouts.admin')

@include('components.helpers')

@section('title', __('messages.admin.payments.title').' '.$payment->payment_no)

@section('content')
    <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted">
        <a class="link" href="{{ route('admin.payments.index') }}">{{ __('messages.admin.payments.title') }}</a>
        <span aria-hidden="true">/</span>
        <span dir="ltr">{{ $payment->payment_no }}</span>
    </nav>

    <div class="card-pad">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="font-mono text-2xl font-bold text-primary" dir="ltr">{{ $payment->payment_no }}</h1>
                <p class="muted mt-1">{{ madar_date_label($payment->created_at, true) }}</p>
            </div>
            <x-status-pill :status="$payment->status" />
        </div>

        <dl class="mt-6 grid gap-4 border-t border-sand pt-5 sm:grid-cols-2 lg:grid-cols-4">
            <div><dt class="text-xs text-muted">{{ __('messages.common.amount') }}</dt><dd class="font-semibold text-primary">{{ madar_money($payment->amount, data_get($payment, 'currency.code')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.customer.payments.method') }}</dt><dd class="font-semibold text-primary">{{ madar_field($payment->method ?? null, 'name', app()->getLocale(), __('messages.common.not_available')) }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.admin.bookings.title') }}</dt><dd class="font-mono font-semibold text-primary" dir="ltr">{{ data_get($payment, 'booking.booking_no', '—') }}</dd></div>
            <div><dt class="text-xs text-muted">{{ __('messages.common.reference') }}</dt><dd class="font-mono text-xs text-primary" dir="ltr">{{ $payment->external_reference ?? __('messages.common.not_available') }}</dd></div>
        </dl>

        @if (in_array($payment->status, ['submitted', 'under_review'], true))
            <details class="mt-6 border-t border-sand pt-5" open>
                <summary class="cursor-pointer text-sm font-bold text-primary">{{ __('messages.admin.payments.review') }}</summary>
                <form method="POST" action="{{ route('admin.payments.review', $payment) }}" class="mt-4 grid gap-4 sm:grid-cols-2">
                    @csrf
                    <x-field name="decision" type="select" :label="__('messages.common.decision')" :value="old('decision')" :options="[
                        'approve' => __('messages.admin.payments.approve'),
                        'clarify' => __('messages.admin.payments.clarify'),
                        'reject' => __('messages.common.rejected'),
                    ]" required />
                    <x-field name="reason" :label="__('messages.common.reason')" :value="old('reason')" />
                    <button class="btn-primary btn-sm sm:col-span-2" type="submit">{{ __('messages.common.save') }}</button>
                </form>
            </details>
        @endif
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.payments.evidence') }}</h2>
            @if (($payment->evidence ?? collect())->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <ul class="mt-4 space-y-3">
                    @foreach ($payment->evidence as $evidence)
                        @php $url = madar_media_url($evidence->media ?? null); @endphp
                        <li class="rounded-sm border border-sand p-3 text-sm">
                            <p class="text-xs text-muted">{{ madar_date_label($evidence->uploaded_at, true) }}</p>
                            @if ($url)
                                <a class="link text-xs" href="{{ $url }}" target="_blank" rel="noopener noreferrer">{{ __('messages.common.open') }}</a>
                            @else
                                <p class="muted text-xs">{{ __('messages.common.not_available') }}</p>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        <section class="card-pad">
            <h2 class="text-base font-bold text-primary">{{ __('messages.admin.payments.reviews') }}</h2>
            @if (($payment->reviews ?? collect())->isEmpty())
                <p class="muted mt-3">{{ __('messages.common.no_data') }}</p>
            @else
                <ul class="mt-4 divide-y divide-sand">
                    @foreach ($payment->reviews as $review)
                        <li class="py-3 first:pt-0 text-sm">
                            <p class="font-semibold text-primary">{{ $review->decision }} · {{ madar_date_label($review->reviewed_at, true) }}</p>
                            @if ($review->reason)<p class="muted mt-1">{{ $review->reason }}</p>@endif
                            <p class="text-xs text-muted">{{ data_get($review, 'reviewer.name', __('messages.common.not_available')) }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
