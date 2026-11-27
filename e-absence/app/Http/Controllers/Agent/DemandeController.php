<?php

namespace App\Http\Controllers\Agent;

use App\Enums\MotifAbsence;
use App\Enums\StatutDemande;
use App\Http\Controllers\Controller;
use App\Http\Requests\DemandeRequest;
use App\Models\Demande;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Parcours de l'agent : créer, modifier, supprimer et suivre ses demandes
 * (cf. cahier des charges, § 2 et § 3).
 */
class DemandeController extends Controller
{
    /** Tableau de bord de l'agent : demande en cours + compteurs. */
    public function dashboard(Request $request): View
    {
        $agent = $request->user();

        return view('agent.dashboard', [
            'enCours' => $agent->demandes()->enAttente()->latest()->first(),
            'total' => $agent->demandes()->count(),
            'enAttente' => $agent->demandes()->enAttente()->count(),
            'acceptees' => $agent->demandes()->acceptees()->count(),
            'refusees' => $agent->demandes()->refusees()->count(),
            'dernieres' => $agent->demandes()->latest()->take(5)->get(),
        ]);
    }

    /** Historique des demandes de l'agent. */
    public function index(Request $request): View
    {
        $demandes = $request->user()
            ->demandes()
            ->filtreStatut($request->query('statut'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('agent.demandes.index', [
            'demandes' => $demandes,
            'statutActif' => $request->query('statut'),
        ]);
    }

    public function create(): View
    {
        return view('agent.demandes.create', [
            'motifs' => MotifAbsence::cases(),
        ]);
    }

    public function store(DemandeRequest $request): RedirectResponse
    {
        $donnees = $request->validated();
        $donnees['agent_id'] = $request->user()->id;
        $donnees['statut'] = StatutDemande::EN_ATTENTE;

        if ($request->hasFile('justificatif')) {
            $donnees['justificatif'] = $request->file('justificatif')
                ->store('justificatifs', 'public');
        }

        $demande = Demande::create($donnees);

        return redirect()
            ->route('agent.demandes.show', $demande)
            ->with('succes', 'Votre demande a été transmise au DSI. Elle est désormais « En attente ».');
    }

    public function show(Demande $demande): View
    {
        $this->authorize('view', $demande);

        return view('agent.demandes.show', compact('demande'));
    }

    public function edit(Demande $demande): View
    {
        $this->authorize('update', $demande);

        return view('agent.demandes.edit', [
            'demande' => $demande,
            'motifs' => MotifAbsence::cases(),
        ]);
    }

    public function update(DemandeRequest $request, Demande $demande): RedirectResponse
    {
        $this->authorize('update', $demande);

        $donnees = $request->validated();

        if ($request->hasFile('justificatif')) {
            if ($demande->justificatif) {
                Storage::disk('public')->delete($demande->justificatif);
            }
            $donnees['justificatif'] = $request->file('justificatif')
                ->store('justificatifs', 'public');
        } else {
            unset($donnees['justificatif']);
        }

        $demande->update($donnees);

        return redirect()
            ->route('agent.demandes.show', $demande)
            ->with('succes', 'Votre demande a bien été modifiée.');
    }

    public function destroy(Demande $demande): RedirectResponse
    {
        $this->authorize('delete', $demande);

        if ($demande->justificatif) {
            Storage::disk('public')->delete($demande->justificatif);
        }

        $demande->delete();

        return redirect()
            ->route('agent.demandes.index')
            ->with('succes', 'Votre demande a été supprimée.');
    }
}
