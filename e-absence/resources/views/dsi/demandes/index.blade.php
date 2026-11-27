@extends('layouts.app')

@section('title', 'Demandes d\'absence')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Demandes d\'absence']
    ]" />
@endsection

@section('page-title', 'Demandes d\'absence')
@section('page-subtitle', $demandes->total() . ' demande(s) affichée(s)')

@section('content')
    <!-- Recherche -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('dsi.demandes.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6">
                    <label class="ea-filter-label">Rechercher un agent</label>
                    <div class="ea-search-field">
                        <i class="bi bi-search"></i>
                        <input type="text" name="q" value="{{ $recherche }}" placeholder="Nom, prénom ou matricule…" class="form-control">
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="ea-filter-label">Statut</label>
                    <select name="statut" class="form-select" onchange="this.form.submit()">
                        <option value="">Tous</option>
                        @foreach (\App\Enums\StatutDemande::cases() as $statut)
                            <option value="{{ $statut->value }}" @selected($statutActif === $statut->value)>{{ $statut->libelle() }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Filtrer</button>
                </div>
            </form>
            @if ($statutActif || $recherche)
                <a href="{{ route('dsi.demandes.index') }}" class="ea-clear-link d-inline-block mt-3">
                    <i class="bi bi-x"></i> Effacer les filtres
                </a>
            @endif
        </div>
    </div>

    <x-card title="Liste détaillée ({{ $demandes->total() }})" :padding="false">
        <x-data-table :headers="['N°', 'Agent', 'Service', 'Période', 'Motif', 'Statut', '']">
            @forelse ($demandes as $demande)
                <tr>
                    <td><span class="font-monospace small text-muted">#{{ $demande->id }}</span></td>
                    <td>
                        <a href="{{ route('dsi.demandes.show', $demande) }}" class="fw-medium">{{ $demande->agent->nom_complet }}</a>
                        <span class="small font-monospace text-muted d-block">{{ $demande->agent->matricule }}</span>
                    </td>
                    <td><span class="ea-chip">{{ $demande->agent->service }}</span></td>
                    <td><span class="small font-monospace text-nowrap">{{ $demande->date_debut->format('d/m/Y') }} → {{ $demande->date_fin->format('d/m/Y') }}</span></td>
                    <td>{{ $demande->motif->libelle() }}</td>
                    <td><x-statut-demande :statut="$demande->statut" /></td>
                    <td class="text-end">
                        @if ($demande->estEnAttente())
                            <a href="{{ route('dsi.demandes.show', $demande) }}" class="btn btn-sm btn-primary">Traiter</a>
                        @else
                            <a href="{{ route('dsi.demandes.show', $demande) }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                                <i class="bi bi-eye me-1"></i>Voir
                            </a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucune demande ne correspond à cette recherche.</td></tr>
            @endforelse
        </x-data-table>
        <div class="px-4 pb-3">{{ $demandes->links() }}</div>
    </x-card>
@endsection
