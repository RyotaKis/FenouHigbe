@php
    use App\Support\Content;
    use App\Support\Data;
    $section = $content['comment_exposer'] ?? null;
    $stepColors = ['bg-brand-yellow text-stone-950', 'bg-brand-orange text-white', 'bg-brand-cream text-stone-950', 'bg-white text-stone-950'];
@endphp
<x-chapter-section tone="dark">
    <x-section-heading
        :eyebrow="Content::pick($section, 'eyebrow', 'Exposer au Fenou Higbé')"
        :title="Content::pick($section, 'title', 'De ton idée à ton stand, en 4 étapes')"
        :intro="Content::pick($section, 'intro', 'Artisan, créatrice, startup, restauratrice : réserver ton espace se fait directement avec l\'équipe, sans paperasse.')"
        tone="dark"
    />
    {{-- Le parcours de l'exposant en étapes numérotées --}}
    <ol class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($exhibitSteps as $index => $step)
            <li class="reveal flex h-full flex-col border border-white/10 bg-white/5 p-6" style="--reveal-delay: {{ $index * 6 }}%">
                <span aria-hidden="true" class="flex h-10 w-10 items-center justify-center rounded-full font-display text-lg font-bold {{ $stepColors[$index % 4] }}">{{ $index + 1 }}</span>
                <p class="mt-5 font-display text-lg font-semibold text-white">{{ $step['title'] ?? '' }}</p>
                <p class="mt-2 text-sm text-white/70">{{ $step['text'] ?? '' }}</p>
            </li>
        @endforeach
    </ol>
    <div class="mt-10">
        <x-cta-link :href="Data::whatsapp(Data::EXPOSANT_MESSAGE)" external>Réserver mon stand sur WhatsApp</x-cta-link>
    </div>
</x-chapter-section>
