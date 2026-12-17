@props(['tone' => 'light', 'id' => null])

@php
    $toneClass = [
        'light' => 'bg-background text-stone-900',
        'dark' => 'bg-brown text-white',
        'cream' => 'bg-brand-cream text-stone-900',
        'gold' => 'bg-brand-yellow text-stone-950',
    ][$tone];
    $gradient = [
        'light' => 'radial-gradient(90rem 40rem at 15% -10%, color-mix(in oklab, var(--color-brand-yellow) 10%, transparent), transparent)',
        'dark' => 'none',
        'cream' => 'radial-gradient(80rem 35rem at 90% 0%, color-mix(in oklab, var(--color-brand-yellow) 16%, transparent), transparent)',
        'gold' => 'none',
    ][$tone];
@endphp

<section @if ($id) id="{{ $id }}" @endif {{ $attributes->class(['grain relative overflow-hidden px-5 py-14 sm:px-10 sm:py-20', $toneClass]) }}>
    <div aria-hidden="true" class="pointer-events-none absolute inset-0" style="background-image: {{ $gradient }}"></div>
    <div class="relative mx-auto max-w-6xl">{{ $slot }}</div>
</section>
