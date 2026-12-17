<x-chapter-section tone="cream">
    <x-section-heading eyebrow="Le mouvement en chiffres" title="Un marché devenu un mouvement" align="center" />
    <div class="mt-10 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        @foreach ($stats as $stat)
            <x-stat-counter :value="$stat['valeur']" :label="$stat['label']" class="rounded-2xl border border-ink/5 bg-white/70 px-4 py-5 text-center sm:px-5 sm:py-7" />
        @endforeach
    </div>
</x-chapter-section>
