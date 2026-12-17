@php
    use App\Support\Content;
    $section = $content['fondatrice'] ?? null;
@endphp
<x-chapter-section tone="light">
    @include('home.initiatives-teaser', [
        'eyebrow' => Content::pick($section, 'eyebrow', 'L\'écosystème Fenou'),
        'title' => Content::pick($section, 'title', 'Nos initiatives'),
        'intro' => Content::pick($section, 'intro', 'Le Fenou Higbé fait partie d\'un ensemble d\'initiatives au service d\'une Afrique qui entreprend.'),
    ])
</x-chapter-section>
