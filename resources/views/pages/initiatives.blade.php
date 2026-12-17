@extends('layouts.site', [
    'title' => 'Initiatives & Filiales',
    'description' => 'Fenou Foods & Packaging, Fenou Moments, Gala des Fenouloves, Startup Challenge, African Food Challenge, Fenou Xwé : l\'écosystème Fenou.',
])

@php
    use App\Support\Content;

    $categoryLabel = ['marque' => 'Marque', 'concours' => 'Concours & temps fort', 'autre' => 'Initiative'];
    $filters = array_filter(
        ['toutes' => 'Toutes', 'marque' => 'Nos marques', 'concours' => 'Concours & temps forts', 'autre' => 'Autres'],
        fn ($label, $key) => $key === 'toutes' || collect($ventures)->contains('category', $key),
        ARRAY_FILTER_USE_BOTH,
    );
    $albums = array_map(fn ($v) => array_map(fn ($url, $i) => ['url' => $url, 'alt' => "{$v['name']} — photo ".($i + 1)], $v['gallery'], array_keys($v['gallery'])), $ventures);
@endphp

@section('content')
    <x-poster-page tone="cream">
        <div class="mx-auto max-w-6xl px-5 pt-10 sm:px-10 sm:pt-14">
            <x-poster-heading
                :eyebrow="Content::pick($hero, 'eyebrow', 'L\'écosystème Fenou')"
                :title="Content::pick($hero, 'title', 'Nos initiatives')"
                :intro="Content::pick($hero, 'intro', 'Le Fenou Higbé n\'est qu\'une des initiatives portées par notre équipe, au service d\'une Afrique qui entreprend.')"
            />

            {{--
                Initiatives en cartes : « En savoir plus » ouvre la fiche descriptive,
                « En images » ouvre les photos de l'initiative en plein écran.
            --}}
            <div x-data="initiatives" @keydown.escape.window="fiche !== null && closeFiche()">
                {{-- Filtres --}}
                <div role="tablist" aria-label="Catégories d'initiatives" class="fade-in -mx-5 mt-8 flex gap-2 overflow-x-auto px-5 pb-2 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0" style="animation-delay: 0.6s">
                    @foreach ($filters as $key => $label)
                        <button
                            type="button"
                            role="tab"
                            :aria-selected="(filter === '{{ $key }}').toString()"
                            @click="filter = '{{ $key }}'"
                            :class="filter === '{{ $key }}' ? 'border-ink bg-ink text-brand-yellow' : 'border-ink/15 bg-white/60 text-brand-brown hover:border-ink/40'"
                            class="shrink-0 rounded-full border px-4 py-2 text-xs font-semibold uppercase tracking-caps transition"
                        >{{ $label }}</button>
                    @endforeach
                </div>

                {{-- Cartes --}}
                <ul class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($ventures as $index => $venture)
                        <li x-show="visible('{{ $venture['category'] }}')" class="fade-in" style="animation-delay: {{ 0.1 + $index * 0.06 }}s; --fade-y: 14px">
                            <article class="group flex h-full flex-col overflow-hidden rounded-2xl border border-ink/10 bg-white/80 shadow-warm-sm backdrop-blur-sm transition duration-300 hover:-translate-y-1 hover:shadow-warm">
                                @include('partials.initiatives.logo', ['class' => 'h-36 p-6 transition-transform duration-500'])
                                <div class="flex flex-1 flex-col p-5">
                                    <div class="flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-caps">
                                        <span class="rounded-full bg-brand-yellow/25 px-2.5 py-1 text-brand-brown">{{ $categoryLabel[$venture['category']] }}</span>
                                        @if ($venture['year'])<span class="text-stone-500">{{ $venture['year'] }}</span>@endif
                                    </div>
                                    <h2 class="mt-3 font-display text-xl font-bold leading-tight text-brand-brown">{{ $venture['name'] }}</h2>
                                    <p class="mt-2 line-clamp-2 flex-1 text-sm text-stone-600">{{ $venture['description'] }}</p>
                                    @if (count($venture['socials']) > 0)
                                        <x-social-links :links="$venture['socials']" class="mt-4" />
                                    @endif
                                    <div class="mt-5 flex flex-wrap gap-2">
                                        <button type="button" @click="open({{ $index }})" class="rounded-full bg-ink px-4 py-2 text-xs font-semibold uppercase tracking-caps text-white transition hover:bg-brand-orange">En savoir plus</button>
                                        @if (count($venture['gallery']) > 0)
                                            <button type="button" @click="$dispatch('open-lightbox', { photos: @js($albums[$index]), index: 0 })" class="inline-flex items-center gap-2 rounded-full border border-ink/20 px-4 py-2 text-xs font-semibold uppercase tracking-caps text-brand-brown transition hover:border-ink hover:bg-ink/5">
                                                @svg('fas-images', 'h-3.5 w-3.5 fill-current', ['aria-hidden' => 'true']) En images
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ul>

                {{-- Fiches descriptives (une par initiative, affichée au clic) --}}
                <template x-teleport="body">
                    <div x-show="fiche !== null" x-cloak x-transition.opacity class="fixed inset-0 z-[60] flex items-end justify-center bg-ink/60 backdrop-blur-sm sm:items-center sm:p-6" @click="closeFiche()">
                        @foreach ($ventures as $index => $venture)
                            <div
                                x-show="fiche === {{ $index }}"
                                x-trap.noscroll="fiche === {{ $index }}"
                                x-transition:enter="transition ease-out duration-250"
                                x-transition:enter-start="translate-y-10 opacity-0"
                                x-transition:enter-end="translate-y-0 opacity-100"
                                role="dialog"
                                aria-modal="true"
                                aria-labelledby="fiche-titre-{{ $index }}"
                                class="relative max-h-[88vh] w-full max-w-xl overflow-y-auto rounded-t-3xl bg-background shadow-warm sm:rounded-3xl"
                                @click.stop
                            >
                                <button type="button" @click="closeFiche()" aria-label="Fermer la fiche" class="absolute right-4 top-4 z-10 flex h-9 w-9 items-center justify-center rounded-full bg-ink/80 text-white transition hover:bg-ink">
                                    @svg('fas-xmark', 'h-4 w-4 fill-current', ['aria-hidden' => 'true'])
                                </button>
                                @include('partials.initiatives.logo', ['class' => 'h-44 p-8'])
                                <div class="p-6 sm:p-8">
                                    <div class="flex flex-wrap items-center gap-2 text-[10px] font-semibold uppercase tracking-caps">
                                        <span class="rounded-full bg-brand-yellow/25 px-2.5 py-1 text-brand-brown">{{ $categoryLabel[$venture['category']] }}</span>
                                        @if ($venture['year'])<span class="text-stone-500">{{ $venture['year'] }}</span>@endif
                                    </div>
                                    <h2 id="fiche-titre-{{ $index }}" class="mt-3 font-display text-2xl font-bold text-brand-brown sm:text-3xl">{{ $venture['name'] }}</h2>
                                    <p class="mt-4 leading-relaxed text-stone-700">{{ $venture['description'] }}</p>

                                    @if (count($venture['socials']) > 0)
                                        <div class="mt-6">
                                            <p class="text-[11px] font-semibold uppercase tracking-caps text-brand-orange">Suivre {{ $venture['name'] }}</p>
                                            <x-social-links :links="$venture['socials']" size="md" class="mt-2" />
                                        </div>
                                    @endif

                                    <div class="mt-7 flex flex-wrap gap-2">
                                        @if (count($venture['gallery']) > 0)
                                            <button type="button" @click="closeFiche(); $dispatch('open-lightbox', { photos: @js($albums[$index]), index: 0 })" class="inline-flex items-center gap-2 rounded-full bg-ink px-5 py-2.5 text-xs font-semibold uppercase tracking-caps text-white transition hover:bg-brand-orange">
                                                @svg('fas-images', 'h-3.5 w-3.5 fill-current', ['aria-hidden' => 'true']) Voir en images
                                            </button>
                                        @endif
                                        @if ($venture['applyHref'])
                                            @php($external = str_starts_with($venture['applyHref'], 'http'))
                                            <a href="{{ $venture['applyHref'] }}" @if ($external) target="_blank" rel="noopener noreferrer" @endif class="rounded-full bg-brand-yellow px-5 py-2.5 text-xs font-semibold uppercase tracking-caps text-stone-950 transition hover:brightness-105">Postuler</a>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </template>
            </div>
        </div>
    </x-poster-page>
@endsection
