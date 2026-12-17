@php
    use App\Support\Editions;

    // Toutes les étapes de l'année, en liste qui défile horizontalement.
    // Pastille verte = édition passée ; jaune orangé = en cours ou à venir.
    $year = (string) Editions::now()->year;
    $tour = array_values(array_filter($editions, fn ($e) => str_starts_with($e['date_debut'], $year)));
    $list = $tour ?: $editions;
@endphp

<div class="mt-8">
    @if (count($list) > 0)
        <ol class="-mx-5 flex snap-x snap-mandatory gap-3 overflow-x-auto px-5 pb-3 [scrollbar-width:thin] sm:mx-0 sm:px-0">
            @foreach ($list as $index => $edition)
                @php
                    $over = Editions::isOver($edition);
                    $current = Editions::isRunning($edition);
                    $flagship = preg_match('/grand fenou higb|marché de noël/iu', $edition['description'] ?? '');
                @endphp
                <li class="relative flex w-44 shrink-0 snap-start flex-col rounded-2xl border p-4 sm:w-52 {{ $current ? 'border-brand-yellow bg-brand-yellow text-stone-950' : ($over ? 'border-ink/5 bg-white/50 text-stone-500' : 'border-ink/5 bg-white shadow-warm-sm') }}">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-xs font-bold tabular-nums text-stone-400">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="flex items-center gap-1.5 text-[10px] font-semibold uppercase tracking-caps">
                            <span aria-hidden="true" class="h-2.5 w-2.5 rounded-full {{ $over ? 'bg-brand-green' : ($current ? 'animate-pulse bg-stone-950' : 'bg-brand-yellow') }}"></span>
                            {{ $over ? 'Passée' : ($current ? 'En cours' : 'À venir') }}
                        </span>
                    </div>
                    <p class="mt-3 font-display text-base font-bold leading-tight {{ $over ? 'text-stone-600' : 'text-stone-950' }}">{{ $edition['ville'] }}</p>
                    <p class="mt-1 text-xs">{{ Editions::formatDay($edition['date_debut']) }} – {{ Editions::formatDay($edition['date_fin']) }}</p>
                    @if ($flagship)
                        <p class="mt-2 line-clamp-2 text-[11px] font-semibold text-brand-orange">{{ preg_split('/[,—.]/u', $edition['description'])[0] }}</p>
                    @endif
                </li>
            @endforeach
        </ol>
    @else
        <p class="text-sm text-stone-500">Le calendrier du prochain Tour arrive bientôt — suivez-nous sur les réseaux pour ne rien manquer.</p>
    @endif
    <div class="mt-6 flex flex-wrap gap-x-6 gap-y-2">
        <a href="/tour-2026" class="text-xs font-semibold uppercase tracking-caps text-stone-900 underline underline-offset-4 hover:text-brand-orange">Voir toutes les étapes →</a>
        <a href="/a-venir" class="text-xs font-semibold uppercase tracking-caps text-stone-900 underline underline-offset-4 hover:text-brand-orange">Le calendrier 2027 →</a>
    </div>
</div>
