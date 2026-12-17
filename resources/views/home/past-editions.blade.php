{{--
    « Ce qu'on a vécu » : un onglet par édition passée, avec un aperçu de ses
    photos (agrandissables). Les onglets défilent horizontalement sur mobile.
--}}
<div class="mt-10" x-data="{ active: 0 }">
    @if (count($tabs) > 1)
        <div role="tablist" aria-label="Éditions passées" class="-mx-5 flex gap-2 overflow-x-auto px-5 pb-2 [scrollbar-width:none] sm:mx-0 sm:flex-wrap sm:px-0">
            @foreach ($tabs as $index => $tab)
                <button
                    type="button"
                    role="tab"
                    :aria-selected="(active === {{ $index }}).toString()"
                    @click="active = {{ $index }}"
                    :class="active === {{ $index }} ? 'border-brand-yellow bg-brand-yellow text-stone-950' : 'border-ink/15 text-stone-600 hover:border-ink/40 hover:text-stone-950'"
                    class="shrink-0 rounded-full border px-4 py-2 text-left text-xs font-semibold uppercase tracking-caps transition"
                >
                    {{ $tab['label'] }}
                    <span class="ml-2 font-normal normal-case tracking-normal opacity-70">{{ $tab['sublabel'] }}</span>
                </button>
            @endforeach
        </div>
    @endif

    @foreach ($tabs as $index => $tab)
        @php
            $photos = array_slice($tab['photos'], 0, 8);
            $lightbox = array_map(fn ($p) => ['url' => $p['url'], 'alt' => $p['alt'] ?? ''], $photos);
        @endphp
        <div @if ($index > 0) x-cloak @endif x-show="active === {{ $index }}">
            {{-- Mosaïque : chaque photo garde ses proportions --}}
            <div role="tabpanel" class="mt-6 columns-2 gap-3 sm:columns-3 sm:gap-4 lg:columns-4">
                @foreach ($photos as $photoIndex => $photo)
                    <button
                        type="button"
                        @click="$dispatch('open-lightbox', { photos: @js($lightbox), index: {{ $photoIndex }} })"
                        aria-label="{{ ! empty($photo['alt']) ? 'Agrandir : '.$photo['alt'] : 'Agrandir la photo' }}"
                        class="group mb-3 block w-full break-inside-avoid overflow-hidden rounded-xl bg-ink/5 {{ $photoIndex >= 6 ? 'max-sm:hidden' : '' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-yellow sm:mb-4"
                    >
                        <img
                            src="{{ $photo['url'] }}"
                            alt="{{ $photo['alt'] ?? '' }}"
                            @if (! empty($photo['width'])) width="{{ $photo['width'] }}" height="{{ $photo['height'] }}" @endif
                            loading="lazy"
                            class="h-auto w-full transition-transform duration-500 group-hover:scale-105"
                        >
                    </button>
                @endforeach
            </div>

            <a href="{{ $tab['href'] }}" class="mt-4 inline-block text-xs font-semibold uppercase tracking-caps text-stone-900 underline underline-offset-4 hover:text-brand-orange">
                Voir toutes les photos →
            </a>
        </div>
    @endforeach
</div>
