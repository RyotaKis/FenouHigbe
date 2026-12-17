@props(['eyebrow' => null, 'title', 'intro' => null, 'align' => 'left', 'tone' => 'light', 'as' => 'h2'])

@php
    $alignClass = $align === 'center' ? 'mx-auto text-center' : 'text-left';
    $introTone = match ($tone) {
        'dark' => 'text-white/80',
        'overlay' => 'text-white/85 lg:text-stone-600',
        default => 'text-stone-600',
    };
    $eyebrowTone = match ($tone) {
        'dark' => 'text-brand-yellow',
        'overlay' => 'text-brand-yellow lg:text-brand-orange',
        default => 'text-brand-orange',
    };
@endphp

<div {{ $attributes->class(['reveal max-w-2xl', $alignClass]) }}>
    @if ($eyebrow)
        <p class="font-display text-lg italic {{ $eyebrowTone }}">{{ $eyebrow }}</p>
    @endif
    <{{ $as }} class="mt-2 text-4xl font-bold leading-[0.95] tracking-tight sm:text-5xl">{{ $title }}</{{ $as }}>
    @if ($intro)
        <p class="mt-5 text-lg leading-relaxed {{ $introTone }}">{{ $intro }}</p>
    @endif
</div>
