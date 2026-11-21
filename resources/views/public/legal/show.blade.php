@extends('layouts.app')

@section('title', $title)

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <x-section-heading :title="$title" :eyebrow="__('messages.legal.title')" />

        {{-- RESTRAINED EDITORIAL FRAMING --}}
        <section class="mb-8 grid gap-6 rounded-2xl border border-border-card bg-surface p-6 sm:p-8 lg:grid-cols-12 lg:items-center" aria-label="{{ __('messages.legal.review_note') }}">
            <div class="lg:col-span-8">
                <span class="section-index">01</span>
                <h2 class="type-card mt-4">{{ __('messages.legal.review_note') }}</h2>
                <div class="orbit-rule mt-5 max-w-sm opacity-60" aria-hidden="true"></div>
            </div>
            <div class="lg:col-span-4">
                <div class="frame aspect-[16/9] overflow-hidden rounded-xl border border-border-card bg-sand">
                    <x-responsive-image image="blog-boutique-interiors" :alt="''" sizes="(max-width: 1024px) 100vw, 30vw" class="size-full object-cover" />
                </div>
            </div>
        </section>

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

            {{-- RELATED DOCUMENTS — restrained, no new claims --}}
            @if (\Illuminate\Support\Facades\Route::has('legal.show'))
                @php
                    $relatedDocs = [
                        'terms' => 'legal.terms.title',
                        'privacy' => 'legal.privacy.title',
                        'cancellation-refund' => 'legal.cancellation.title',
                    ];
                @endphp
                <section class="mt-8 border-t border-border-card pt-6" aria-labelledby="legal-related-title">
                    <p class="eyebrow">{{ __('messages.pages.related') }}</p>
                    <h2 id="legal-related-title" class="type-card mt-2">{{ __('messages.legal.related') }}</h2>
                    <ul class="mt-4 grid gap-2 sm:grid-cols-3">
                        @foreach ($relatedDocs as $docKey => $docTitle)
                            @if ($docKey !== $key)
                                <li>
                                    <a class="link text-sm" href="{{ route('legal.show', $docKey) }}">{{ __('messages.'.$docTitle) }}</a>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </section>
            @endif
        </div>
    </div>
@endsection
