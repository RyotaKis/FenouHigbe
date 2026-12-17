<?php

namespace App\Http\Middleware;

use App\Support\Supabase;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Protège /admin/* : la session Laravel garde le jeton Supabase de
 * l'administrateur, renouvelé avant expiration. Le jeton est ensuite passé
 * à chaque écriture, que les règles RLS de Supabase vérifient elles-mêmes.
 */
class AdminAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        $session = $request->session()->get('supabase');

        if ($session && $session['expires_at'] - 60 < time()) {
            $session = Supabase::make()->refresh($session['refresh_token']);
            $request->session()->put('supabase', $session);
            // L'admin est revérifié à chaque renouvellement (toutes les heures).
            if ($session && ! Supabase::make()->isAdmin($session['access_token'])) {
                $session = null;
            }
        }

        if (! $session) {
            $request->session()->forget('supabase');

            return $request->expectsJson()
                ? response()->json(['error' => 'Session expirée : reconnecte-toi.'], 401)
                : redirect()->route('admin.login');
        }

        $request->attributes->set('token', $session['access_token']);

        return $next($request);
    }
}
