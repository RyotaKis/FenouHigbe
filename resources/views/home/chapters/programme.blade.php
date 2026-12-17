@php
    use App\Support\Content;
    $section = $content['programme'] ?? null;
@endphp
<x-chapter-section tone="dark">
    <x-section-heading
        :eyebrow="Content::pick($section, 'eyebrow', $programmeOver ? 'Retour sur · 27 octobre – 1er novembre 2026 · Cotonou' : '27 octobre – 1er novembre 2026 · Cotonou')"
        :title="Content::pick($section, 'title', $programmeOver ? 'Le Grand Fenou Higbé 2026, c\'était ça' : 'Le Grand Fenou Higbé, 4ème édition')"
        :intro="Content::pick($section, 'intro', $programmeOver
            ? 'Une semaine de programme, du coup d\'envoi festif à la grande fête de clôture. Merci aux exposants et aux visiteurs — rendez-vous à la prochaine édition !'
            : 'Une semaine de programme, du coup d\'envoi festif à la grande fête de clôture.')"
        tone="dark"
    />
    @include('home.program-grid')
</x-chapter-section>
