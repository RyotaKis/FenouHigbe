<div x-data="timelineProgress" class="relative">
    <div aria-hidden="true" class="absolute inset-y-0 left-0 w-px bg-stone-200"></div>
    <div aria-hidden="true" class="absolute inset-y-0 left-0 w-px origin-top bg-brand-orange transition-transform duration-150" :style="`transform: scaleY(${scale})`" style="transform: scaleY(0)"></div>
    {{ $slot }}
</div>
