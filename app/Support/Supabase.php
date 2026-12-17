<?php

namespace App\Support;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Accès à Supabase par son API HTTPS (PostgREST, Auth, Storage).
 *
 * Pas de connexion Postgres directe : les hébergements mutualisés n'ont
 * souvent ni l'extension pdo_pgsql ni les ports 5432/6543 ouverts en
 * sortie. On utilise la clé publique (anon) ; les droits d'écriture sont
 * donnés par le jeton de l'administrateur connecté et les règles RLS déjà
 * en place dans la base (fonction is_admin()).
 */
class Supabase
{
    public function __construct(
        private readonly ?string $url,
        private readonly ?string $anonKey,
    ) {}

    public static function make(): self
    {
        return new self(
            rtrim((string) config('services.supabase.url'), '/') ?: null,
            config('services.supabase.anon_key') ?: null,
        );
    }

    public function configured(): bool
    {
        return (bool) ($this->url && $this->anonKey);
    }

    /** Requête vers Supabase, avec le jeton de l'admin s'il est fourni. */
    private function http(?string $accessToken = null): PendingRequest
    {
        if (! $this->configured()) {
            throw new RuntimeException('Supabase n\'est pas configuré (SUPABASE_URL / SUPABASE_ANON_KEY dans .env).');
        }

        return Http::baseUrl($this->url)
            ->timeout(10)
            ->acceptJson()
            ->withHeaders([
                'apikey' => $this->anonKey,
                'Authorization' => 'Bearer '.($accessToken ?: $this->anonKey),
            ]);
    }

    // ── Lecture / écriture des tables (PostgREST) ────────────────────────

    /**
     * Lignes d'une table. $query suit la syntaxe PostgREST, par exemple
     * ['select' => '*', 'actif' => 'eq.true', 'order' => 'ordre.asc'].
     *
     * @return array<int, array<string, mixed>>
     */
    public function select(string $table, array $query = [], ?string $token = null): array
    {
        $response = $this->http($token)->get("/rest/v1/{$table}", ['select' => '*'] + $query);
        $this->ensureOk($response, "Lecture de {$table}");

        return $response->json() ?? [];
    }

    public function insert(string $table, array $rows, ?string $token = null): void
    {
        $response = $this->http($token)
            ->withHeaders(['Prefer' => 'return=minimal'])
            ->post("/rest/v1/{$table}", $rows);
        $this->ensureOk($response, "Ajout dans {$table}");
    }

    /** Insère ou met à jour selon la contrainte d'unicité $onConflict. */
    public function upsert(string $table, array $row, string $onConflict, ?string $token = null, bool $ignoreDuplicates = false): void
    {
        $resolution = $ignoreDuplicates ? 'ignore-duplicates' : 'merge-duplicates';
        $response = $this->http($token)
            ->withHeaders(['Prefer' => "resolution={$resolution},return=minimal"])
            ->post("/rest/v1/{$table}?on_conflict={$onConflict}", $row);
        $this->ensureOk($response, 'Enregistrement du contenu');
    }

    public function update(string $table, array $filters, array $values, string $token): void
    {
        $response = $this->http($token)
            ->withHeaders(['Prefer' => 'return=minimal'])
            ->withQueryParameters($filters)
            ->patch("/rest/v1/{$table}", $values);
        $this->ensureOk($response, "Modification dans {$table}");
    }

    public function delete(string $table, array $filters, string $token): void
    {
        $response = $this->http($token)
            ->withHeaders(['Prefer' => 'return=minimal'])
            ->withQueryParameters($filters)
            ->delete("/rest/v1/{$table}");
        $this->ensureOk($response, "Suppression dans {$table}");
    }

    /** Appelle une fonction SQL. Renvoie la réponse brute pour gérer ses erreurs. */
    public function rpc(string $function, array $args = [], ?string $token = null): Response
    {
        return $this->http($token)->post("/rest/v1/rpc/{$function}", (object) $args);
    }

    // ── Connexion des administrateurs (Supabase Auth) ────────────────────

    /** @return array{access_token: string, refresh_token: string, expires_at: int}|null */
    public function signIn(string $email, string $password): ?array
    {
        $response = $this->http()->post('/auth/v1/token?grant_type=password', [
            'email' => $email,
            'password' => $password,
        ]);

        return $response->successful() ? $this->session($response->json()) : null;
    }

    /** @return array{access_token: string, refresh_token: string, expires_at: int}|null */
    public function refresh(string $refreshToken): ?array
    {
        $response = $this->http()->post('/auth/v1/token?grant_type=refresh_token', [
            'refresh_token' => $refreshToken,
        ]);

        return $response->successful() ? $this->session($response->json()) : null;
    }

    public function signOut(string $accessToken): void
    {
        try {
            $this->http($accessToken)->post('/auth/v1/logout');
        } catch (\Throwable) {
            // La session locale est effacée de toute façon.
        }
    }

    /**
     * Le compte est-il administrateur (table admins) ? Tant que la
     * migration supabase/migrations/2026-11-23_securite.sql n'est pas
     * passée, la fonction is_admin n'existe pas : tout compte connecté
     * reste admin, comme sur l'ancien site.
     */
    public function isAdmin(string $accessToken): bool
    {
        $response = $this->rpc('is_admin', [], $accessToken);
        if ($response->successful()) {
            return $response->json() === true;
        }

        return $this->isMissingFunction($response);
    }

    public function isMissingFunction(Response $response): bool
    {
        return in_array($response->json('code'), ['PGRST202', '42883'], true);
    }

    private function session(array $data): array
    {
        return [
            'access_token' => $data['access_token'],
            'refresh_token' => $data['refresh_token'],
            'expires_at' => time() + (int) ($data['expires_in'] ?? 3600),
            'email' => $data['user']['email'] ?? null,
        ];
    }

    // ── Images (Supabase Storage, bucket public « site-content ») ─────────

    /** Envoie un fichier et renvoie son adresse publique. */
    public function upload(string $path, string $contents, string $mime, string $token): string
    {
        $response = $this->http($token)
            ->withHeaders(['x-upsert' => 'false'])
            ->withBody($contents, $mime)
            ->post("/storage/v1/object/site-content/{$path}");
        $this->ensureOk($response, 'Envoi de l\'image');

        return "{$this->url}/storage/v1/object/public/site-content/{$path}";
    }

    private function ensureOk(Response $response, string $action): void
    {
        if ($response->failed()) {
            $message = $response->json('message') ?? $response->json('error_description') ?? $response->body();
            throw new RuntimeException("{$action} : échec ({$message}).");
        }
    }
}
