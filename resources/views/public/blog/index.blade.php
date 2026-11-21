@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.blog.index.title'))

@section('content')
    <div class="container-madar pt-10 sm:pt-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.blog.index.title')"
                       :subtitle="__('messages.blog.index.intro')"
                       :eyebrow="__('messages.nav.blog')" />
    </div>

    {{-- FEATURED EDITORIAL BAND --}}
    @if ($posts->isNotEmpty())
        @php
            $featuredPost = $posts->first();
            $featuredCover = $featuredPost->coverMedia ?? 'blog-travel-lifestyle';
            $featuredSlug = madar_field($featuredPost, 'slug', app()->getLocale(), (string) $featuredPost->slug);
            $featuredExcerpt = madar_field($featuredPost, 'excerpt', app()->getLocale(), '');
        @endphp
        <section class="relative isolate overflow-hidden border-y border-border-card bg-carbon py-12 text-ivory sm:py-16" aria-labelledby="blog-featured-title">
            <div class="container-madar grid items-center gap-9 lg:grid-cols-12 lg:gap-14">
                <div class="reveal-image lg:col-span-7">
                    <div class="frame frame-shadow aspect-[16/10] overflow-hidden rounded-2xl border border-ivory/15 bg-canvas sm:aspect-[16/9]">
                        <x-responsive-image :image="$featuredCover" :alt="madar_field($featuredPost, 'title')" sizes="(max-width: 1024px) 100vw, 58vw" class="size-full object-cover" />
                    </div>
                </div>
                <div class="lg:col-span-5">
                    <span class="section-index !text-brass">01</span>
                    <p class="type-meta mt-5 !text-brass">{{ __('messages.blog.feature_label') }}</p>
                    <h2 id="blog-featured-title" class="type-editorial mt-3 !text-ivory">{{ madar_field($featuredPost, 'title') }}</h2>
                    @if ($featuredExcerpt !== '')
                        <p class="mt-5 text-sm leading-relaxed text-ivory/75 sm:text-base">{{ $featuredExcerpt }}</p>
                    @endif
                    <p class="mt-5 text-xs leading-relaxed text-ivory/55">{{ __('messages.editorial.blog.text') }}</p>
                    <div class="mt-7 flex flex-wrap items-center gap-4">
                        @if (\Illuminate\Support\Facades\Route::has('blog.show'))
                            <a href="{{ route('blog.show', $featuredSlug) }}" class="btn-primary">
                                {{ __('messages.common.read_more') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
                            </a>
                        @endif
                        <span class="text-[11px] text-ivory/50">{{ __('messages.blog.reading_note') }}</span>
                    </div>
                </div>
            </div>
        </section>
    @endif

    <div class="container-madar py-10 sm:py-14">
        <div class="mb-8 flex flex-wrap gap-2">
            <a href="{{ route('blog.index') }}"
               class="chip @if (! isset($category)) border-brass bg-brass/10 text-brass @endif">
                {{ __('messages.blog.all_categories') }}
            </a>
            @foreach ($categories as $item)
                <a href="{{ route('blog.category', $item->slug) }}"
                   class="chip @if (isset($category) && (string) $category->id === (string) $item->id) border-brass bg-brass/10 text-brass @endif">
                    {{ madar_field($item, 'name') }}
                </a>
            @endforeach
        </div>

        @if ($posts->isEmpty())
            <x-empty-state :message="__('messages.blog.empty')" />
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($posts as $post)
                    <x-post-card :post="$post" />
                @endforeach
            </div>
            <x-pagination :paginator="$posts" />
        @endif
    </div>
@endsection
