@php($logo = \App\Support\Content::logos())

<footer class="footer-site relative z-10 mt-auto">
    {{-- Silhouette des villes du Bénin, posée sur le haut du pied de page --}}
    <div aria-hidden="true" class="footer-skyline pointer-events-none text-brand-brown">
        <x-city-skyline />
    </div>
    <div class="grain relative -mt-px overflow-hidden bg-brand-brown px-4 pb-24 pt-6 text-stone-300 sm:pb-16">
        <div class="reveal relative mx-auto grid max-w-6xl gap-12 sm:grid-cols-3" style="--reveal-y: 16px">
            <div>
                <img src="{{ $logo['footer'] }}" alt="Fenou Higbé" width="608" height="306" loading="lazy" class="h-10 w-auto">
                <p class="mt-4 max-w-sm text-sm text-stone-400">Le marché des jeunes entrepreneurs africains.</p>
            </div>

            <nav aria-label="Navigation">
                <p class="text-xs font-semibold uppercase tracking-caps text-brand-yellow">Navigation</p>
                <ul class="mt-4 space-y-2 text-sm">
                    @foreach (config('site.nav') as $href => $label)
                        <li>
                            <a href="{{ url($href) }}" class="text-stone-400 transition-colors hover:text-white">{{ $label }}</a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div>
                <p class="text-xs font-semibold uppercase tracking-caps text-brand-yellow">Rejoins la communauté</p>
                <x-social-links :links="\App\Support\Data::socials()" variant="dark" size="md" class="mt-4" />
                <p class="mt-6 text-xs text-stone-500">
                    Promotrice : Sonita Tossou<br>
                    Fenou Foods &amp; Packaging
                </p>
                <div class="mt-6">
                    @include('partials.newsletter-form')
                </div>
            </div>
        </div>
        <p class="relative mx-auto mt-12 max-w-6xl border-t border-white/10 pt-6 text-xs text-stone-500">
            © {{ date('Y') }} Fenou Higbé. Tous droits réservés.
        </p>
    </div>
</footer>
