<?php

namespace App\Support;

/**
 * Sections modifiables de chaque page, dans l'admin (Contenu des pages).
 * Une section « single » a des champs ; une section « list » a des éléments
 * (stockés dans contenu.items). Types de champ : text, textarea, image.
 */
class PageSchema
{
    private static function f(string $key, string $label, string $type = 'text'): array
    {
        return compact('key', 'label', 'type');
    }

    private static function single(string $key, string $label, array $fields): array
    {
        return ['key' => $key, 'label' => $label, 'kind' => 'single', 'fields' => $fields];
    }

    private static function list(string $key, string $label, string $itemLabel, array $itemFields): array
    {
        return ['key' => $key, 'label' => $label, 'kind' => 'list', 'itemLabel' => $itemLabel, 'fields' => $itemFields];
    }

    private static function hero(): array
    {
        return [self::f('eyebrow', 'Sur-titre'), self::f('title', 'Titre'), self::f('intro', 'Intro', 'textarea')];
    }

    private static function heading(bool $withIntro = true): array
    {
        return array_slice(self::hero(), 0, $withIntro ? 3 : 2);
    }

    public static function pages(): array
    {
        return [
            [
                'slug' => 'home',
                'label' => 'Accueil',
                'sections' => [
                    self::single('hero', 'Hero', [
                        self::f('eyebrow', 'Sur-titre'),
                        self::f('subtitle', 'Sous-titre', 'textarea'),
                        self::f('image', 'Image de fond', 'image'),
                    ]),
                    self::single('manifeste', 'Manifeste (citation plein écran)', [self::f('quote', 'Citation', 'textarea')]),
                    self::single('comment_exposer', 'Comment exposer (4 étapes)', self::heading()),
                    self::list('exposer_steps', 'Comment exposer — étapes', 'Étape', [
                        self::f('title', 'Titre'), self::f('text', 'Texte', 'textarea'),
                    ]),
                    self::single('pourquoi_projet', 'Pourquoi ce projet', [
                        ...self::heading(), self::f('body', 'Texte', 'textarea'), self::f('image', 'Image', 'image'),
                    ]),
                    self::single('choix_fort', 'Un choix fort', [
                        ...self::heading(), self::f('body', 'Texte', 'textarea'), self::f('image', 'Image', 'image'),
                    ]),
                    self::list('concept_items', 'Le concept — points listés (01 à 06...)', 'Point', [
                        self::f('title', 'Titre'), self::f('text', 'Texte', 'textarea'),
                    ]),
                    self::single('impact_quote', 'Citation (bandeau or)', [self::f('quote', 'Citation', 'textarea')]),
                    self::single('impact', 'Ce que ça change', [
                        ...self::heading(),
                        self::f('testimonial_quote', 'Témoignage', 'textarea'),
                        self::f('testimonial_author', 'Auteur du témoignage'),
                    ]),
                    self::list('impact_items', 'Ce que ça change — liste à puces', 'Élément', [self::f('text', 'Texte', 'textarea')]),
                    self::single('programme', 'Programme du Grand Fenou Higbé', [
                        self::f('eyebrow', 'Sur-titre (dates / lieu)'), self::f('title', 'Titre'), self::f('intro', 'Intro', 'textarea'),
                    ]),
                    self::list('programme_items', 'Programme — activités', 'Activité', [
                        self::f('title', 'Titre'), self::f('description', 'Description', 'textarea'), self::f('caption', 'Légende (date / lieu)'),
                    ]),
                    self::single('editions_passees', 'Ce qu\'on a vécu (éditions passées)', self::heading()),
                    self::single('fondatrice', 'Nos initiatives', self::heading()),
                    self::single('tour_teaser', 'Teaser Tour 2026', self::heading()),
                    self::single('partenaires', 'Partenaires', self::heading()),
                    self::single('cta_finale', 'CTA finale', self::heading(false)),
                ],
            ],
            [
                'slug' => 'initiatives',
                'label' => 'Initiatives & Filiales',
                'sections' => [
                    self::single('hero', 'Introduction', self::hero()),
                    self::list('ventures', 'Filiales / initiatives', 'Filiale', [
                        self::f('name', 'Nom'),
                        self::f('year', 'Année'),
                        self::f('description', 'Description', 'textarea'),
                        self::f('gallery', 'Photos « en images » (adresses, une par ligne)', 'textarea'),
                    ]),
                    self::single('bio', 'Biographie de la fondatrice', [
                        ...self::heading(), self::f('footer_text', 'Texte de fin', 'textarea'), self::f('image', 'Portrait', 'image'),
                    ]),
                    self::list('milestones', 'Biographie — jalons', 'Jalon', [self::f('year', 'Année'), self::f('text', 'Texte', 'textarea')]),
                ],
            ],
            [
                'slug' => 'contact',
                'label' => 'Contact',
                'sections' => [
                    self::single('hero', 'Introduction', self::hero()),
                    self::single('coordonnees', 'Coordonnées', [
                        self::f('telephone', 'Téléphone'), self::f('email', 'Email'), self::f('reseaux', 'Réseaux sociaux'),
                    ]),
                ],
            ],
            ['slug' => 'galerie', 'label' => 'Galerie', 'sections' => [self::single('hero', 'Introduction', self::hero())]],
            ['slug' => 'tour-2026', 'label' => 'Tour 2026', 'sections' => [self::single('hero', 'Introduction', self::hero())]],
            [
                'slug' => 'site',
                'label' => 'Réglages globaux (logo)',
                'sections' => [
                    self::single('logos', 'Logo de la marque', [
                        self::f('logo_header', 'Logo sur fond clair (header, admin, connexion)', 'image'),
                        self::f('logo_footer', 'Logo sur fond sombre (pied de page, page 404)', 'image'),
                    ]),
                ],
            ],
        ];
    }

    public static function page(string $slug): ?array
    {
        foreach (self::pages() as $page) {
            if ($page['slug'] === $slug) {
                return $page;
            }
        }

        return null;
    }

    public static function section(string $slug, string $key): ?array
    {
        foreach (self::page($slug)['sections'] ?? [] as $section) {
            if ($section['key'] === $key) {
                return $section;
            }
        }

        return null;
    }
}
