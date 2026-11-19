@props(['post' => null])

@include('components.helpers')

@if ($post)
    @php
        $cover = $post->coverMedia ?? null;
        $title = madar_field($post, 'title');
        $excerpt = madar_field($post, 'excerpt', app()->getLocale(), '');
        $categoryName = $post->category ? ($post->category->{'name_'.app()->getLocale()} ?: $post->category->name) : '';
    @endphp
    <a href="{{ route('blog.show', madar_field($post, 'slug', app()->getLocale(), (string) $post->slug)) }}"
       class="travel-card group reveal" style="--stagger-index: {{ $loop->index ?? 0 }}">

        <div class="relative aspect-[16/10] overflow-hidden bg-sand" data-image-skeleton>
            <div class="skeleton absolute inset-0"></div>
            <x-responsive-image :image="$cover" :alt="$title"
                                :sizes="'(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw'"
                                class="relative size-full" />
        </div>

        <div class="flex flex-1 flex-col p-5">
            <div class="flex items-center gap-2 text-[11px] text-muted">
                @if ($categoryName)
                    <span class="font-bold uppercase tracking-wider text-secondary">{{ $categoryName }}</span>
                    <span aria-hidden="true">·</span>
                @endif
                <span>{{ madar_date_label($post->published_at ?? $post->created_at) }}</span>
            </div>
            <h3 class="mt-2 text-base font-bold leading-snug group-hover:text-secondary">{{ $title }}</h3>
            @if ($excerpt !== '')
                <p class="muted mt-2 line-clamp-3 text-xs">{{ $excerpt }}</p>
            @endif
            <span class="mt-auto inline-flex items-center gap-1 pt-4 text-xs font-bold text-secondary">
                {{ __('messages.common.read_more') }} <span class="flip-icon" aria-hidden="true">&rarr;</span>
            </span>
        </div>
    </a>
@endif
