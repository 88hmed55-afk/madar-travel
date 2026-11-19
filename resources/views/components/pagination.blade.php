@props(['paginator' => null])

@php
    $pager = $paginator ?? ($elements ?? null);
@endphp

@if ($pager && $pager->hasPages())
    <nav class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-sand pt-6 sm:flex-row"
         aria-label="{{ __('messages.common.filters') }}">
        <p class="text-xs text-muted">
            {{ __('messages.pagination.showing', ['first' => $pager->firstItem() ?? 0, 'last' => $pager->lastItem() ?? 0, 'total' => $pager->total()]) }}
        </p>
        <ul class="flex flex-wrap items-center gap-1.5">
            @if ($pager->onEachSide(1)->previousPageUrl())
                <li>
                    <a class="btn-ghost btn-sm" href="{{ $pager->previousPageUrl() }}" rel="prev">
                        <span aria-hidden="true">&larr;</span> {{ __('messages.common.previous') }}
                    </a>
                </li>
            @endif

            @foreach ($pager->onEachSide(1)->getUrlRange(1, $pager->lastPage()) as $page => $url)
                <li>
                    <a href="{{ $url }}"
                       @if ($page === $pager->currentPage()) aria-current="page" @endif
                       class="inline-flex size-9 items-center justify-center rounded-sm text-sm font-semibold transition
                              {{ $page === $pager->currentPage() ? 'bg-obsidian text-white' : 'border border-sand bg-surface text-muted hover:border-forest hover:text-forest' }}">
                        {{ $page }}
                    </a>
                </li>
            @endforeach

            @if ($pager->onEachSide(1)->nextPageUrl())
                <li>
                    <a class="btn-ghost btn-sm" href="{{ $pager->nextPageUrl() }}" rel="next">
                        {{ __('messages.common.next') }} <span aria-hidden="true">&rarr;</span>
                    </a>
                </li>
            @endif
        </ul>
    </nav>
@endif
