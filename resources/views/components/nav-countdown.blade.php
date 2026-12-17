@props(['edition'])

{{-- Compte à rebours compact de la barre de navigation --}}
<span
    x-data="countdown('{{ $edition['date_debut'] }}T00:00:00+01:00')"
    x-show="!fini"
    class="inline-flex items-center gap-2 rounded-full bg-ink px-3 py-1.5 text-white"
    role="timer"
    aria-label="Compte à rebours avant la prochaine édition, {{ $edition['ville'] }}"
>
    <span aria-hidden="true" class="h-1.5 w-1.5 animate-pulse rounded-full bg-brand-yellow"></span>
    <span class="hidden text-[10px] font-semibold uppercase tracking-caps text-white/60 lg:inline">
        {{ explode(' — ', $edition['ville'])[0] }}
    </span>
    <span class="tabular-nums whitespace-nowrap font-display text-xs font-bold sm:text-sm">
        <span class="text-brand-yellow" x-text="ready ? jours : '--'">--</span><span class="text-white/60">j </span><span x-text="pad(heures) + ':' + pad(minutes) + ':' + pad(secondes)">--:--:--</span>
    </span>
</span>
