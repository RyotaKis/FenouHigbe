<x-chapter-section tone="dark">
    <x-section-heading
        eyebrow="Le concept"
        title="Un tremplin. Un lieu de rencontres. Un laboratoire vivant."
        intro="Un marché spécial qui met en lumière les jeunes entrepreneurs africains, mais pas seulement."
        tone="dark"
    />
    <div class="mt-14 grid gap-x-8 gap-y-10 sm:grid-cols-2">
        @foreach ($conceptItems as $index => $item)
            <div class="reveal" style="--reveal-delay: {{ $index * 6 }}%">
                <div class="flex gap-4">
                    <span class="font-display text-2xl italic text-brand-yellow/70">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                    <div>
                        <p class="font-semibold text-white">{{ $item['title'] ?? '' }}</p>
                        <p class="mt-1 text-white/70">{{ $item['text'] ?? '' }}</p>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</x-chapter-section>
