<?php

namespace Tests\Feature;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

/**
 * Parcours du site et de l'admin, avec un Supabase simulé
 * (aucune requête ne part vers le vrai projet).
 */
class SiteTest extends TestCase
{
    private const EDITION = '11111111-2222-3333-4444-555555555555';

    protected function setUp(): void
    {
        parent::setUp();
        config([
            'services.supabase.url' => 'https://exemple.supabase.co',
            'services.supabase.anon_key' => 'cle-de-test',
        ]);
        $this->withoutVite();
    }

    private function fakeSupabase(array $tables = []): void
    {
        Http::fake(function (Request $request) use ($tables) {
            $path = parse_url($request->url(), PHP_URL_PATH);

            return match (true) {
                str_starts_with($path, '/rest/v1/rpc/is_admin') => Http::response('true', 200, ['Content-Type' => 'application/json']),
                str_starts_with($path, '/rest/v1/rpc/') => Http::response('"ok"', 200, ['Content-Type' => 'application/json']),
                str_starts_with($path, '/auth/v1/token') => Http::response([
                    'access_token' => 'jeton', 'refresh_token' => 'renouvellement',
                    'expires_in' => 3600, 'user' => ['email' => 'admin@exemple.com'],
                ]),
                str_starts_with($path, '/storage/v1/object/') => Http::response(['Key' => 'ok']),
                $request->method() === 'GET' => Http::response($tables[basename($path)] ?? []),
                default => Http::response(null, 201),
            };
        });
    }

    private function asAdmin(): static
    {
        return $this->withSession(['supabase' => [
            'access_token' => 'jeton', 'refresh_token' => 'renouvellement',
            'expires_at' => time() + 3600, 'email' => 'admin@exemple.com',
        ]]);
    }

    public function test_les_pages_publiques_s_affichent(): void
    {
        $this->fakeSupabase(['editions' => [[
            'id' => self::EDITION, 'ville' => 'Cotonou', 'date_debut' => '2026-01-10',
            'date_fin' => '2026-01-12', 'description' => null, 'cover_image_url' => null, 'statut' => 'terminee',
        ]]]);

        foreach (['/', '/tour-2026', '/a-venir', '/galerie', '/galerie/'.self::EDITION, '/initiatives', '/contact', '/sitemap.xml', '/robots.txt'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/galerie/inconnue')->assertNotFound();
        $this->get('/page-inexistante')->assertNotFound()->assertSee('Perdu en chemin');
    }

    public function test_sans_supabase_le_site_garde_son_contenu_par_defaut(): void
    {
        config(['services.supabase.url' => '', 'services.supabase.anon_key' => null]);

        $this->get('/')->assertOk()->assertSee('Un marché devenu un mouvement');
        $this->get('/tour-2026')->assertOk()->assertSee('Cotonou');
    }

    public function test_formulaires_publics(): void
    {
        $this->fakeSupabase();

        $this->postJson('/contact', ['nom' => 'Awa', 'email' => 'awa@exemple.com', 'message' => 'Bonjour'])
            ->assertOk()->assertJson(['ok' => true]);
        $this->postJson('/contact', ['nom' => '', 'email' => 'x', 'message' => ''])
            ->assertStatus(400)->assertJson(['error' => 'invalid_fields']);
        $this->postJson('/newsletter', ['email' => 'awa@exemple.com'])->assertOk();
        $this->postJson('/newsletter', ['email' => 'awa@exemple.com', 'site_web' => 'robot'])->assertOk();

        // Le pot de miel n'appelle pas Supabase.
        Http::assertSentCount(2);
    }

    public function test_l_admin_est_protege(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Se connecter');
    }

    public function test_connexion_admin(): void
    {
        $this->fakeSupabase();

        $this->post('/admin/login', ['email' => 'admin@exemple.com', 'password' => 'secret'])
            ->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Vue d\'ensemble');
    }

    public function test_toutes_les_pages_de_l_admin_s_affichent(): void
    {
        $this->fakeSupabase([
            'editions' => [['id' => self::EDITION, 'ville' => 'Cotonou', 'date_debut' => '2026-01-10', 'date_fin' => '2026-01-12', 'description' => 'Grand Fenou Higbé']],
            'edition_photos' => [['id' => 'p1', 'edition_id' => self::EDITION, 'url' => 'https://exemple.com/a.jpg', 'alt' => 'Stand']],
            'partners' => [['id' => 'pa1', 'nom' => 'Partenaire', 'logo_url' => 'https://exemple.com/logo.png']],
            'stats' => [['id' => 's1', 'valeur' => '+500', 'label' => 'exposants']],
            'contact_messages' => [['id' => 'm1', 'nom' => 'Awa', 'email' => 'awa@exemple.com', 'message' => 'Bonjour', 'created_at' => '2026-12-01T10:00:00Z']],
            'newsletter_subscribers' => [['id' => 'n1', 'email' => 'awa@exemple.com']],
            'page_content' => [['section_key' => 'ventures', 'contenu' => ['items' => [['name' => 'Fenou Foods']]]]],
        ]);
        $this->asAdmin();

        foreach (['', '/editions', '/galerie', '/partenaires', '/chiffres', '/messages', '/newsletter', '/contenu', '/mise-en-page'] as $page) {
            $this->get('/admin'.$page)->assertOk();
        }
        foreach (['home', 'initiatives', 'contact', 'galerie', 'tour-2026', 'site'] as $slug) {
            $this->get('/admin/contenu/'.$slug)->assertOk();
        }
        $this->get('/admin/contenu/inconnue')->assertNotFound();
        $this->get('/admin/newsletter.csv')->assertOk()->assertSee('awa@exemple.com');
    }

    public function test_actions_de_l_admin(): void
    {
        $this->fakeSupabase();
        $this->asAdmin();

        $this->from('/admin/editions')->post('/admin/editions', ['ville' => 'Parakou', 'date_debut' => '2027-03-01', 'date_fin' => '2027-03-03'])
            ->assertRedirect('/admin/editions')->assertSessionHasNoErrors();
        $this->from('/admin/editions')->post('/admin/editions', ['ville' => 'Parakou', 'date_debut' => '2027-03-05', 'date_fin' => '2027-03-01'])
            ->assertSessionHasErrors('date_fin');
        $this->put('/admin/editions/'.self::EDITION, ['ville' => 'Parakou', 'date_debut' => '2027-03-01', 'date_fin' => '2027-03-03'])->assertRedirect();
        $this->delete('/admin/editions/'.self::EDITION)->assertRedirect();

        $this->post('/admin/chiffres', ['valeur' => '12', 'label' => 'villes'])->assertRedirect();
        $this->post('/admin/partenaires', ['nom' => 'X', 'logo_url' => 'https://exemple.com/x.png'])->assertRedirect();
        $this->post('/admin/contenu/home/hero', ['title' => 'Nouveau titre'])->assertRedirect();
        $this->post('/admin/contenu/initiatives/ventures/items', ['name' => 'Nouvelle'])->assertRedirect();
        $this->delete('/admin/contenu/initiatives/ventures/items/0')->assertRedirect();
        $this->post('/admin/mise-en-page/manifeste/down')->assertRedirect();
        $this->post('/admin/mise-en-page/manifeste/visibilite')->assertRedirect();
        $this->postJson('/admin/galerie/photos', ['edition_id' => self::EDITION, 'url' => 'https://exemple.com/a.jpg'])->assertOk();

        // Chaque écriture part avec le jeton de l'admin (règles RLS de Supabase).
        Http::assertSent(fn (Request $r) => $r->method() === 'POST'
            && str_contains($r->url(), '/rest/v1/page_content')
            && $r->hasHeader('Authorization', 'Bearer jeton'));
    }

    public function test_envoi_d_image(): void
    {
        $this->fakeSupabase();
        $this->asAdmin();

        // JPEG minimal (1×1 pixel), comme celui que produit la compression du navigateur.
        $jpeg = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
        $image = \Illuminate\Http\UploadedFile::fake()->createWithContent('photo.jpg', $jpeg);
        $this->postJson('/admin/upload', ['image' => $image, 'folder' => 'galerie/'.self::EDITION])
            ->assertOk()->assertJsonPath('url', fn ($url) => str_starts_with($url, 'https://exemple.supabase.co/storage/v1/object/public/site-content/galerie/'));
        $this->postJson('/admin/upload', ['image' => $image, 'folder' => '../secret'])->assertStatus(422);
    }
}
