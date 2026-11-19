@extends('layouts.app')

@include('components.helpers')

@section('title', __('messages.blog.index.title'))

@section('content')
    <div class="container-madar py-10 sm:py-14">
        <x-page-banner class="mb-8"
                       :title="__('messages.blog.index.title')"
                       :subtitle="__('messages.blog.index.intro')"
                       :eyebrow="__('messages.nav.blog')" />

        <div class="mb-8 flex flex-wrap gap-2">
            <a href="{{ route('blog.index') }}"
               class="chip @if (! isset($category)) border-forest bg-forest/10 text-forest @endif">
                {{ __('messages.blog.all_categories') }}
            </a>
            @foreach ($categories as $item)
                <a href="{{ route('blog.category', $item->slug) }}"
                   class="chip @if (isset($category) && (string) $category->id === (string) $item->id) border-forest bg-forest/10 text-forest @endif">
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
