@extends('layouts.site', [
    'title' => 'À venir — Tour 2027',
    'description' => 'Le Tour 2027 du Fenou Higbé : Bohicon, Lokossa, Porto-Novo, Ouidah, Abomey, Cotonou (Grand Fenou Higbé Éd. 5), Sèmè… Réserve ton stand maintenant !',
])

@php
    use App\Support\Data;
    use App\Support\Editions;

    // Statut de chaque étape : passée, en cours, prochaine ou à venir
    $now = Editions::now();
    $nextIndex = null;
    foreach (Data::TOUR_2027 as $i => $stop) {
        if (empty($stop['fin']) || Editions::end($stop['fin'])->gte($now)) {
            $nextIndex = $i;
            break;
        }
    }
    $statusOf = function ($stop, $index) use ($now, $nextIndex) {
        if (! empty($stop['debut']) && ! empty($stop['fin'])) {
            if ($now->gt(Editions::end($stop['fin']))) return 'passee';
            if ($now->gte(Editions::start($stop['debut']))) return 'en_cours';
        }
        return $index === $nextIndex ? 'prochaine' : 'a_venir';
    };
    $reserveLink = function ($stop) {
        $lieu = ! empty($stop['details'][0]) ? "{$stop['details'][0]} ({$stop['ville']})" : $stop['ville'];
        return Data::whatsapp("Bonjour, je souhaite réserver un stand pour le Fenou Higbé — {$lieu}, {$stop['dates']} 2027.");
    };
@endphp

@section('content')
    <x-poster-page>
        <div class="relative mx-auto max-w-5xl px-5 pt-10 sm:px-10 sm:pt-14">
            {{-- En-tête : logo + « TOUR 2027 » manuscrit --}}
            <header class="flex flex-wrap items-center gap-x-8 gap-y-4">
                <img src="/logo/fenou-higbe-dark.png" alt="Fenou Higbé — le marché international des jeunes entrepreneurs" width="608" height="306" fetchpriority="high" class="fade-in h-auto w-[170px] sm:w-[240px]">
                <h1 class="font-marker ink-write text-6xl leading-none text-brand-brown sm:text-8xl">Tour 2027</h1>
            </header>

            {{-- Étapes : chronologique sur mobile, deux colonnes comme l'affiche ailleurs --}}
            <ol class="mt-10 grid gap-x-16 gap-y-7 sm:mt-14 sm:grid-flow-col sm:grid-cols-2 sm:grid-rows-5">
                @foreach (Data::TOUR_2027 as $index => $stop)
                    @php
                        $status = $statusOf($stop, $index);
                        $delay = 0.35 + $index * 0.09;
                    @endphp
                    <li class="fade-in group {{ $status === 'passee' ? 'opacity-55' : '' }}" style="animation-delay: {{ $delay }}s; --fade-y: 14px">
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                            <span class="poster-marker font-display text-2xl font-semibold text-brand-brown sm:text-[1.7rem]" style="--marker-delay: {{ $delay + 0.15 }}s">{{ $stop['ville'] }}</span>
                            @if ($status === 'prochaine')
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-ink px-2.5 py-1 text-[10px] font-semibold uppercase tracking-caps text-brand-yellow">
                                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-brand-yellow"></span>
                                    Prochaine étape
                                </span>
                            @elseif ($status === 'en_cours')
                                <span class="rounded-full bg-ink px-2.5 py-1 text-[10px] font-semibold uppercase tracking-caps text-brand-yellow">En cours</span>
                            @elseif ($status === 'passee')
                                <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-caps">
                                    <span class="h-2 w-2 rounded-full bg-brand-green"></span>
                                    Passée
                                </span>
                            @endif
                        </div>
                        @foreach ($stop['details'] ?? [] as $line)
                            <p class="mt-1 font-display text-sm font-bold leading-snug text-brand-brown sm:text-base {{ str_starts_with($line, 'Thème') ? '' : 'uppercase' }}">{{ $line }}</p>
                        @endforeach
                        <p class="mt-1 font-display text-xl font-extrabold text-brand-brown sm:text-[1.6rem]">{{ $stop['dates'] }}</p>
                        @if ($stop['stand'] && $status !== 'passee')
                            <a href="{{ $reserveLink($stop) }}" target="_blank" rel="noopener noreferrer" class="mt-1.5 inline-flex items-center gap-1.5 text-xs font-semibold uppercase tracking-caps text-brand-brown/80 underline decoration-brand-brown/30 underline-offset-4 transition hover:text-brand-brown hover:decoration-brand-brown">
                                @svg('fab-whatsapp', 'h-3.5 w-3.5 fill-current', ['aria-hidden' => 'true']) Réserver mon stand
                            </a>
                        @endif
                    </li>
                @endforeach

                {{-- « Réserve ton stand maintenant ! » à la manière de l'affiche --}}
                <li class="fade-in flex items-center" style="animation-delay: 1.3s">
                    <a href="{{ Data::whatsapp('Bonjour, je souhaite réserver un stand pour le Tour 2027 du Fenou Higbé.') }}" target="_blank" rel="noopener noreferrer"
                        class="font-marker wiggle inline-block text-3xl leading-tight text-[#e5401c] drop-shadow-[0_2px_0_rgba(255,255,255,0.35)] transition-colors hover:text-brand-brown sm:text-4xl">
                        Réserve ton stand<br>maintenant&nbsp;!
                    </a>
                </li>
            </ol>
        </div>
    </x-poster-page>
@endsection
