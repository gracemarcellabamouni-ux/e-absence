@extends('layouts.app')

@section('title', 'Historique de mes demandes')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Mes demandes']
    ]" />
@endsection

@section('page-title', 'Historique de mes demandes')
@section('page-subtitle', $demandes->total() . ' demande(s) affichée(s)')

@section('page-actions')
    <a href="{{ route('agent.demandes.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle demande
    </a>
@endsection

@section('content')
    <x-filter-tabs :active="$statutActif" :tabs="array_merge(
        [['value' => null, 'label' => 'Toutes']],
        collect(\App\Enums\StatutDemande::cases())->map(fn ($s) => ['value' => $s->value, 'label' => $s->libelle()])->all()
    )" />

    <x-card title="Liste détaillée ({{ $demandes->total() }})" :padding="false">
        <x-data-table :headers="['N°', 'Période', 'Durée', 'Motif', 'Statut', 'Déposée le', '']">
            @forelse ($demandes as $demande)
                <tr>
                    <td><span class="font-monospace small text-muted">#{{ $demande->id }}</span></td>
                    <td><span class="small font-monospace text-nowrap">{{ $demande->date_debut->format('d/m/Y') }} → {{ $demande->date_fin->format('d/m/Y') }}</span></td>
                    <td><span class="ea-chip">{{ $demande->nombre_jours }} j</span></td>
                    <td>{{ $demande->motif->libelle() }}</td>
                    <td><x-statut-demande :statut="$demande->statut" /></td>
                    <td><span class="small text-muted">{{ $demande->created_at->format('d/m/Y') }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('agent.demandes.show', $demande) }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                            <i class="bi bi-eye me-1"></i>Voir
                        </a>
                        @if ($demande->estModifiable())
                            <a href="{{ route('agent.demandes.edit', $demande) }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                                <i class="bi bi-pencil me-1"></i>Modifier
                            </a>
                            <form method="POST" action="{{ route('agent.demandes.destroy', $demande) }}" class="d-inline"
                                  data-ea-confirmer="Supprimer définitivement cette demande ?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-link text-danger text-decoration-none">
                                    <i class="bi bi-trash me-1"></i>Supprimer
                                </button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Aucune demande ne correspond à ce filtre.</td></tr>
            @endforelse
        </x-data-table>
        <div class="px-4 pb-3">{{ $demandes->links() }}</div>
    </x-card>
@endsection
