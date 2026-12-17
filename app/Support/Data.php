<?php

namespace App\Support;

/**
 * Données fixes du site : WhatsApp, réseaux sociaux, initiatives,
 * photos phares et affiche du Tour 2027. Les textes modifiables depuis
 * l'admin remplacent ces valeurs par défaut quand ils sont remplis.
 */
class Data
{
    public const SITE_NAME = 'Fenou Higbé';

    public const SITE_DESCRIPTION = 'Le marché itinérant qui met en lumière les jeunes entrepreneurs africains, chaque mois, dans différentes villes du Bénin.';

    // Depuis novembre 2024, les numéros béninois ont 10 chiffres (« 01 » devant
    // l'ancien numéro). Les liens wa.me doivent utiliser le nouveau format.
    public const WHATSAPP_NUMBER = '2290161016673';

    public const SONITA_WHATSAPP_NUMBER = '2290197351639';

    public const EXPOSANT_MESSAGE = 'Bonjour, je souhaite réserver un stand au prochain Fenou Higbé.';

    public const PARTENAIRE_MESSAGE = 'Bonjour, je souhaite devenir partenaire du Fenou Higbé.';

    public static function whatsapp(?string $message = null, string $number = self::WHATSAPP_NUMBER): string
    {
        $base = "https://wa.me/{$number}";

        return $message ? $base.'?text='.rawurlencode($message) : $base;
    }

    // ── Réseaux sociaux ──────────────────────────────────────────────────

    /** @return array<int, array{platform: string, href: string}> */
    public static function socials(string $who = 'fenou'): array
    {
        $fenou = [
            ['platform' => 'facebook', 'href' => 'https://www.facebook.com/fenouhigbe/'],
            ['platform' => 'tiktok', 'href' => 'https://www.tiktok.com/@fenouhigbe.officiel'],
            ['platform' => 'whatsapp', 'href' => self::whatsapp()],
        ];

        return match ($who) {
            'foods' => [
                ['platform' => 'whatsapp', 'href' => self::whatsapp()],
                ['platform' => 'facebook', 'href' => 'https://www.facebook.com/fenoupackaging'],
            ],
            'moments' => [
                ['platform' => 'tiktok', 'href' => 'https://www.tiktok.com/@fenoumoments'],
                ['platform' => 'youtube', 'href' => 'https://www.youtube.com/@FenouMoments'],
            ],
            'gala' => [
                ['platform' => 'tiktok', 'href' => 'https://www.tiktok.com/@gala.des.fenouloves'],
                ['platform' => 'facebook', 'href' => 'https://www.facebook.com/galadesfenouloves/'],
            ],
            'sonita' => [
                ['platform' => 'facebook', 'href' => 'https://www.facebook.com/sonita.sessi/'],
                ['platform' => 'instagram', 'href' => 'https://www.instagram.com/sonita.bidossessi/'],
                ['platform' => 'tiktok', 'href' => 'https://www.tiktok.com/@mme.maccron'],
                ['platform' => 'linkedin', 'href' => 'https://www.linkedin.com/in/sonita-tossou-0a1413194/'],
                ['platform' => 'whatsapp', 'href' => self::whatsapp(null, self::SONITA_WHATSAPP_NUMBER)],
            ],
            default => $fenou,
        };
    }

    /** Réseaux d'une initiative (les concours utilisent les comptes Fenou Higbé). */
    public static function socialsForVenture(string $name): array
    {
        return match ($name) {
            'Fenou Startup Challenge', 'African Food Challenge', 'Fenou Xwé' => self::socials('fenou'),
            'Fenou Foods & Packaging' => self::socials('foods'),
            'Fenou Moments' => self::socials('moments'),
            'Le Gala des Fenouloves' => self::socials('gala'),
            default => [],
        };
    }

    // ── Initiatives ──────────────────────────────────────────────────────

    public const VENTURES = [
        [
            'name' => 'Fenou Foods & Packaging',
            'gallery' => '/images/initiatives/initiative-foods-packaging.jpg',
            'year' => '2016',
            'category' => 'marque',
            'description' => 'La première startup de Sonita Tossou : réinventer la consommation de l\'igname avec le couscous d\'igname à cuisson express, « Wassa Wassa Tchigan ». Aujourd\'hui, un acteur majeur de l\'agroalimentaire béninois — produits locaux naturels et emballages biodégradables au service de l\'environnement et des agriculteurs.',
            'image' => '/images/initiatives/initiative-foods-packaging.jpg',
        ],
        [
            'name' => 'Fenou Moments',
            'gallery' => '/images/marche-fenou.jpg, /images/prestation-artiste.jpg, /images/neon-fenou.jpg, /images/fenou-xwe-photo.jpg, /images/caravane.jpg',
            'year' => '',
            'category' => 'marque',
            'description' => 'La marque médias du Fenou Higbé : captation photo et vidéo des temps forts de chaque édition, partagée avec toute la communauté.',
            'image' => '/images/initiatives/initiative-fenou-moments.png',
        ],
        [
            'name' => 'Le Gala des Fenouloves',
            'gallery' => '/images/initiatives/gala-fenouloves-v2.png',
            'year' => 'édition 3',
            'category' => 'marque',
            'description' => 'La grande soirée de gala qui célèbre les couples et les belles histoires nées au sein de la communauté entrepreneuriale Fenou.',
            'image' => '/images/initiatives/gala-fenouloves-v2.png',
        ],
        [
            'name' => 'Fenou Startup Challenge',
            'gallery' => '/images/startup-challenge.jpg',
            'year' => '',
            'category' => 'concours',
            'description' => 'Le concours qui repère et récompense les startups les plus prometteuses du marché Fenou Higbé.',
            'image' => '/images/initiatives/initiative-startup-challenge.png',
            'darkImage' => 'true',
            'applyHref' => '/contact',
        ],
        [
            'name' => 'African Food Challenge',
            'gallery' => '/images/food-challenge.jpg',
            'year' => '',
            'category' => 'concours',
            'description' => 'Le concours culinaire qui met à l\'honneur la gastronomie africaine et ses jeunes chefs.',
            'image' => '/images/initiatives/initiative-africa-food-challenge.jpg',
            'applyHref' => 'https://forms.gle/MrbUT4UezGFQQhQS7',
        ],
        [
            'name' => 'Fenou Xwé',
            'gallery' => '/images/fenou-xwe-photo.jpg',
            'year' => '',
            'category' => 'concours',
            'description' => 'La grande fête de clôture du marché Fenou — concerts, animations et ambiance festive pour clore chaque édition en beauté.',
            'image' => '/images/initiatives/initiative-fenou-xwe.png',
            'darkImage' => 'true',
        ],
        [
            'name' => 'agripack.store',
            'year' => '2019',
            'category' => 'autre',
            'description' => 'Une plateforme e-commerce dédiée aux produits locaux, présentée au salon VivaTech à Paris.',
        ],
        [
            'name' => 'Afripreneur',
            'year' => '',
            'category' => 'autre',
            'description' => 'Un programme d\'accompagnement et de mise en réseau qui outille les jeunes entrepreneurs africains — formation, mentorat et visibilité au service de leurs projets.',
        ],
    ];

    /** Complète une initiative saisie dans l'admin avec les valeurs par défaut du même nom. */
    public static function withVentureDefaults(array $venture): array
    {
        foreach (self::VENTURES as $base) {
            if ($base['name'] === ($venture['name'] ?? null)) {
                return array_merge($base, array_filter($venture, fn ($v) => $v !== '' && $v !== null));
            }
        }

        return $venture + ['category' => 'autre'];
    }

    /** Photos « en images » (séparées par des virgules ou des retours à la ligne). */
    public static function ventureGallery(array $venture): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[\n,]/', $venture['gallery'] ?? ''))));
    }

    // ── Photos phares (tant qu'aucune photo n'est ajoutée dans l'admin) ───

    public static function highlightPhotos(): array
    {
        $photos = [
            ['neon-fenou.jpg', 1400, 1743, 'L\'enseigne lumineuse du Fenou Higbé, le soir'],
            ['marche-fenou.jpg', 2200, 1237, 'Foule de visiteurs au marché Fenou Higbé'],
            ['caravane.jpg', 1600, 1067, 'La Caravane des Entrepreneurs dans les rues de Cotonou'],
            ['startup-challenge.jpg', 1600, 1067, 'Pitch sur scène au Fenou Startup Challenge'],
            ['food-challenge.jpg', 1600, 1067, 'Concurrents de l\'African Food Challenge'],
            ['marche-stands-jour.jpg', 2200, 1320, 'Allées de stands en journée'],
            ['prestation-artiste.jpg', 1600, 1067, 'Artiste en concert sur le grand podium'],
            ['fenou-xwe-photo.jpg', 1600, 1067, 'Ambiance de la soirée de clôture Fenou Xwé'],
            ['hero.jpg', 2200, 1209, 'Le public rassemblé devant la statue de l\'Amazone'],
        ];

        return array_map(fn ($p, $i) => [
            'id' => "highlight-{$i}",
            'edition_id' => 'highlights',
            'url' => "/images/{$p[0]}",
            'alt' => $p[3],
            'ordre' => $i,
            'width' => $p[1],
            'height' => $p[2],
        ], $photos, array_keys($photos));
    }

    /**
     * Photos d'une édition : celles de l'admin ; à défaut, pour le Grand
     * Fenou Higbé 2026, les photos phares (elles en sont issues).
     */
    public static function photosForEdition(array $edition, array $allPhotos): array
    {
        $own = array_values(array_filter($allPhotos, fn ($p) => $p['edition_id'] === $edition['id']));
        if ($own) {
            return $own;
        }
        if (str_starts_with($edition['date_debut'], '2026') && preg_match('/grand fenou higb/i', $edition['description'] ?? '')) {
            return self::highlightPhotos();
        }

        return [];
    }

    // ── Affiche du Tour 2027 (page À venir) ──────────────────────────────

    public const TOUR_2027 = [
        ['ville' => 'Bohicon', 'dates' => '11 au 17 Janvier', 'debut' => '2027-01-11', 'fin' => '2027-01-17', 'stand' => true],
        ['ville' => 'Lokossa', 'dates' => '25 au 28 Février', 'debut' => '2027-02-25', 'fin' => '2027-02-28', 'stand' => true],
        ['ville' => 'Porto-Novo', 'dates' => '25 au 28 Mars', 'debut' => '2027-03-25', 'fin' => '2027-03-28', 'stand' => true],
        ['ville' => 'Ouidah', 'dates' => '29 Avril au 02 Mai', 'debut' => '2027-04-29', 'fin' => '2027-05-02', 'stand' => true],
        ['ville' => 'Cotonou', 'details' => ['Gala des FenouLoves Éd.4', 'Thème : Mariage coutumier'], 'dates' => '05 Juin', 'debut' => '2027-06-05', 'fin' => '2027-06-05', 'stand' => false],
        ['ville' => 'Abomey', 'dates' => '08 au 11 Juillet', 'debut' => '2027-07-08', 'fin' => '2027-07-11', 'stand' => true],
        ['ville' => 'Cotonou', 'details' => ['GRAND FENOU HIGBÉ Éd. 5'], 'dates' => '24 au 29 Août', 'debut' => '2027-08-24', 'fin' => '2027-08-29', 'stand' => true, 'phare' => true],
        ['ville' => 'Consommons local', 'dates' => 'Octobre', 'stand' => true],
        ['ville' => 'Sèmè', 'dates' => '22 au 26 Décembre', 'debut' => '2027-12-22', 'fin' => '2027-12-26', 'stand' => true],
    ];
}
