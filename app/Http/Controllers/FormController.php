<?php

namespace App\Http\Controllers;

use App\Support\Supabase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Formulaires publics (contact, newsletter). L'enregistrement passe par
 * les fonctions SQL submit_contact / subscribe_newsletter de Supabase,
 * qui valident et limitent le spam (5 envois / 10 min par adresse IP).
 */
class FormController extends Controller
{
    public function contact(Request $request): JsonResponse
    {
        // Pot de miel : un robot remplit ce champ invisible, un humain jamais.
        if ($request->filled('site_web')) {
            return response()->json(['ok' => true]);
        }

        $data = validator($request->all(), [
            'nom' => 'required|string|max:100',
            'email' => 'required|email|max:254',
            'message' => 'required|string|max:3000',
        ]);
        if ($data->fails()) {
            return response()->json(['error' => 'invalid_fields'], 400);
        }

        $nom = trim($request->input('nom'));
        $email = trim($request->input('email'));
        $message = trim($request->input('message'));

        return $this->callRpc(
            'submit_contact',
            ['p_nom' => $nom, 'p_email' => $email, 'p_message' => $message, 'p_ip' => $request->ip()],
            'invalid_fields',
            fn (Supabase $db) => $db->insert('contact_messages', compact('nom', 'email', 'message')),
        );
    }

    public function newsletter(Request $request): JsonResponse
    {
        if ($request->filled('site_web')) {
            return response()->json(['ok' => true]);
        }

        if (validator($request->all(), ['email' => 'required|email|max:254'])->fails()) {
            return response()->json(['error' => 'invalid_email'], 400);
        }

        $email = trim($request->input('email'));

        return $this->callRpc(
            'subscribe_newsletter',
            ['p_email' => $email, 'p_ip' => $request->ip()],
            'invalid_email',
            fn (Supabase $db) => $db->upsert('newsletter_subscribers', ['email' => $email], 'email', null, true),
        );
    }

    /**
     * @param  callable  $legacyInsert  écriture directe, utilisée seulement tant que la
     *                                  migration supabase/migrations/2026-11-23_securite.sql
     *                                  n'a pas été exécutée (fonction SQL absente)
     */
    private function callRpc(string $function, array $args, string $invalidError, callable $legacyInsert): JsonResponse
    {
        try {
            $db = Supabase::make();
            $response = $db->rpc($function, $args);

            if ($response->failed() && $db->isMissingFunction($response)) {
                $legacyInsert($db);

                return response()->json(['ok' => true]);
            }
        } catch (\Throwable $e) {
            Log::error("Formulaire ({$function}) : {$e->getMessage()}");

            return response()->json(['error' => 'insert_failed'], 500);
        }

        if ($response->failed()) {
            Log::error("Formulaire ({$function}) : ".$response->body());

            return response()->json(['error' => 'insert_failed'], 500);
        }

        return match ($response->json()) {
            'ok' => response()->json(['ok' => true]),
            'rate_limited' => response()->json(['error' => 'rate_limited'], 429),
            default => response()->json(['error' => $invalidError], 400),
        };
    }
}
