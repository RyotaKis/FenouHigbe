@extends('layouts.site', ['title' => 'Galerie', 'description' => 'Les temps forts du Fenou Higbé en images, édition par édition.'])

@php
    use App\Support\Content;
    use App\Support\Editions;

    $previewCount = 8; // photos par édition sur cette page (le reste sur la page de l'édition)
@endphp

@section('content')
    <x-poster-page>
        <div class="mx-auto max-w-6xl px-5 pt-10 sm:px-10 sm:pt-14">
            <x-poster-heading
                :eyebrow="Content::pick($hero, 'eyebrow', 'Ambiance')"
                :title="Content::pick($hero, 'title', 'Galerie')"
                :intro="Content::pick($hero, 'intro', 'Les temps forts du Fenou Higbé en images, édition par édition.')"
            />

            {{-- Sommaire : accès direct à chaque édition --}}
            @if (count($albums) > 1)
                <nav aria-label="Éditions" class="fade-in mt-8" style="animation-delay: 0.6s">
                    <ul class="-mx-5 flex gap-2 overflow-x-auto px-5 pb-2 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0">
                        @foreach ($albums as $album)
                            <li class="shrink-0">
                                <a href="#edition-{{ $album['edition']['id'] }}" class="inline-flex items-center gap-2 rounded-full border border-ink/15 bg-white/60 px-3.5 py-1.5 text-xs font-semibold text-brand-brown transition hover:bg-ink hover:text-brand-yellow">
                                    {{ explode(' — ', $album['edition']['ville'])[0] }}
                                    <span class="font-normal opacity-70">{{ Editions::start($album['edition']['date_debut'])->locale('fr')->isoFormat('MMM') }}</span>
                                    @if (count($album['photos']) > 0)
                                        <span class="h-1.5 w-1.5 rounded-full bg-brand-green" aria-label="photos disponibles"></span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </nav>
            @endif

            <div class="mt-10 space-y-10 sm:mt-12 sm:space-y-16">
                @foreach ($albums as $index => $album)
                    @php
                        $edition = $album['edition'];
                        $count = count($album['photos']);
                    @endphp
                    <section id="edition-{{ $edition['id'] }}" aria-labelledby="titre-{{ $edition['id'] }}" class="scroll-mt-28">
                        <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
                            <div>
                                <h2 id="titre-{{ $edition['id'] }}" class="reveal">
                                    <span class="poster-marker font-display text-2xl font-semibold text-brand-brown sm:text-3xl" style="--marker-delay: {{ $index < 2 ? (0.7 + $index * 0.2).'s' : '0.1s' }}">{{ $edition['ville'] }}</span>
                                </h2>
                                <p class="mt-1.5 font-display text-lg font-extrabold text-brand-brown sm:text-xl">{{ Editions::formatRange($edition['date_debut'], $edition['date_fin']) }}</p>
                                @if (! empty($edition['description']))
                                    <p class="mt-0.5 text-sm text-brand-brown/75">{{ $edition['description'] }}</p>
                                @endif
                            </div>
                            @if ($count > 0)
                                <a href="/galerie/{{ $edition['id'] }}" class="text-xs font-semibold uppercase tracking-caps text-brand-brown underline decoration-brand-brown/30 underline-offset-4 hover:decoration-brand-brown">
                                    {{ $count > $previewCount ? "Voir les {$count} photos →" : $count.' photo'.($count > 1 ? 's' : '').' →' }}
                                </a>
                            @endif
                        </div>

                        @if ($count > 0)
                            <x-masonry-grid :photos="array_slice($album['photos'], 0, $previewCount)" spacing="mt-5" />
                        @else
                            <p class="mt-5 rounded-2xl border-2 border-dashed border-ink/20 bg-white/35 px-5 py-6 text-sm font-medium text-brand-brown/80">
                                Les photos de cette édition arrivent bientôt.
                            </p>
                        @endif
                    </section>
                @endforeach
            </div>

            <p class="fade-in mt-14" style="animation-delay: 1s">
                <a href="/a-venir" class="font-marker wiggle inline-block text-3xl leading-tight text-[#e5401c] transition-colors hover:text-brand-brown sm:text-4xl">
                    Viens vivre<br>la prochaine étape&nbsp;!
                </a>
            </p>
        </div>
    </x-poster-page>
@endsection
