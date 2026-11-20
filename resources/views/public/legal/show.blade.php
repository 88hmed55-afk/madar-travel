@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <x-section-heading :title="$title" :eyebrow="__('messages.legal.title')" />

        <div class="mx-auto mt-8 max-w-3xl">
            <div class="card-pad">
                <dl class="grid gap-3 border-b border-sand pb-5 text-xs sm:grid-cols-2">
                    <div>
                        <dt class="text-muted">{{ __('messages.legal.version') }}</dt>
                        <dd class="mt-1 font-semibold text-primary">{{ $version }}</dd>
                    </div>
                    <div>
                        <dt class="text-muted">{{ __('messages.legal.effective_date') }}</dt>
                        <dd class="mt-1 font-semibold text-primary">{{ $effectiveDate ? madar_date_label($effectiveDate) : __('messages.legal.pending_title') }}</dd>
                    </div>
                </dl>

                @if ($published)
                    <div class="prose-editorial mt-6 text-sm leading-relaxed text-body">{!! $body !!}</div>
                @else
                    <div class="mt-6">
                        <x-alert tone="warning" :title="__('messages.legal.pending_title')">{{ __('messages.legal.pending_body') }}</x-alert>
                    </div>
                @endif

                @if (\Illuminate\Support\Facades\Route::has('legal.download'))
                    <a class="btn-ghost btn-sm mt-6" href="{{ route('legal.download', ['key' => $key]) }}">{{ __('messages.legal.download') }}</a>
                @endif
            </div>
        </div>
    </div>
@endsection
