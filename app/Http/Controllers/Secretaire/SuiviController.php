<?php

namespace App\Http\Controllers\Secretaire;

use App\Enums\MotifAbsence;
use App\Http\Controllers\Controller;
use App\Models\Demande;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Parcours de la secrétaire : suivi et vue d'ensemble uniquement.
 * Elle ne valide ni ne refuse aucune demande (cf. cahier des charges, § 2).
 */
class SuiviController extends Controller
{
    /** Tableau de statistiques. */
    public function dashboard(): View
    {
        $parMotif = [];
        foreach (MotifAbsence::cases() as $motif) {
            $parMotif[$motif->libelle()] = Demande::where('motif', $motif)->count();
        }

        return view('secretaire.dashboard', [
            'total' => Demande::count(),
            'enAttente' => Demande::enAttente()->count(),
            'acceptees' => Demande::acceptees()->count(),
            'refusees' => Demande::refusees()->count(),
            'parMotif' => $parMotif,
            'recentes' => Demande::with('agent')->latest()->take(8)->get(),
        ]);
    }

    /** Liste des demandes, filtrable par statut. */
    public function index(Request $request): View
    {
        $demandes = Demande::with('agent')
            ->filtreStatut($request->query('statut'))
            ->recherche($request->query('q'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('secretaire.demandes.index', [
            'demandes' => $demandes,
            'statutActif' => $request->query('statut'),
            'recherche' => $request->query('q'),
        ]);
    }

    public function show(Demande $demande): View
    {
        $demande->load('agent', 'traitePar');

        return view('secretaire.demandes.show', compact('demande'));
    }
}
