@php
    /*
     * Mosaïque à cases fixes : la grille impose la hauteur, le texte est
     * tronqué proprement. Ordinateur (4 colonnes) : 1 grande tuile 2×2,
     * puis 2×1, 1×1, 1×1, 2×1, 2×1. Mobile : grande tuile en pleine largeur.
     */
    $desktopLayout = ['lg:col-span-2 lg:row-span-2', 'lg:col-span-2', 'lg:col-span-1', 'lg:col-span-1', 'lg:col-span-2', 'lg:col-span-2'];
    $restIsOdd = (count($activities) - 1) % 2 === 1;
@endphp

<div class="mt-10 grid auto-rows-[170px] grid-cols-2 gap-3 sm:auto-rows-[210px] lg:auto-rows-[220px] lg:grid-cols-4 lg:gap-4">
    @foreach ($activities as $index => $activity)
        @php
            $big = $index === 0;
            $desktopSpan = $desktopLayout[$index] ?? 'lg:col-span-2';
            $small = ! $big && $desktopSpan === 'lg:col-span-1';
            $mobileSpan = $big || ($restIsOdd && $index === count($activities) - 1) ? 'col-span-2' : 'col-span-1';
        @endphp
        <div class="reveal {{ $mobileSpan }} {{ $desktopSpan }} {{ $big ? 'row-span-2 sm:row-span-2' : '' }}" style="--reveal-delay: {{ $index * 5 }}%">
            <article class="group relative flex h-full flex-col justify-end overflow-hidden rounded-2xl bg-brown p-4 sm:p-5">
                @if (! empty($activity['image']))
                    <img src="{{ $activity['image'] }}" alt="" loading="lazy" class="absolute inset-0 h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                @endif
                <div class="absolute inset-0 bg-linear-to-t from-ink/90 via-ink/40 to-ink/5"></div>

                <div class="relative">
                    @if (! empty($activity['caption']))
                        <p class="mb-1.5 line-clamp-1 text-[10px] font-semibold uppercase tracking-caps text-brand-yellow">{{ $activity['caption'] }}</p>
                    @endif
                    @if ($activity['title'] === 'Fenou Xwé')
                        <img src="/logo/fenou-xwe-white.png" alt="Fenou Xwé" width="1707" height="1116" loading="lazy" class="w-auto {{ $big ? 'h-14' : 'h-9 sm:h-10' }}">
                    @else
                        <h3 class="font-display font-bold leading-tight text-white {{ $big ? 'text-2xl sm:text-3xl' : 'line-clamp-2 text-base sm:text-lg' }}">{{ $activity['title'] }}</h3>
                    @endif
                    <p class="mt-1.5 text-white/80 {{ $big ? 'line-clamp-4 max-w-md text-sm sm:text-base' : ($small ? 'hidden text-sm xl:line-clamp-2' : 'hidden text-sm sm:line-clamp-2') }}">
                        {{ $activity['description'] ?? '' }}
                    </p>
                </div>
            </article>
        </div>
    @endforeach
</div>
