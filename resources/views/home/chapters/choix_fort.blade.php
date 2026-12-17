@php
    use App\Support\Content;
    $section = $content['choix_fort'] ?? null;
@endphp
<x-chapter-section tone="light">
    <x-media-text
        :image="Content::pick($section, 'image', '/images/marche-fenou.jpg')"
        :alt="empty($section['image']) ? 'Visiteurs entre les stands du marché Fenou Higbé' : ''"
        image-side="right"
    >
        <div>
            <x-section-heading
                :eyebrow="Content::pick($section, 'eyebrow', 'Un choix fort')"
                :title="Content::pick($section, 'title', 'Le marché le plus accessible du pays')"
                :intro="Content::pick($section, 'intro', 'Beaucoup de jeunes n\'ont pas encore les moyens d\'investir de grosses sommes dans de très grandes expositions, mais ils ont des produits de qualité, des idées innovantes et une envie immense de réussir.')"
                tone="overlay"
            />
            <div class="reveal mt-6 max-w-xl" style="--reveal-delay: 10%">
                <p class="text-lg text-white/85 lg:text-stone-600">
                    {{ Content::pick($section, 'body', 'Le FENOU HIGBÉ leur ouvre les portes du marché à un coût symbolique, pour leur donner ce premier tremplin vers la réussite. Chaque mois, plusieurs jeunes entrepreneurs — et pas seulement — exposent, bénéficient d\'un stand professionnel, de visibilité médiatique, et surtout d\'un public prêt à consommer local.') }}
                </p>
            </div>
        </div>
    </x-media-text>
</x-chapter-section>
