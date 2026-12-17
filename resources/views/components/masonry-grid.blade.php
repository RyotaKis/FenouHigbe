@props(['photos' => [], 'spacing' => 'mt-10'])

@php
    $lightbox = collect($photos)->map(fn ($p) => ['url' => $p['url'], 'alt' => $p['alt'] ?? ''])->values();
@endphp

{{-- Galerie en mosaïque : chaque photo garde ses proportions ; clic = plein écran --}}
<div x-data {{ $attributes->class(['columns-2 gap-3 sm:columns-3 sm:gap-4 lg:columns-4', $spacing]) }}>
    @foreach ($photos as $photo)
        <div class="reveal mb-3 break-inside-avoid sm:mb-4" style="--reveal-scale: 0.96; --reveal-delay: {{ ($loop->index % 6) * 6 }}%">
            <button
                type="button"
                @click="$dispatch('open-lightbox', { photos: @js($lightbox), index: {{ $loop->index }} })"
                class="group block w-full overflow-hidden rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
                aria-label="{{ $photo['alt'] ?? 'Agrandir la photo' }}"
            >
                <img
                    src="{{ $photo['url'] }}"
                    alt="{{ $photo['alt'] ?? '' }}"
                    @if (! empty($photo['width'])) width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" @endif
                    loading="lazy"
                    class="h-auto w-full transition-transform duration-500 group-hover:scale-105"
                >
            </button>
        </div>
    @endforeach
</div>
