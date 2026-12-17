@props(['max' => 8])

{{-- Carte qui s'incline sous la souris --}}
<div x-data="tilt({{ $max }})" @mousemove="move($event)" @mouseleave="reset()" :style="style" {{ $attributes->class('group relative transition-transform duration-200 ease-out') }}>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 z-10 opacity-0 transition-opacity duration-300 group-hover:opacity-100" :style="glow"></div>
    {{ $slot }}
</div>
