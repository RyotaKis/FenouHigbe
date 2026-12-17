@php
    use App\Support\Content;
    $section = $content['cta_finale'] ?? null;
@endphp
<x-chapter-section tone="gold" class="text-center">
    <p class="text-xs font-semibold uppercase tracking-caps text-stone-950/60">{{ Content::pick($section, 'eyebrow', 'Rejoignez le mouvement') }}</p>
    <div class="reveal" style="--reveal-delay: 10%">
        <h2 class="mx-auto mt-4 max-w-3xl font-display text-5xl leading-[0.95] sm:text-7xl">{{ Content::pick($section, 'title', 'Envie d\'en faire partie ?') }}</h2>
    </div>
    <div class="reveal mt-10 flex flex-wrap justify-center gap-4" style="--reveal-delay: 15%">
        <x-cta-link href="/contact#formulaire" variant="solid-dark">Devenir exposant</x-cta-link>
        <x-cta-link href="/contact#formulaire" variant="outline-dark">Devenir partenaire</x-cta-link>
        <x-cta-link href="/contact" variant="outline-dark">Nous contacter</x-cta-link>
    </div>
</x-chapter-section>
