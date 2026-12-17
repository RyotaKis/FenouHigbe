{{-- Hero — toujours en tête, pleine hauteur sur ordinateur --}}
<section
    id="hero"
    class="relative -mt-[72px] flex flex-col items-start justify-start overflow-hidden px-5 pb-10 pt-[92px] text-white sm:min-h-svh sm:justify-end sm:px-10 sm:pb-12 sm:pt-24 md:-mt-14"
>
    {{-- Photo de fond (remplaçable dans l'admin : Contenu des pages → Accueil → Hero) --}}
    <div class="absolute inset-0 -z-10">
        <img
            src="{{ \App\Support\Content::pick($hero, 'image', '/images/hero.jpg') }}"
            alt=""
            fetchpriority="high"
            class="absolute inset-0 h-full w-full object-cover object-[50%_78%] max-sm:origin-[50%_90%] max-sm:scale-125"
        >
        {{-- Voiles légers : la foule (bas de la photo) reste lisible --}}
        <div class="absolute inset-0 bg-linear-to-b from-ink/60 via-ink/25 to-ink/70"></div>
        <div class="absolute inset-0 bg-linear-to-r from-ink/70 via-ink/25 to-transparent"></div>
    </div>

    <div class="hero-intro">
        <div class="max-w-2xl">
            <div class="fade-in" style="--fade-y: 20px">
                <h1 class="w-full max-w-[160px] sm:max-w-[300px] lg:max-w-[340px]">
                    <img src="/logo/fenou-higbe-white.png" alt="Fenou Higbé — le marché des jeunes entrepreneurs béninois" width="608" height="306" fetchpriority="high" class="h-auto w-full">
                </h1>
            </div>

            @if ($nextEdition)
                <div class="fade-in" style="--fade-y: 20px">
                    @php($eventTitle = rtrim($nextEdition['description'] ?? '', '.') ?: "Fenou Higbé — {$nextEdition['ville']}")
                    <div class="mt-4 sm:mt-6">
                        <p class="text-[11px] font-semibold uppercase tracking-caps text-brand-yellow">Prochaine édition</p>
                        <p class="mt-1 font-display text-lg font-bold leading-tight sm:text-2xl lg:text-3xl">{{ $eventTitle }}</p>

                        <div class="mt-3 sm:mt-5">
                            <x-hero-countdown :edition="$nextEdition" />
                        </div>

                        <dl class="mt-4 flex flex-wrap gap-2 text-xs sm:mt-5 sm:gap-3 sm:text-sm">
                            <div class="flex items-center gap-2.5 rounded-xl border border-white/20 bg-ink/35 px-3 py-1.5 backdrop-blur-sm sm:py-2">
                                @svg('fas-location-dot', 'h-3.5 w-3.5 shrink-0 fill-current text-brand-yellow', ['aria-hidden' => 'true'])
                                <div>
                                    <dt class="sr-only">Lieu</dt>
                                    <dd class="font-semibold">{{ $nextEdition['ville'] }}</dd>
                                </div>
                            </div>
                            <div class="flex items-center gap-2.5 rounded-xl border border-white/20 bg-ink/35 px-3 py-1.5 backdrop-blur-sm sm:py-2">
                                @svg('fas-calendar-days', 'h-3.5 w-3.5 shrink-0 fill-current text-brand-yellow', ['aria-hidden' => 'true'])
                                <div>
                                    <dt class="sr-only">Dates</dt>
                                    <dd class="font-semibold">{{ \App\Support\Editions::formatRange($nextEdition['date_debut'], $nextEdition['date_fin']) }}</dd>
                                </div>
                            </div>
                        </dl>
                    </div>
                </div>
            @endif

            <div class="fade-in mt-5 flex flex-wrap gap-2 sm:mt-7 sm:gap-4" style="--fade-y: 20px">
                <x-cta-link :href="\App\Support\Data::whatsapp(\App\Support\Data::EXPOSANT_MESSAGE)" external>Réserver mon stand</x-cta-link>
                <x-cta-link href="/tour-2026" variant="ghost-dark">Le Tour 2026</x-cta-link>
            </div>
        </div>
    </div>

    <div aria-hidden="true" class="absolute bottom-6 right-6 hidden h-10 w-6 items-start justify-center border border-white/40 p-1.5 sm:flex">
        <span class="h-1.5 w-1.5 animate-bounce rounded-full bg-white/80"></span>
    </div>
</section>
