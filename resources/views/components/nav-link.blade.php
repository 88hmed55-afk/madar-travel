@props([
    'route' => '',
    'label' => '',
    'pattern' => null,
    'params' => [],
    'icon' => null,
    'class' => '',
])

@if ($route !== '' && \Illuminate\Support\Facades\Route::has($route))
    @php
        $isActive = request()->routeIs($pattern ?? $route);
    @endphp
    <a href="{{ route($route, $params) }}"
       @if ($isActive) aria-current="page" @endif
       {{ $attributes->except(['class']) }}
       class="nav-link {{ $isActive ? 'is-active' : '' }} {{ $class }} {{ $attributes->get('class') }}">
        @if ($icon)
            <span class="size-1.5 rounded-full bg-current opacity-60" aria-hidden="true"></span>
        @endif
        {{ $label }}
    </a>
@endif
