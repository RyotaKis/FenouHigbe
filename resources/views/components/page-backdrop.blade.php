@props(['tone' => 'yellow'])

@php
    $gradients = [
        // Dégradé vertical crème → jaune orangé
        'sunset' => 'linear-gradient(180deg, var(--background) 0%, var(--color-brand-cream) 40%, color-mix(in oklab, var(--color-brand-yellow) 55%, var(--color-brand-cream)) 100%)',
        'yellow' => 'radial-gradient(70rem 34rem at 88% -12%, color-mix(in oklab, var(--color-brand-yellow) 20%, transparent), transparent 70%)',
        'green' => 'radial-gradient(70rem 34rem at -10% -5%, color-mix(in oklab, var(--color-brand-brown) 8%, transparent), transparent 70%)',
        'orange' => 'radial-gradient(70rem 34rem at 100% 100%, color-mix(in oklab, var(--color-brand-yellow) 16%, transparent), transparent 70%)',
    ];
@endphp

<div class="grain relative overflow-hidden">
    <div aria-hidden="true" class="pointer-events-none absolute inset-0" style="background-image: {{ $gradients[$tone] }}"></div>
    <div class="relative">{{ $slot }}</div>
</div>
