@php
    use App\Support\Content;
    $section = $content['pourquoi_projet'] ?? null;
@endphp
<x-chapter-section tone="light">
    <x-media-text
        :image="Content::pick($section, 'image', '/images/marche-stands-jour.jpg')"
        :alt="empty($section['image']) ? 'Stands d\'exposants au marché Fenou Higbé, en journée' : ''"
        image-side="left"
    >
        <div>
            <x-section-heading
                :eyebrow="Content::pick($section, 'eyebrow', 'Pourquoi ce projet ? Pourquoi Fenou HIGBE ?')"
                :title="Content::pick($section, 'title', 'Créer un espace concret pour exister, vendre, apprendre — et rêver plus grand')"
                :intro="Content::pick($section, 'intro', 'Chaque jour au Bénin, des jeunes et des femmes talentueux se battent pour faire connaître leurs produits, vendre, vivre de leur passion. Mais beaucoup manquent de vitrine, de réseau, de soutien.')"
                tone="overlay"
            />
            <div class="reveal mt-6 max-w-xl" style="--reveal-delay: 10%">
                <p class="text-lg text-white/85 lg:text-stone-600">
                    {{ Content::pick($section, 'body', 'C\'est de ce constat qu\'est né le FENOU HIGBÉ, un marché festif et inclusif. Chaque mois, dans différentes villes du Bénin, bon nombre de jeunes entrepreneurs installent leur savoir-faire, leurs produits, leurs espoirs — et le public répond présent.') }}
                </p>
            </div>
        </div>
    </x-media-text>
</x-chapter-section>
