@php
    $isHome = request()->is('/');
    $nextEdition = \App\Support\Editions::next();
    $logo = \App\Support\Content::logos();
@endphp

{{--
    En-tête : se cache quand on descend, réapparaît quand on remonte ; effet
    verre dépoli. Sur l'accueil, le compte à rebours n'apparaît qu'une fois
    le hero dépassé (le hero a déjà le sien en grand).
--}}
<header
    x-data="siteHeader({{ $isHome ? 'true' : 'false' }})"
    @focusin="hidden = false"
    :class="hidden ? '-translate-y-[110%]' : 'translate-y-0'"
    class="fixed inset-x-0 top-0 z-50 p-2 transition-transform duration-300 ease-out md:p-0"
>
    <div class="rounded-2xl border border-white/50 bg-background/55 shadow-warm-sm backdrop-blur-xl backdrop-saturate-150 md:rounded-none md:border-x-0 md:border-t-0 md:border-b-ink/5 md:bg-background/85 md:shadow-none">
        <nav class="mx-auto flex h-14 max-w-6xl items-center justify-between gap-3 px-3 sm:px-4">
            <a href="{{ url('/') }}" class="flex shrink-0 items-center">
                <img src="{{ $logo['header'] }}" alt="Fenou Higbé" width="608" height="306" class="h-8 w-auto sm:h-9" fetchpriority="high">
            </a>

            <div
                class="transition-all duration-300 md:order-last"
                :class="pastHero ? 'opacity-100' : 'pointer-events-none scale-95 opacity-0'"
                {{-- Sur l'accueil, caché dès le départ (avant même le chargement du script) --}}
                @if ($isHome) style="opacity:0" :style="{ opacity: pastHero ? 1 : 0 }" @endif
                :aria-hidden="(!pastHero).toString()"
            >
                @if ($nextEdition)
                    <a href="{{ url('/tour-2026') }}" aria-label="Voir la prochaine édition">
                        <x-nav-countdown :edition="$nextEdition" />
                    </a>
                @endif
            </div>

            <ul class="hidden items-center gap-6 text-xs font-medium uppercase tracking-caps md:flex lg:gap-7">
                @foreach (config('site.nav') as $href => $label)
                    <li>
                        <a href="{{ url($href) }}" class="group relative py-1 transition-colors hover:text-brand-orange">
                            {{ $label }}
                            <span class="absolute inset-x-0 -bottom-0.5 h-px scale-x-0 bg-brand-orange transition-transform duration-200 group-hover:scale-x-100"></span>
                        </a>
                    </li>
                @endforeach
            </ul>

            @include('partials.mobile-nav')
        </nav>
    </div>
</header>
