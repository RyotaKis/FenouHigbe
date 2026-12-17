@props(['edition'])

@php
    $units = ['jours' => 'Jours', 'heures' => 'Heures', 'minutes' => 'Minutes', 'secondes' => 'Secondes'];
@endphp

{{-- Grand compte à rebours du hero : cases de taille fixe dès le départ (« -- ») --}}
<div x-data="countdown('{{ $edition['date_debut'] }}T00:00:00+01:00')">
    <p x-show="fini" x-cloak class="font-display text-2xl font-bold uppercase text-brand-yellow sm:text-4xl">
        C'est maintenant — on vous attend !
    </p>
    <div x-show="!fini" class="flex items-start gap-2 sm:gap-4" role="timer" aria-label="Compte à rebours avant la prochaine édition">
        @foreach ($units as $key => $label)
            <div class="flex items-start gap-2 sm:gap-4">
                @unless ($loop->first)
                    <span aria-hidden="true" class="font-display text-2xl font-bold text-brand-yellow sm:text-4xl lg:text-5xl">:</span>
                @endunless
                <div class="text-center">
                    <span class="block min-w-[2ch] tabular-nums font-display text-3xl font-bold leading-none text-white sm:text-5xl lg:text-6xl" x-text="pad({{ $key }})">--</span>
                    <span class="mt-1.5 block text-[10px] font-semibold uppercase tracking-caps text-white/60 sm:text-xs">{{ $label }}</span>
                </div>
            </div>
        @endforeach
    </div>
</div>
