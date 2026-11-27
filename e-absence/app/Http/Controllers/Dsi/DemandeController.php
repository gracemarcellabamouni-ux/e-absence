<?php

namespace App\Http\Controllers\Dsi;

use App\Enums\StatutDemande;
use App\Http\Controllers\Controller;
use App\Http\Requests\RefusDemandeRequest;
use App\Models\Demande;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Parcours du DSI : réceptionner les demandes, les accepter ou les refuser
 * avec un motif obligatoire (cf. cahier des charges, § 2 et § 3).
 */
class DemandeController extends Controller
{
    /** Tableau de bord du DSI, centré sur les demandes à traiter. */
    public function dashboard(): View
    {
        return view('dsi.dashboard', [
            'aTraiter' => Demande::enAttente()->with('agent')->oldest()->take(8)->get(),
            'total' => Demande::count(),
            'enAttente' => Demande::enAttente()->count(),
            'acceptees' => Demande::acceptees()->count(),
            'refusees' => Demande::refusees()->count(),
            'traiteesCeMois' => Demande::whereNotNull('traite_le')
                ->whereMonth('traite_le', now()->month)
                ->whereYear('traite_le', now()->year)
                ->count(),
        ]);
    }

    /** Liste complète des demandes, filtrable par statut. */
    public function index(Request $request): View
    {
        $demandes = Demande::with('agent')
            ->filtreStatut($request->query('statut'))
            ->recherche($request->query('q'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('dsi.demandes.index', [
            'demandes' => $demandes,
            'statutActif' => $request->query('statut'),
            'recherche' => $request->query('q'),
        ]);
    }

    public function show(Demande $demande): View
    {
        $demande->load('agent', 'traitePar');

        return view('dsi.demandes.show', compact('demande'));
    }

    /** Accepter une demande en attente. */
    public function accepter(Request $request, Demande $demande): RedirectResponse
    {
        $this->authorize('traiter', $demande);

        $demande->update([
            'statut' => StatutDemande::ACCEPTEE,
            'motif_refus' => null,
            'traite_par' => $request->user()->id,
            'traite_le' => now(),
        ]);

        $demande->agent->notify(new \App\Notifications\DemandeTraiteeNotification($demande));

        return redirect()
            ->route('dsi.demandes.index')
            ->with('succes', 'La demande de '.$demande->agent->nom_complet.' a été acceptée. L\'agent a été notifié.');
    }

    /** Refuser une demande : le motif de refus est obligatoire. */
    public function refuser(RefusDemandeRequest $request, Demande $demande): RedirectResponse
    {
        $this->authorize('traiter', $demande);

        $demande->update([
            'statut' => StatutDemande::REFUSEE,
            'motif_refus' => $request->validated('motif_refus'),
            'traite_par' => $request->user()->id,
            'traite_le' => now(),
        ]);

        $demande->agent->notify(new \App\Notifications\DemandeTraiteeNotification($demande));

        return redirect()
            ->route('dsi.demandes.index')
            ->with('succes', 'La demande de '.$demande->agent->nom_complet.' a été refusée. L\'agent a été notifié.');
    }
}
