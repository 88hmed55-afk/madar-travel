@props(['status' => null, 'label' => null])

@include('components.helpers')

@if ($status !== null && $status !== '')
    <span class="{{ madar_pill_class($status) }}">
        <span class="size-1.5 rounded-full bg-current" aria-hidden="true"></span>
        {{ $label ?? (is_scalar($status) ? str_replace(['_', '-'], ' ', ucfirst((string) $status)) : __('messages.common.status')) }}
    </span>
@else
    <span class="pill-neutral">{{ __('messages.common.not_available') }}</span>
@endif
