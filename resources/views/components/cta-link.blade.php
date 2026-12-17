@props(['href', 'variant' => 'primary', 'external' => false])

@php
    $variants = [
        'primary' => 'bg-brand-yellow text-stone-950 shadow-warm-sm hover:brightness-105 hover:shadow-warm',
        'outline-dark' => 'border border-stone-950/40 text-stone-950 hover:bg-stone-950/5',
        'ghost' => 'border border-stone-900/15 text-stone-900 hover:bg-stone-900/5',
        'ghost-dark' => 'border border-white/30 text-white hover:bg-white/10',
        'solid-dark' => 'bg-ink text-white hover:brightness-125',
    ];
@endphp

{{-- Bouton « aimanté » : il suit légèrement la souris --}}
<span x-data="magnetic" class="inline-block transition-transform duration-300 ease-out" :style="style">
    <a
        href="{{ $href }}"
        @if ($external) target="_blank" rel="noopener noreferrer" @endif
        @mousemove="move($event)"
        @mouseleave="reset()"
        {{ $attributes->class(['inline-flex items-center gap-2 px-6 py-3 text-xs font-semibold uppercase tracking-caps transition-[background-color,box-shadow,color] duration-200', $variants[$variant]]) }}
    >{{ $slot }}</a>
</span>
