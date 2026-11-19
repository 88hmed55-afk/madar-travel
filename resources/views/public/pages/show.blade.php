@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($page, 'title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <article class="mx-auto max-w-4xl">
            <header class="mb-8">
                <h1 class="text-3xl font-bold text-primary sm:text-4xl">{{ madar_field($page, 'title') }}</h1>
                @php $summary = madar_field($page, 'summary', app()->getLocale(), ''); @endphp
                @if ($summary !== '')
                    <p class="muted mt-4 text-base">{{ $summary }}</p>
                @endif
            </header>

            @if (trim(strip_tags($body)) !== '')
                <div class="card-pad prose-madar max-w-none text-sm leading-7 text-muted sm:text-base">
                    {!! $body !!}
                </div>
            @else
                <x-empty-state :message="__('messages.pages.not_found')" />
            @endif
        </article>
    </div>
@endsection
