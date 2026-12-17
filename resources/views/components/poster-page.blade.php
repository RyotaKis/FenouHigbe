@props(['tone' => 'gold'])

@php
    // Habillage « affiche » : fond rayonnant et motif qui tourne lentement.
    // La silhouette des villes du pied de page remonte sur le bas de l'affiche.
    $backgrounds = [
        'gold' => 'radial-gradient(ellipse 70% 55% at 50% 72%, #fff8d6 0%, #fbe07a 30%, #f5bd2a 62%, #f2a516 85%, #e48f14 100%)',
        'cream' => 'radial-gradient(ellipse 70% 55% at 50% 60%, #fffdf7 0%, #f8f2e8 35%, #efe5d4 70%, #e5d6bd 100%)',
    ];
@endphp

<section class="poster-page relative -mt-[72px] overflow-hidden pt-[72px] text-ink md:-mt-14 md:pt-14" style="background-image: {{ $backgrounds[$tone] }}">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 overflow-hidden">
        <svg viewBox="0 0 800 800" class="spin-slow absolute -left-1/4 -top-1/4 h-[150%] w-[150%] opacity-[0.05]" fill="none" stroke="currentColor" stroke-width="18">
            @for ($i = 0; $i < 9; $i++)
                <circle cx="400" cy="400" r="{{ 40 + $i * 42 }}" stroke-dasharray="{{ 30 + $i * 6 }} {{ 22 + $i * 4 }}" />
            @endfor
        </svg>
    </div>

    <div class="relative">{{ $slot }}</div>

    {{-- Espace sous lequel vient se poser la silhouette du pied de page --}}
    <div aria-hidden="true" class="h-(--skyline-h)"></div>
</section>
