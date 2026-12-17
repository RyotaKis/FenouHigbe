@php
    use App\Support\Content;
    $section = $content['tour_teaser'] ?? null;
@endphp
<x-chapter-section tone="cream">
    <x-section-heading
        :eyebrow="Content::pick($section, 'eyebrow', 'Toute l\'année')"
        :title="Content::pick($section, 'title', 'Le Tour 2026')"
        :intro="Content::pick($section, 'intro', 'Itinérant sur plusieurs villes du Bénin — chaque édition a sa date, sa ville, son ambiance.')"
    />
    @include('home.tour-teaser')
</x-chapter-section>
