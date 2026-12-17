<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

/**
 * Lecture du contenu public (textes de l'admin, chiffres, partenaires,
 * photos). Chaque lecture est gardée 5 minutes en cache pour ne pas
 * interroger Supabase à chaque visite ; l'admin vide le cache après
 * chaque modification. Sans Supabase, tout renvoie un contenu vide et
 * les pages affichent leurs textes par défaut.
 */
class Content
{
    public const TTL = 300;

    /** Lecture mise en cache ; [] en cas d'erreur (site jamais bloqué). */
    public static function remember(string $key, callable $read): array
    {
        return Cache::remember("fh:{$key}", self::TTL, function () use ($key, $read) {
            try {
                $supabase = Supabase::make();

                return $supabase->configured() ? $read($supabase) : [];
            } catch (\Throwable $e) {
                Log::warning("Supabase ({$key}) : {$e->getMessage()}");

                return [];
            }
        });
    }

    public static function flush(): void
    {
        Cache::flush();
    }

    // ── Textes éditables (table page_content) ────────────────────────────

    /** @return array<string, array<string, mixed>> section_key => contenu */
    public static function page(string $slug): array
    {
        return self::remember("page:{$slug}", function (Supabase $db) use ($slug) {
            $map = [];
            foreach ($db->select('page_content', ['select' => 'section_key,contenu', 'page_slug' => "eq.{$slug}"]) as $row) {
                $map[$row['section_key']] = $row['contenu'] ?? [];
            }

            return $map;
        });
    }

    /** section[key] si rempli dans l'admin, sinon la valeur par défaut. */
    public static function pick(?array $section, string $key, string $fallback): string
    {
        $value = $section[$key] ?? null;

        return is_string($value) && trim($value) !== '' ? $value : $fallback;
    }

    /** Éléments d'une section « liste » (contenu.items), sinon les valeurs par défaut. */
    public static function pickList(array $content, string $sectionKey, array $fallback): array
    {
        $items = $content[$sectionKey]['items'] ?? null;

        return is_array($items) && count($items) > 0 ? $items : $fallback;
    }

    /** @return array{header: string, footer: string} */
    public static function logos(): array
    {
        $logos = self::page('site')['logos'] ?? null;

        return [
            'header' => self::pick($logos, 'logo_header', '/logo/fenou-higbe-dark.png'),
            'footer' => self::pick($logos, 'logo_footer', '/logo/fenou-higbe-white.png'),
        ];
    }

    /**
     * Ordre et visibilité des chapitres de l'accueil (admin → Mise en page).
     *
     * @return array{order: string[], hidden: string[]}
     */
    public static function homeLayout(): array
    {
        $raw = self::page('home')['_layout'] ?? [];

        return [
            'order' => HomeLayout::normalize($raw['order'] ?? null),
            'hidden' => $raw['hidden'] ?? [],
        ];
    }

    // ── Autres tables publiques ──────────────────────────────────────────

    public static function partners(): array
    {
        return self::remember('partners', fn (Supabase $db) => $db->select('partners', [
            'actif' => 'eq.true',
            'order' => 'ordre.asc',
        ]));
    }

    public static function stats(): array
    {
        return self::remember('stats', fn (Supabase $db) => $db->select('stats', ['order' => 'ordre.asc']));
    }

    /** Photos de toutes les éditions (ou d'une seule). */
    public static function photos(?string $editionId = null): array
    {
        $query = ['order' => 'ordre.asc'];
        if ($editionId) {
            $query['edition_id'] = "eq.{$editionId}";
        }

        return self::remember('photos:'.($editionId ?? 'all'), fn (Supabase $db) => $db->select('edition_photos', $query));
    }
}
