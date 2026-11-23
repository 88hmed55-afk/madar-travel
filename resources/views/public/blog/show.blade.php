@extends('layouts.app')

@include('components.helpers')

@section('title', madar_field($post, 'title'))

@section('content')
    @php
        $body = madar_sanitize_html(madar_field($post, 'body', app()->getLocale(), ''));
        $cover = madar_media_url($post->coverMedia ?? null);
        $sideImage = 'blog-travel-planning';
        if (isset($related) && $related->isNotEmpty() && $related->first()->coverMedia) {
            $sideImage = $related->first()->coverMedia;
        }
    @endphp

    <div class="container-madar py-10 sm:py-14">
        <nav class="mb-6 flex flex-wrap items-center gap-2 text-xs text-muted" aria-label="{{ __('messages.nav.blog') }}">
            <a class="link" href="{{ route('blog.index') }}">{{ __('messages.blog.back') }}</a>
            @if ($post->category)
                <span aria-hidden="true">/</span>
                <span>{{ madar_field($post->category, 'name') }}</span>
            @endif
        </nav>

        <div class="grid gap-8 lg:grid-cols-[1fr_18rem]">
            <article class="min-w-0">
                <header class="mb-8">
                    <p class="text-xs text-muted">
                        {{ __('messages.blog.published') }}: {{ madar_date_label($post->published_at ?? $post->created_at) }}
                        @if ($post->author)
                            · {{ __('messages.blog.author') }} {{ $post->author->name }}
                        @endif
                    </p>
                    <h1 class="mt-2 text-3xl font-bold text-primary sm:text-4xl">{{ madar_field($post, 'title') }}</h1>
                    @php $excerpt = madar_field($post, 'excerpt', app()->getLocale(), ''); @endphp
                    @if ($excerpt !== '')
                        <p class="muted mt-4 text-base">{{ $excerpt }}</p>
                    @endif
                </header>

                @if ($cover)
                    <img class="mb-8 aspect-[16/9] w-full rounded-sm object-cover" src="{{ $cover }}" alt="{{ madar_field($post, 'title') }}" loading="lazy" decoding="async">
                @endif

                @if ($body !== '')
                    <div class="prose-madar max-w-none text-sm leading-7 text-muted sm:text-base">
                        {!! $body !!}
                    </div>
                @endif
            </article>

            <aside class="h-fit space-y-5 lg:sticky sticky-below-header">
                {{-- SLIM EDITORIAL PROMO --}}
                <section class="card overflow-hidden border border-border-card bg-surface">
                    <div class="relative aspect-[16/10] overflow-hidden bg-sand">
                        <x-responsive-image :image="$sideImage" :alt="''" sizes="(max-width: 1024px) 100vw, 18rem" class="size-full object-cover" />
                        <div class="absolute inset-0 bg-gradient-to-t from-carbon/60 to-transparent" aria-hidden="true"></div>
                    </div>
                    <div class="p-5">
                        <p class="eyebrow">{{ __('messages.editorial.blog.eyebrow') }}</p>
                        <p class="mt-2 text-xs leading-relaxed text-body">{{ __('messages.blog.reading_note') }}</p>
                        <div class="orbit-rule mt-4 opacity-60" aria-hidden="true"></div>
                    </div>
                </section>

                @if ($related->isNotEmpty())
                    <section class="card-pad">
                        <h2 class="text-base font-bold text-primary">{{ __('messages.blog.related') }}</h2>
                        <ul class="mt-3 space-y-3">
                            @foreach ($related as $item)
                                <li>
                                    <a class="text-sm font-medium text-muted hover:text-brass" href="{{ route('blog.show', madar_field($item, 'slug', app()->getLocale(), (string) $item->slug)) }}">
                                        {{ madar_field($item, 'title') }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endif
                <a class="btn-ghost w-full" href="{{ route('blog.index') }}">{{ __('messages.blog.back') }}</a>
            </aside>
        </div>
    </div>
@endsection
