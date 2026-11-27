<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Restreint l'accès d'une route à un ou plusieurs rôles.
 * Usage : ->middleware('role:dsi') ou ->middleware('role:dsi,secretaire')
 */
class VerifierRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $agent = $request->user();

        if (! $agent) {
            return redirect()->route('login');
        }

        if (! in_array($agent->role->value, $roles, true)) {
            abort(403, "Vous n'avez pas les droits nécessaires pour accéder à cette page.");
        }

        return $next($request);
    }
}
