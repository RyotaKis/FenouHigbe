@props(['eyebrow' => null, 'title', 'intro' => null, 'as' => 'h1'])

{{-- Titre manuscrit façon affiche, qui « s'écrit » à l'arrivée sur la page --}}
<header>
    @if ($eyebrow)
        <p class="fade-in inline-flex rounded-full bg-ink px-3 py-1 text-[11px] font-semibold uppercase tracking-caps text-brand-yellow">{{ $eyebrow }}</p>
    @endif
    <{{ $as }} class="font-marker ink-write mt-4 leading-none text-brand-brown {{ mb_strlen($title) > 10 ? 'text-5xl sm:text-7xl' : 'text-6xl sm:text-8xl' }}">{{ $title }}</{{ $as }}>
    @if ($intro)
        <p class="fade-in mt-5 max-w-2xl font-display text-lg font-semibold text-brand-brown/85 sm:text-xl" style="animation-delay: 0.5s">{{ $intro }}</p>
    @endif
</header>
