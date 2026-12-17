<div class="md:hidden" x-data="mobileNav" @keydown.escape.window="open && close()">
    <button
        x-ref="trigger"
        type="button"
        :aria-expanded="open.toString()"
        aria-controls="mobile-nav-drawer"
        :aria-label="open ? 'Fermer le menu' : 'Ouvrir le menu'"
        aria-label="Ouvrir le menu"
        @click="toggle()"
        class="flex h-10 w-10 flex-col items-center justify-center gap-1.5 rounded-full border border-ink/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
    >
        <span class="h-0.5 w-5 bg-current transition-transform" :class="open && 'translate-y-2 rotate-45'"></span>
        <span class="h-0.5 w-5 bg-current transition-opacity" :class="open && 'opacity-0'"></span>
        <span class="h-0.5 w-5 bg-current transition-transform" :class="open && '-translate-y-2 -rotate-45'"></span>
    </button>

    {{-- Téléporté dans <body> : le position: fixed ne dépend pas de l'en-tête (qui bouge) --}}
    <template x-teleport="body">
        <div>
            <div
                x-show="open"
                x-cloak
                x-transition.opacity
                class="fixed inset-0 z-40 bg-ink/40"
                @click="close()"
                aria-hidden="true"
            ></div>
            <div
                x-show="open"
                x-cloak
                x-trap="open"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="translate-x-full"
                x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="translate-x-0"
                x-transition:leave-end="translate-x-full"
                id="mobile-nav-drawer"
                role="dialog"
                aria-label="Menu"
                class="fixed inset-y-0 right-0 z-50 flex w-4/5 max-w-sm flex-col border-l border-ink/5 bg-white/80 px-6 py-8 shadow-xl backdrop-blur-xl"
            >
                <div class="flex items-center justify-between">
                    <span class="text-lg font-black">FENOU <span class="text-brand-orange">HIGBÉ</span></span>
                    <button
                        type="button"
                        @click="close()"
                        aria-label="Fermer le menu"
                        class="flex h-10 w-10 items-center justify-center rounded-full border border-ink/10 text-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-orange"
                    >×</button>
                </div>
                <ul class="mt-10 flex flex-col gap-2 text-lg font-semibold">
                    @foreach (config('site.nav') as $href => $label)
                        <li>
                            <a href="{{ url($href) }}" @click="open = false" class="block rounded-lg px-2 py-3 transition-colors hover:bg-white hover:text-brand-orange">
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </template>
</div>
