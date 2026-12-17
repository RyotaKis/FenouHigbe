<?php

namespace App\Http\Controllers;

use App\Support\Content;
use App\Support\Editions;
use App\Support\HomeLayout;
use App\Support\PageSchema;
use App\Support\Supabase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Panel d'administration. Chaque écriture part avec le jeton de l'admin
 * connecté (RLS Supabase), puis vide le cache des pages publiques.
 */
class AdminController extends Controller
{
    private function db(): Supabase
    {
        return Supabase::make();
    }

    private function token(Request $request): string
    {
        return $request->attributes->get('token');
    }

    /** Lecture fraîche (sans cache) avec le jeton de l'admin. */
    private function read(Request $request, string $table, array $query = []): array
    {
        return $this->db()->select($table, $query, $this->token($request));
    }

    private function saved(string $message = 'Enregistré.'): RedirectResponse
    {
        Content::flush();

        return back()->with('status', $message);
    }

    // ── Connexion ────────────────────────────────────────────────────────

    public function loginForm(Request $request)
    {
        if ($request->session()->has('supabase')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $db = $this->db();

        $session = $db->configured() ? $db->signIn($request->input('email'), $request->input('password')) : null;
        if (! $session) {
            return back()->withInput($request->only('email'))->withErrors(['email' => 'Identifiants invalides.']);
        }
        if (! $db->isAdmin($session['access_token'])) {
            $db->signOut($session['access_token']);

            return back()->withInput($request->only('email'))->withErrors(['email' => 'Ce compte n\'a pas accès à l\'administration.']);
        }

        $request->session()->regenerate();
        $request->session()->put('supabase', $session);

        return redirect()->route('admin.dashboard');
    }

    public function logout(Request $request): RedirectResponse
    {
        if ($session = $request->session()->get('supabase')) {
            $this->db()->signOut($session['access_token']);
        }
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    // ── Tableau de bord ──────────────────────────────────────────────────

    public function dashboard(Request $request)
    {
        $count = fn ($table) => count($this->read($request, $table, ['select' => 'id']));

        return view('admin.dashboard', ['tiles' => [
            'Éditions' => $count('editions'),
            'Partenaires' => $count('partners'),
            'Messages' => $count('contact_messages'),
            'Abonnés newsletter' => $count('newsletter_subscribers'),
        ]]);
    }

    // ── Éditions ─────────────────────────────────────────────────────────

    public function editions(Request $request)
    {
        return view('admin.editions', ['editions' => array_map(
            fn ($e) => $e + ['statut' => Editions::deriveStatus($e['date_debut'], $e['date_fin'])],
            $this->read($request, 'editions', ['order' => 'date_debut.asc']),
        )]);
    }

    private function editionFields(Request $request): array
    {
        $data = $request->validate([
            'ville' => 'required|string|max:200',
            'date_debut' => 'required|date_format:Y-m-d',
            'date_fin' => 'required|date_format:Y-m-d|after_or_equal:date_debut',
            'description' => 'nullable|string|max:1000',
        ], ['date_fin.after_or_equal' => 'La date de fin doit être après la date de début.']);

        return [
            'ville' => trim($data['ville']),
            'date_debut' => $data['date_debut'],
            'date_fin' => $data['date_fin'],
            'description' => trim($data['description'] ?? '') ?: null,
            'statut' => Editions::deriveStatus($data['date_debut'], $data['date_fin']),
        ];
    }

    public function createEdition(Request $request): RedirectResponse
    {
        $this->db()->insert('editions', [$this->editionFields($request) + ['ordre' => 0]], $this->token($request));

        return $this->saved('Édition ajoutée.');
    }

    public function updateEdition(Request $request, string $id): RedirectResponse
    {
        $this->db()->update('editions', ['id' => "eq.{$id}"], $this->editionFields($request), $this->token($request));

        return $this->saved();
    }

    public function deleteEdition(Request $request, string $id): RedirectResponse
    {
        $this->db()->delete('editions', ['id' => "eq.{$id}"], $this->token($request));

        return $this->saved('Édition supprimée.');
    }

    // ── Galerie ──────────────────────────────────────────────────────────

    public function galerie(Request $request)
    {
        return view('admin.galerie', [
            'editions' => $this->read($request, 'editions', ['order' => 'date_debut.asc']),
            'photos' => $this->read($request, 'edition_photos', ['order' => 'created_at.desc']),
        ]);
    }

    public function addPhoto(Request $request): JsonResponse
    {
        $data = $request->validate([
            'edition_id' => 'required|uuid',
            'url' => 'required|url|max:1000',
            'alt' => 'nullable|string|max:200',
        ]);
        $this->db()->insert('edition_photos', [$data + ['ordre' => 0]], $this->token($request));
        Content::flush();

        return response()->json(['ok' => true]);
    }

    public function deletePhoto(Request $request, string $id): RedirectResponse
    {
        $this->db()->delete('edition_photos', ['id' => "eq.{$id}"], $this->token($request));

        return $this->saved('Photo supprimée.');
    }

    /** Image déjà compressée dans le navigateur (sans données EXIF) → Supabase Storage. */
    public function upload(Request $request): JsonResponse
    {
        $request->validate([
            'image' => 'required|file|mimetypes:image/jpeg|max:8192',
            'folder' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9\/_-]+$/i'],
        ]);
        $folder = trim($request->input('folder'), '/');
        abort_if(str_contains($folder, '..'), 422);

        $path = $folder.'/'.now()->format('YmdHis').'-'.Str::lower(Str::random(8)).'.jpg';
        $url = $this->db()->upload($path, $request->file('image')->get(), 'image/jpeg', $this->token($request));

        return response()->json(['url' => $url]);
    }

    // ── Partenaires et chiffres ──────────────────────────────────────────

    public function partenaires(Request $request)
    {
        return view('admin.partenaires', ['partners' => $this->read($request, 'partners', ['order' => 'ordre.asc'])]);
    }

    public function createPartner(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nom' => 'required|string|max:200',
            'logo_url' => 'required|url|max:1000',
            'site_url' => 'nullable|url|max:1000',
        ]);
        $this->db()->insert('partners', [[
            'nom' => trim($data['nom']),
            'logo_url' => $data['logo_url'],
            'site_url' => $data['site_url'] ?? null,
        ]], $this->token($request));

        return $this->saved('Partenaire ajouté.');
    }

    public function deletePartner(Request $request, string $id): RedirectResponse
    {
        $this->db()->delete('partners', ['id' => "eq.{$id}"], $this->token($request));

        return $this->saved('Partenaire supprimé.');
    }

    public function chiffres(Request $request)
    {
        return view('admin.chiffres', ['stats' => $this->read($request, 'stats', ['order' => 'ordre.asc'])]);
    }

    public function createStat(Request $request): RedirectResponse
    {
        $data = $request->validate(['valeur' => 'required|string|max:30', 'label' => 'required|string|max:120']);
        $this->db()->insert('stats', [['valeur' => trim($data['valeur']), 'label' => trim($data['label'])]], $this->token($request));

        return $this->saved('Chiffre ajouté.');
    }

    public function deleteStat(Request $request, string $id): RedirectResponse
    {
        $this->db()->delete('stats', ['id' => "eq.{$id}"], $this->token($request));

        return $this->saved('Chiffre supprimé.');
    }

    // ── Messages et newsletter ───────────────────────────────────────────

    public function messages(Request $request)
    {
        return view('admin.messages', ['messages' => $this->read($request, 'contact_messages', ['order' => 'created_at.desc', 'limit' => 500])]);
    }

    public function newsletter(Request $request)
    {
        return view('admin.newsletter', ['subscribers' => $this->read($request, 'newsletter_subscribers', ['order' => 'created_at.desc', 'limit' => 5000])]);
    }

    public function newsletterCsv(Request $request)
    {
        $emails = array_column($this->read($request, 'newsletter_subscribers', ['order' => 'created_at.desc', 'limit' => 5000]), 'email');

        return response(implode("\n", array_merge(['email'], $emails))."\n", 200, [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="newsletter-fenou-higbe.csv"',
        ]);
    }

    // ── Contenu des pages ────────────────────────────────────────────────

    public function contenu()
    {
        return view('admin.contenu', ['pages' => PageSchema::pages()]);
    }

    /** Contenu enregistré d'une page, sans cache (section_key ⇒ contenu). */
    private function pageContent(Request $request, string $slug): array
    {
        $rows = $this->read($request, 'page_content', ['page_slug' => "eq.{$slug}"]);

        return array_column($rows, 'contenu', 'section_key');
    }

    private function saveSection(Request $request, string $slug, string $key, array $contenu): void
    {
        $this->db()->upsert('page_content', [
            'page_slug' => $slug,
            'section_key' => $key,
            'contenu' => (object) $contenu,
            'updated_at' => now()->toIso8601String(),
        ], 'page_slug,section_key', $this->token($request));
    }

    public function contenuPage(Request $request, string $slug)
    {
        $page = PageSchema::page($slug);
        abort_unless($page, 404);

        return view('admin.contenu-page', ['page' => $page, 'content' => $this->pageContent($request, $slug)]);
    }

    /** Champs vides ignorés : le site garde alors son contenu par défaut. */
    private function filledFields(Request $request, array $fields): array
    {
        $values = [];
        foreach ($fields as $field) {
            $value = trim((string) $request->input($field['key'], ''));
            if ($value !== '') {
                $values[$field['key']] = mb_substr($value, 0, 5000);
            }
        }

        return $values;
    }

    public function saveContent(Request $request, string $slug, string $key): RedirectResponse
    {
        $section = PageSchema::section($slug, $key);
        abort_unless($section && $section['kind'] === 'single', 404);

        $this->saveSection($request, $slug, $key, $this->filledFields($request, $section['fields']));

        return $this->saved();
    }

    public function addItem(Request $request, string $slug, string $key): RedirectResponse
    {
        $section = PageSchema::section($slug, $key);
        abort_unless($section && $section['kind'] === 'list', 404);

        $item = $this->filledFields($request, $section['fields']);
        if (! $item) {
            return back()->withErrors(['item' => 'Remplis au moins un champ.']);
        }
        $items = $this->pageContent($request, $slug)[$key]['items'] ?? [];
        $items[] = $item;
        $this->saveSection($request, $slug, $key, ['items' => $items]);

        return $this->saved('Élément ajouté.');
    }

    public function deleteItem(Request $request, string $slug, string $key, int $index): RedirectResponse
    {
        abort_unless(PageSchema::section($slug, $key), 404);

        $items = $this->pageContent($request, $slug)[$key]['items'] ?? [];
        array_splice($items, $index, 1);
        $this->saveSection($request, $slug, $key, ['items' => array_values($items)]);

        return $this->saved('Élément supprimé.');
    }

    // ── Mise en page de l'accueil ────────────────────────────────────────

    private function layout(Request $request): array
    {
        $raw = $this->pageContent($request, 'home')['_layout'] ?? [];

        return ['order' => HomeLayout::normalize($raw['order'] ?? null), 'hidden' => $raw['hidden'] ?? []];
    }

    public function miseEnPage(Request $request)
    {
        return view('admin.mise-en-page', ['layout' => $this->layout($request)]);
    }

    public function moveChapter(Request $request, string $key, string $direction): RedirectResponse
    {
        $layout = $this->layout($request);
        $index = array_search($key, $layout['order'], true);
        $target = $direction === 'up' ? $index - 1 : $index + 1;
        if ($index !== false && isset($layout['order'][$target])) {
            [$layout['order'][$index], $layout['order'][$target]] = [$layout['order'][$target], $layout['order'][$index]];
            $this->saveSection($request, 'home', '_layout', $layout);
        }

        return $this->saved();
    }

    public function toggleChapter(Request $request, string $key): RedirectResponse
    {
        abort_unless(array_key_exists($key, HomeLayout::LABELS), 404);
        $layout = $this->layout($request);
        $layout['hidden'] = in_array($key, $layout['hidden'], true)
            ? array_values(array_diff($layout['hidden'], [$key]))
            : [...$layout['hidden'], $key];
        $this->saveSection($request, 'home', '_layout', $layout);

        return $this->saved();
    }
}
