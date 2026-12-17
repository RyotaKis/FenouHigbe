<?php

namespace App\Support;

use Carbon\CarbonImmutable;

/**
 * Éditions du Tour. Le statut (à venir / en cours / terminée) est toujours
 * recalculé d'après les dates, à l'heure de Cotonou (UTC+1).
 */
class Editions
{
    private const TZ = 'Africa/Porto-Novo';

    /**
     * Calendrier affiché tant que la table « editions » est vide dans
     * Supabase. Dès qu'une édition est saisie dans l'admin, la base fait foi.
     */
    private const FALLBACK = [
        ['fallback-cotonou-fev', 'Cotonou', '2026-02-05', '2026-02-08', 'Festival de la Jeunesse et de la Musique (FEJEM 4).'],
        ['fallback-porto-novo', 'Porto-Novo', '2026-04-02', '2026-04-06', null],
        ['fallback-abomey', 'Abomey', '2026-05-07', '2026-05-10', null],
        ['fallback-ouidah', 'Ouidah', '2026-06-25', '2026-06-28', null],
        ['fallback-parakou', 'Parakou', '2026-07-16', '2026-07-19', null],
        ['fallback-bohicon', 'Bohicon', '2026-08-13', '2026-08-16', null],
        ['fallback-grand-fenou-higbe', 'Cotonou — Place de l\'Amazone', '2026-10-27', '2026-11-01', 'Grand Fenou Higbé, 4ème édition — le rendez-vous phare de l\'année.'],
        ['fallback-marche-noel', 'Cotonou — Palais des Congrès', '2026-12-22', '2026-12-25', 'Le Marché de Noël, 3ème édition.'],
        // Tour 2027
        ['fallback-2027-bohicon', 'Bohicon', '2027-01-11', '2027-01-17', null],
        ['fallback-2027-lokossa', 'Lokossa', '2027-02-25', '2027-02-28', null],
        ['fallback-2027-porto-novo', 'Porto-Novo', '2027-03-25', '2027-03-28', null],
        ['fallback-2027-ouidah', 'Ouidah', '2027-04-29', '2027-05-02', null],
        ['fallback-2027-abomey', 'Abomey', '2027-07-08', '2027-07-11', null],
        ['fallback-2027-grand-fenou', 'Cotonou', '2027-08-24', '2027-08-29', 'Grand Fenou Higbé, 5ème édition — le rendez-vous phare de l\'année.'],
        ['fallback-2027-seme', 'Sèmè', '2027-12-22', '2027-12-26', null],
    ];

    public static function now(): CarbonImmutable
    {
        return CarbonImmutable::now(self::TZ);
    }

    public static function start(string $date): CarbonImmutable
    {
        return CarbonImmutable::parse("{$date} 00:00:00", self::TZ);
    }

    public static function end(string $date): CarbonImmutable
    {
        return CarbonImmutable::parse("{$date} 23:59:59", self::TZ);
    }

    public static function deriveStatus(string $debut, string $fin): string
    {
        $now = self::now();
        if ($now->lt(self::start($debut))) {
            return 'a_venir';
        }

        return $now->gt(self::end($fin)) ? 'terminee' : 'en_cours';
    }

    public static function isOver(array $edition): bool
    {
        return self::now()->gt(self::end($edition['date_fin']));
    }

    public static function isRunning(array $edition): bool
    {
        $now = self::now();

        return $now->gte(self::start($edition['date_debut'])) && $now->lte(self::end($edition['date_fin']));
    }

    public static function fallback(): array
    {
        return array_map(fn ($e, $i) => [
            'id' => $e[0],
            'ville' => $e[1],
            'date_debut' => $e[2],
            'date_fin' => $e[3],
            'description' => $e[4],
            'cover_image_url' => null,
            'ordre' => $i + 1,
        ], self::FALLBACK, array_keys(self::FALLBACK));
    }

    /** Éditions réellement enregistrées dans Supabase (pour l'admin). */
    public static function stored(): array
    {
        return self::withStatus(Content::remember('editions', fn (Supabase $db) => $db->select('editions', [
            'order' => 'date_debut.asc',
        ])));
    }

    /** Toutes les éditions triées par date, base ou calendrier de secours. */
    public static function all(): array
    {
        $stored = self::stored();

        return $stored ?: self::withStatus(self::fallback());
    }

    /** Prochaine édition (en cours ou à venir). */
    public static function next(): ?array
    {
        foreach (self::all() as $edition) {
            if (! self::isOver($edition)) {
                return $edition;
            }
        }

        return null;
    }

    public static function find(string $id): ?array
    {
        foreach (self::all() as $edition) {
            if ($edition['id'] === $id) {
                return $edition;
            }
        }

        return null;
    }

    private static function withStatus(array $editions): array
    {
        return array_map(fn ($e) => ['statut' => self::deriveStatus($e['date_debut'], $e['date_fin'])] + $e, $editions);
    }

    // ── Affichage des dates en français ──────────────────────────────────

    /** « 22 déc. » */
    public static function formatDay(string $date): string
    {
        return self::start($date)->locale('fr')->isoFormat('D MMM');
    }

    /** « 22 décembre 2026 » ou, sans l'année, « 22 décembre ». */
    public static function formatDate(string $date, bool $withYear = true): string
    {
        return self::start($date)->locale('fr')->isoFormat($withYear ? 'D MMMM YYYY' : 'D MMMM');
    }

    /** « déc. 2026 » */
    public static function formatMonth(string $date): string
    {
        return self::start($date)->locale('fr')->isoFormat('MMM YYYY');
    }

    /** « 22 – 25 décembre 2026 », « 27 oct. – 1 nov. 2026 »… */
    public static function formatRange(string $debut, string $fin): string
    {
        $d = self::start($debut)->locale('fr');
        $f = self::start($fin)->locale('fr');

        if ($d->isSameDay($f)) {
            return $d->isoFormat('D MMMM YYYY');
        }
        if ($d->isSameMonth($f)) {
            return $d->isoFormat('D').' – '.$f->isoFormat('D MMMM YYYY');
        }
        if ($d->isSameYear($f)) {
            return $d->isoFormat('D MMMM').' – '.$f->isoFormat('D MMMM YYYY');
        }

        return $d->isoFormat('D MMMM YYYY').' – '.$f->isoFormat('D MMMM YYYY');
    }
}
