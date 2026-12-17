<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\Data;
use App\Support\Editions;

class HomeController extends Controller
{
    /**
     * Chiffres clés par défaut. Ceux saisis dans l'admin passent en premier ;
     * on complète avec ceux-ci (repérés par mot-clé) jusqu'à 8 chiffres.
     */
    private const FALLBACK_STATS = [
        ['key' => 'exposant', 'label' => 'jeunes exposants accompagnés', 'valeur' => '+500'],
        ['key' => 'fémin', 'label' => 'd\'exposants féminins', 'valeur' => '+80%'],
        ['key' => 'visiteur', 'label' => 'visiteurs cumulés', 'valeur' => '+500 000'],
        ['key' => 'emploi', 'label' => 'emplois temporaires créés', 'valeur' => '+5 000'],
        ['key' => 'produit', 'label' => 'produits locaux promus', 'valeur' => '+3 000'],
        ['key' => 'formé', 'label' => 'entrepreneurs formés', 'valeur' => '+200'],
        ['key' => 'abonné', 'label' => 'abonnés sur nos réseaux', 'valeur' => '+500 000'],
    ];

    private const CONCEPT_ITEMS = [
        ['title' => 'Plusieurs exposants', 'text' => 'Art, agroalimentaire, cosmétique, textile, artisanat, tech...'],
        ['title' => 'Ateliers pratiques', 'text' => 'Marketing digital, gestion financière, image de marque.'],
        ['title' => 'Pitchs & réseau', 'text' => 'Mises en réseau avec partenaires publics et privés.'],
        ['title' => 'Podium culturel', 'text' => 'Musique live, humour, artistes locaux.'],
        ['title' => 'Femmes entrepreneures', 'text' => 'Une valorisation concrète, chaque mois.'],
        ['title' => 'Diffusion live', 'text' => 'Sur les réseaux sociaux, +500 000 abonnés cumulés.'],
    ];

    private const IMPACT_ITEMS = [
        ['text' => 'Une opportunité réelle pour des jeunes souvent exclus des salons classiques'],
        ['text' => 'Des centaines de produits locaux valorisés chaque mois'],
        ['text' => 'Un encouragement concret à l\'autonomisation des femmes'],
        ['text' => 'Une communauté entrepreneuriale qui se construit et se soutient'],
        ['text' => 'Une dynamique économique de proximité, accessible et durable'],
        ['text' => 'Une jeunesse outillée et confiante'],
    ];

    private const EXHIBIT_STEPS = [
        ['title' => 'Écris-nous sur WhatsApp', 'text' => 'Présente ton activité, tes produits et l\'édition qui t\'intéresse.'],
        ['title' => 'Choisis ta formule', 'text' => 'On t\'envoie les formules de stand et les modalités en direct.'],
        ['title' => 'Installe ton stand', 'text' => 'Le jour J, ton espace t\'attend. L\'équipe t\'accompagne pour la mise en place.'],
        ['title' => 'Vends & rencontre', 'text' => 'Des milliers de visiteurs, des ateliers, du réseau et de la visibilité sur nos pages.'],
    ];

    private const ACTIVITIES = [
        ['title' => 'Fenou HIGBE', 'description' => '+150 entrepreneurs africains, +2 000 produits uniques, dégustations gratuites — les saveurs authentiques du Bénin et d\'ailleurs.', 'caption' => 'Tous les jours · Place de l\'Amazone', 'image' => '/images/neon-fenou.jpg'],
        ['title' => 'Caravane des Entrepreneurs', 'description' => 'Le coup d\'envoi festif : une caravane parcourt la ville, entrepreneurs et produits en tête.', 'caption' => '27 Oct · Cotonou', 'image' => '/images/caravane.jpg'],
        ['title' => 'Fenou Startup Challenge', 'description' => 'Pitch, mentorat, opportunités de financement — 3 projets primés à l\'issue du concours.', 'caption' => '29 Oct · Grande scène', 'image' => '/images/startup-challenge.jpg'],
        ['title' => 'African Food Challenge', 'description' => 'Un concours culinaire qui valorise la gastronomie africaine et les produits locaux, jugé par des experts.', 'caption' => '30 Oct · Espace dégustation', 'image' => '/images/food-challenge.jpg'],
        ['title' => 'Prestations d\'artistes', 'description' => 'Musique, danse et performances — artistes béninois de renom et talents internationaux.', 'caption' => 'Chaque soir · Grand podium', 'image' => '/images/prestation-artiste.jpg'],
        ['title' => 'Fenou Xwé', 'description' => 'La grande soirée de clôture, festive et immersive, célébrant l\'identité béninoise à travers traditions, gastronomie et culture.', 'caption' => '1er Nov · Soirée de clôture', 'image' => '/images/fenou-xwe-photo.jpg'],
    ];

    public function __invoke()
    {
        $editions = Editions::all();
        $content = Content::page('home');
        $layout = Content::homeLayout();
        $photos = Content::photos();

        // Le programme présenté est celui du Grand Fenou Higbé : une fois
        // passé, la section devient un « retour sur ».
        $grandFenou = collect($editions)->first(fn ($e) => preg_match('/grand fenou higb/i', $e['description'] ?? ''));
        $programmeOver = $grandFenou ? Editions::isOver($grandFenou) : false;

        // « Ce qu'on a vécu » : un onglet par édition passée qui a des photos
        // (la plus récente d'abord) ; à défaut, les photos phares.
        $pastTabs = collect($editions)
            ->filter(fn ($e) => Editions::isOver($e))
            ->map(fn ($e) => [
                'id' => $e['id'],
                'label' => explode(' — ', $e['ville'])[0],
                'sublabel' => Editions::formatMonth($e['date_debut']),
                'href' => "/galerie/{$e['id']}",
                'photos' => Data::photosForEdition($e, $photos),
            ])
            ->filter(fn ($tab) => count($tab['photos']) > 0)
            ->reverse()
            ->values()
            ->all();
        if (! $pastTabs) {
            $pastTabs = [[
                'id' => 'highlights',
                'label' => 'Tour 2026',
                'sublabel' => 'temps forts',
                'href' => '/galerie',
                'photos' => Data::highlightPhotos(),
            ]];
        }

        // Chiffres : ceux de l'admin d'abord, complétés par les valeurs par défaut
        $stats = Content::stats();
        $villes = count(array_unique(array_map(fn ($e) => trim(explode(' — ', $e['ville'])[0]), $editions)));
        $fallbackStats = [...self::FALLBACK_STATS, ['key' => 'ville', 'label' => 'villes sur le Tour 2026', 'valeur' => (string) $villes]];
        $statLabels = mb_strtolower(implode(' | ', array_column($stats, 'label')));
        $displayedStats = array_slice([
            ...$stats,
            ...array_filter($fallbackStats, fn ($s) => ! str_contains($statLabels, $s['key'])),
        ], 0, 8);

        $ventures = array_map(
            [Data::class, 'withVentureDefaults'],
            Content::pickList(Content::page('initiatives'), 'ventures', Data::VENTURES),
        );

        return view('home.index', [
            'content' => $content,
            'chapters' => array_values(array_filter($layout['order'], fn ($key) => ! in_array($key, $layout['hidden'], true))),
            'editions' => $editions,
            'nextEdition' => Editions::next(),
            'programmeOver' => $programmeOver,
            'pastTabs' => $pastTabs,
            'stats' => $displayedStats,
            'partners' => Content::partners(),
            'ventures' => $ventures,
            'conceptItems' => Content::pickList($content, 'concept_items', self::CONCEPT_ITEMS),
            'impactItems' => Content::pickList($content, 'impact_items', self::IMPACT_ITEMS),
            'activities' => Content::pickList($content, 'programme_items', self::ACTIVITIES),
            'exhibitSteps' => Content::pickList($content, 'exposer_steps', self::EXHIBIT_STEPS),
        ]);
    }
}
