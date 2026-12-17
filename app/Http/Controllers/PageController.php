<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\Data;
use App\Support\Editions;

class PageController extends Controller
{
    public function tour()
    {
        // Le calendrier 2027 a sa propre page (/a-venir).
        $editions = array_values(array_filter(Editions::all(), fn ($e) => str_starts_with($e['date_debut'], '2026')));

        return view('pages.tour', [
            'hero' => Content::page('tour-2026')['hero'] ?? null,
            'editions' => $editions,
            'photos' => Content::photos(),
        ]);
    }

    public function aVenir()
    {
        return view('pages.a-venir');
    }

    public function galerie()
    {
        $photos = Content::photos();

        // Éditions passées, la plus récente d'abord, chacune avec ses photos.
        $albums = collect(Editions::all())
            ->filter(fn ($e) => Editions::isOver($e))
            ->reverse()
            ->map(fn ($e) => ['edition' => $e, 'photos' => Data::photosForEdition($e, $photos)])
            ->values()
            ->all();

        return view('pages.galerie', [
            'hero' => Content::page('galerie')['hero'] ?? null,
            'albums' => $albums,
        ]);
    }

    public function galerieEdition(string $id)
    {
        $edition = Editions::find($id);
        abort_unless($edition, 404);

        return view('pages.galerie-edition', [
            'edition' => $edition,
            'photos' => Data::photosForEdition($edition, Content::photos($id)),
        ]);
    }

    public function initiatives()
    {
        $content = Content::page('initiatives');
        $ventures = array_map(function ($venture) {
            $venture = Data::withVentureDefaults($venture);

            return [
                'name' => $venture['name'] ?? '',
                'year' => $venture['year'] ?? '',
                'category' => in_array($venture['category'] ?? '', ['marque', 'concours'], true) ? $venture['category'] : 'autre',
                'description' => $venture['description'] ?? '',
                'image' => $venture['image'] ?? null,
                'darkImage' => ($venture['darkImage'] ?? '') === 'true',
                'applyHref' => $venture['applyHref'] ?? null,
                'gallery' => Data::ventureGallery($venture),
                'socials' => Data::socialsForVenture($venture['name'] ?? ''),
            ];
        }, Content::pickList($content, 'ventures', Data::VENTURES));

        return view('pages.initiatives', [
            'hero' => $content['hero'] ?? null,
            'ventures' => $ventures,
        ]);
    }

    public function contact()
    {
        return view('pages.contact', ['content' => Content::page('contact')]);
    }

    public function sitemap()
    {
        $paths = ['/', '/tour-2026', '/a-venir', '/galerie', '/initiatives', '/contact'];
        foreach (Editions::all() as $edition) {
            if (Editions::isOver($edition)) {
                $paths[] = "/galerie/{$edition['id']}";
            }
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
        foreach ($paths as $path) {
            $freq = $path === '/' ? 'weekly' : 'monthly';
            $xml .= '  <url><loc>'.e(url($path))."</loc><changefreq>{$freq}</changefreq></url>\n";
        }

        return response($xml.'</urlset>'."\n")->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        return response("User-agent: *\nAllow: /\nDisallow: /admin\n\nSitemap: ".url('/sitemap.xml')."\n")
            ->header('Content-Type', 'text/plain');
    }
}
