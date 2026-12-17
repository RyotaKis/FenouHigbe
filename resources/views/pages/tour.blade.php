@extends('layouts.site', ['title' => 'Tour 2026'])

@php
    use App\Support\Content;
    use App\Support\Editions;

    $statusLabel = ['a_venir' => 'À venir', 'en_cours' => 'En cours', 'terminee' => 'Terminée'];
    $statusStyle = [
        'a_venir' => 'bg-brand-yellow text-stone-950',
        'en_cours' => 'bg-brand-orange text-white',
        'terminee' => 'bg-white/90 text-stone-700',
    ];
    // Photo d'illustration d'une étape tant qu'aucune photo n'a été ajoutée dans l'admin
    $illustrations = ['/images/prestation-artiste.jpg', '/images/marche-stands-jour.jpg', '/images/marche-fenou.jpg', '/images/food-challenge.jpg', '/images/caravane.jpg', '/images/startup-challenge.jpg', '/images/fenou-xwe-photo.jpg'];
    $illustrationFor = function ($edition, $index) use ($illustrations) {
        if (preg_match('/amazone/i', $edition['ville'])) return '/images/hero.jpg';
        if (preg_match('/noël/iu', $edition['description'] ?? '')) return '/images/neon-fenou.jpg';
        return $illustrations[$index % count($illustrations)];
    };
    $day = fn ($date, $withYear) => Editions::start($date)->locale('fr')->isoFormat($withYear ? 'DD MMMM YYYY' : 'DD MMMM');
@endphp

@section('content')
    <x-page-backdrop tone="sunset">
        <div class="mx-auto max-w-4xl px-5 py-12 sm:px-10 sm:py-16">
            <x-section-heading
                as="h1"
                :eyebrow="Content::pick($hero, 'eyebrow', 'Fenou Higbé')"
                :title="Content::pick($hero, 'title', 'Tour 2026')"
                :intro="Content::pick($hero, 'intro', 'Le Fenou Higbé voyage à travers le Bénin. Chaque mois, une nouvelle ville, une nouvelle édition — jusqu\'au Grand Fenou Higbé et au Marché de Noël.')"
            />

            <x-timeline-progress>
                <ol class="relative mt-10 space-y-6 pl-8">
                    @foreach ($editions as $index => $edition)
                        @php
                            $flagship = preg_match('/grand fenou higb|marché de noël/iu', $edition['description'] ?? '');
                            $ownPhoto = collect($photos)->firstWhere('edition_id', $edition['id'])['url'] ?? null;
                            $image = $edition['cover_image_url'] ?? $ownPhoto ?? $illustrationFor($edition, $index);
                        @endphp
                        <li class="reveal relative" style="--reveal-delay: {{ $index * 5 }}%">
                            {{-- Vert = édition passée ; jaune orangé = en cours ou à venir --}}
                            <span aria-hidden="true" class="absolute left-[-2.15rem] top-1.5 h-3 w-3 rounded-full {{ $edition['statut'] === 'terminee' ? 'bg-brand-green' : ($edition['statut'] === 'en_cours' ? 'animate-pulse bg-brand-yellow ring-4 ring-brand-yellow/30' : 'bg-brand-yellow') }}"></span>
                            <article class="group relative flex flex-col justify-end overflow-hidden rounded-2xl p-5 text-white shadow-warm sm:p-6 {{ $flagship ? 'min-h-80 ring-2 ring-brand-yellow/70' : 'min-h-64' }}">
                                <img src="{{ $image }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                                <div aria-hidden="true" class="absolute inset-0 bg-linear-to-t from-ink/95 via-ink/60 to-ink/10"></div>
                                <span class="absolute left-5 top-5 inline-block rounded-full px-3 py-1 text-xs font-semibold sm:left-6 sm:top-6 {{ $statusStyle[$edition['statut']] }}">{{ $statusLabel[$edition['statut']] }}</span>
                                <div class="relative">
                                    <h2 class="font-bold leading-tight {{ $flagship ? 'text-2xl sm:text-3xl' : 'text-xl sm:text-2xl' }}">{{ $edition['ville'] }}</h2>
                                    <p class="mt-1 text-sm font-semibold text-brand-yellow">{{ $day($edition['date_debut'], false) }} – {{ $day($edition['date_fin'], true) }}</p>
                                    @if (! empty($edition['description']))
                                        <p class="mt-2 max-w-xl text-sm text-white/85 sm:text-base">{{ $edition['description'] }}</p>
                                    @endif
                                    @if ($edition['statut'] === 'terminee')
                                        <a href="/galerie/{{ $edition['id'] }}" class="mt-4 inline-flex items-center gap-2 rounded-full bg-brand-yellow px-4 py-2 text-xs font-semibold uppercase tracking-caps text-stone-950 transition hover:bg-white">Revivre cette étape →</a>
                                    @endif
                                </div>
                            </article>
                        </li>
                    @endforeach
                </ol>
            </x-timeline-progress>
        </div>
    </x-page-backdrop>
@endsection
