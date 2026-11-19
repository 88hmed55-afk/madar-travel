@props([
    'class' => '',
    'animated' => false,
    'showNodes' => true,
])

{{-- MADAR ORBIT: measured orbital arcs, route lines and nodes. --}}
<svg class="orbit-mark {{ $animated ? 'is-animated' : '' }} {{ $class }}"
     viewBox="0 0 200 200"
     fill="none"
     xmlns="http://www.w3.org/2000/svg"
     aria-hidden="true"
     focusable="false"
     {{ $attributes }}>
    <circle class="orbit-path" cx="100" cy="100" r="78" stroke-opacity=".32" />
    <circle class="orbit-path" cx="100" cy="100" r="56" stroke-opacity=".18" />
    <g class="orbit-rotatable">
        <path class="orbit-path" d="M22 128C48 46 142 30 178 82" stroke-opacity=".9" />
        <path class="orbit-path" d="M34 166C86 196 158 158 168 112" stroke-opacity=".55" />
    </g>
    @if ($showNodes)
        <circle class="orbit-node" style="--node-index: 0" cx="178" cy="82" r="3.5" fill="currentColor" />
        <circle class="orbit-node" style="--node-index: 1" cx="100" cy="22" r="2.5" fill="currentColor" fill-opacity=".7" />
        <circle class="orbit-node" style="--node-index: 2" cx="34" cy="166" r="2.5" fill="currentColor" fill-opacity=".7" />
        <circle class="orbit-node" style="--node-index: 3" cx="100" cy="100" r="4" fill="currentColor" />
    @endif
</svg>
