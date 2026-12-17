@props(['offset' => 40])

<div x-data="parallax({{ $offset }})" {{ $attributes->class('overflow-hidden') }}>
    <div class="h-full w-full will-change-transform" :style="`transform: translateY(${y}px)`">
        {{ $slot }}
    </div>
</div>
