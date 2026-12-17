{{--
    Visionneuse photo plein écran, partagée par toutes les pages.
    Pour l'ouvrir : $dispatch('open-lightbox', { photos: [{url, alt}], index: 0 })
--}}
<div
    x-data="lightbox"
    @open-lightbox.window="show($event.detail.photos, $event.detail.index ?? 0)"
    @keydown.escape.window="current && close()"
    @keydown.arrow-right.window="current && next()"
    @keydown.arrow-left.window="current && prev()"
>
    <template x-if="current">
        <div
            role="dialog"
            aria-modal="true"
            aria-label="Photo en plein écran"
            x-transition.opacity
            class="fixed inset-0 z-[60] flex items-center justify-center bg-ink/90 p-4 sm:p-10"
            @click="close()"
        >
            <button type="button" @click="close()" aria-label="Fermer"
                class="absolute right-4 top-4 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 text-xl text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-yellow">×</button>
            <button type="button" x-show="photos.length > 1" @click.stop="prev()" aria-label="Photo précédente"
                class="absolute left-4 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-xl text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-yellow">‹</button>
            <div class="relative max-h-full max-w-3xl" @click.stop>
                <img :src="current.url" :alt="current.alt ?? ''" class="max-h-[85vh] w-auto rounded-lg object-contain">
            </div>
            <button type="button" x-show="photos.length > 1" @click.stop="next()" aria-label="Photo suivante"
                class="absolute right-4 top-1/2 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/10 text-xl text-white focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-yellow">›</button>
        </div>
    </template>
</div>
