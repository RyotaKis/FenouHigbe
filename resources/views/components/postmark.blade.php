@props(['label', 'id'])

{{-- Cachet de la poste (tampon rond) posé sur la carte --}}
<svg viewBox="0 0 120 120" aria-hidden="true" {{ $attributes }}>
    <defs>
        <path id="{{ $id }}" d="M60 60 m-42 0 a42 42 0 1 1 84 0 a42 42 0 1 1 -84 0" />
    </defs>
    <circle cx="60" cy="60" r="54" fill="none" stroke="currentColor" stroke-width="3" />
    <circle cx="60" cy="60" r="32" fill="none" stroke="currentColor" stroke-width="2" />
    <text font-size="11" font-weight="700" letter-spacing="3" fill="currentColor">
        <textPath href="#{{ $id }}">COTONOU · BÉNIN · FENOU HIGBÉ ·</textPath>
    </text>
    <text x="60" y="66" text-anchor="middle" font-size="12" font-weight="800" fill="currentColor">{{ $label }}</text>
</svg>
