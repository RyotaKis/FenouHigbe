@php
    use App\Support\Content;
    $section = $content['editions_passees'] ?? null;
@endphp
<x-chapter-section tone="cream">
    <x-section-heading
        :eyebrow="Content::pick($section, 'eyebrow', 'Les éditions passées')"
        :title="Content::pick($section, 'title', 'Ce qu\'on a vécu ensemble')"
        :intro="Content::pick($section, 'intro', 'Des villes, des stands, des rencontres : revivez chaque étape du Tour en images.')"
    />
    @include('home.past-editions', ['tabs' => $pastTabs])
</x-chapter-section>
