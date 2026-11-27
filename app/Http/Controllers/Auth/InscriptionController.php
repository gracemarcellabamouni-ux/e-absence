<?php

namespace App\Http\Controllers\Auth;

use App\Enums\RoleAgent;
use App\Http\Controllers\Controller;
use App\Http\Requests\InscriptionRequest;
use App\Models\Agent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Création de compte agent (cf. cahier des charges, § 5).
 */
class InscriptionController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(InscriptionRequest $request): RedirectResponse
    {
        $agent = Agent::create([
            ...$request->validated(),
            'role' => RoleAgent::AGENT,
        ]);

        Auth::login($agent);
        $request->session()->regenerate();

        return redirect()
            ->route('agent.dashboard')
            ->with('succes', 'Bienvenue '.$agent->nom_complet.', votre compte a bien été créé.');
    }
}
