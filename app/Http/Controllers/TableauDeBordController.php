<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;

/**
 * Aiguillage : redirige chaque utilisateur vers le tableau de bord de son rôle.
 */
class TableauDeBordController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        return redirect()->route(auth()->user()->role->routeTableauDeBord());
    }
}
