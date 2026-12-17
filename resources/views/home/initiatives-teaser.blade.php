@php
    $withLogo = array_values(array_filter($ventures, fn ($v) => ! empty($v['image'])));
    $others = array_values(array_filter($ventures, fn ($v) => empty($v['image'])));
@endphp

{{-- Les initiatives de l'écosystème Fenou, en vitrine de logos cliquables --}}
<div class="flex flex-wrap items-end justify-between gap-6">
    <x-section-heading :eyebrow="$eyebrow" :title="$title" :intro="$intro" />
    <a href="/initiatives" class="text-xs font-semibold uppercase tracking-caps underline underline-offset-4 hover:text-brand-orange">Toutes les initiatives →</a>
</div>

<ul class="mt-10 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
    @foreach ($withLogo as $index => $venture)
        <li class="h-full">
            <div class="reveal h-full" style="--reveal-delay: {{ $index * 5 }}%">
                <a href="/initiatives" class="group flex h-full flex-col overflow-hidden rounded-2xl border border-ink/5 transition-shadow hover:shadow-warm {{ ($venture['darkImage'] ?? '') === 'true' ? 'bg-brown text-white' : 'bg-white' }}">
                    <span class="flex h-28 items-center justify-center p-4">
                        <img src="{{ $venture['image'] }}" alt="" loading="lazy" class="max-h-full w-auto object-contain transition-transform duration-300 group-hover:scale-105">
                    </span>
                    <span class="mt-auto px-4 pb-4 text-xs font-semibold leading-snug">{{ $venture['name'] }}</span>
                </a>
            </div>
        </li>
    @endforeach
</ul>

@if (count($others) > 0)
    <p class="mt-6 text-sm text-stone-600">
        Et aussi :
        @foreach ($others as $venture)
            @unless ($loop->first) · @endunless<span class="font-semibold text-stone-900">{{ $venture['name'] }}</span>
        @endforeach
    </p>
@endif
