<?php

namespace App\Support;

/** Chapitres de la page d'accueil, réordonnables depuis l'admin (Mise en page). */
class HomeLayout
{
    public const LABELS = [
        'chiffres' => 'Chiffres clés',
        'manifeste' => 'Manifeste (citation plein écran)',
        'comment_exposer' => 'Comment exposer (4 étapes)',
        'pourquoi_projet' => 'Pourquoi ce projet',
        'concept' => 'Le concept (qu\'est-ce que le Fenou Higbé)',
        'choix_fort' => 'Un choix fort',
        'impact' => 'Ce que ça change (citation + impact)',
        'programme' => 'Programme du Grand Fenou Higbé',
        'editions_passees' => 'Ce qu\'on a vécu (éditions passées en photos)',
        'fondatrice' => 'Nos initiatives',
        'tour_teaser' => 'Teaser Tour 2026',
        'partenaires' => 'Partenaires',
        'cta_finale' => 'CTA finale',
    ];

    /** L'ordre par défaut est celui de LABELS. */
    public static function defaultOrder(): array
    {
        return array_keys(self::LABELS);
    }

    /**
     * Ordre enregistré, complété avec les chapitres ajoutés depuis (insérés
     * après leur prédécesseur habituel) et nettoyé des clés disparues.
     */
    public static function normalize(?array $stored): array
    {
        $default = self::defaultOrder();
        if (! $stored) {
            return $default;
        }

        $order = array_values(array_filter($stored, fn ($key) => in_array($key, $default, true)));
        foreach ($default as $index => $key) {
            if (in_array($key, $order, true)) {
                continue;
            }
            $insertAt = 0;
            foreach (array_reverse(array_slice($default, 0, $index)) as $previous) {
                $pos = array_search($previous, $order, true);
                if ($pos !== false) {
                    $insertAt = $pos + 1;
                    break;
                }
            }
            array_splice($order, $insertAt, 0, [$key]);
        }

        return $order;
    }
}
