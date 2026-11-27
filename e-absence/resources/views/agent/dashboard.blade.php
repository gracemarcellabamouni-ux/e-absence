@extends('layouts.app')

@section('title', 'Tableau de bord')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Tableau de bord']
    ]" />
@endsection

@section('page-title', 'Tableau de bord — Agent')
@section('page-subtitle', 'Bonjour ' . auth()->user()->nom_complet . ' · état de vos demandes d\'absence')

@section('page-actions')
    <a href="{{ route('agent.demandes.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i>Nouvelle demande
    </a>
@endsection

@section('content')
    @if ($enCours)
        <div class="ea-inline-alert ea-inline-alert--warning mb-4">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-hourglass-split"></i>
                <span>
                    Demande du {{ $enCours->date_debut->format('d/m/Y') }} au {{ $enCours->date_fin->format('d/m/Y') }}
                    en attente de décision du DSI
                </span>
            </div>
            <a href="{{ route('agent.demandes.show', $enCours) }}" class="ea-inline-alert__action">
                Consulter <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    @endif

    <!-- KPI -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$total" label="Mes demandes" sub="Depuis la création du compte" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$enAttente" label="En attente" sub="Décision du DSI attendue" variant="warning" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$acceptees" label="Acceptées" sub="Absences autorisées" variant="success" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$refusees" label="Refusées" sub="Motif communiqué" variant="danger" />
        </div>
    </div>

    <!-- Dernières demandes -->
    <x-card title="Mes dernières demandes" padding="false">
        <x-slot name="headerActions">
            <a href="{{ route('agent.demandes.index') }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                Tout l'historique <i class="bi bi-chevron-right"></i>
            </a>
        </x-slot>

        <x-data-table :headers="['Période', 'Durée', 'Motif', 'Statut', 'Déposée le', '']">
            @forelse ($dernieres as $demande)
                <tr>
                    <td><span class="small font-monospace text-nowrap">{{ $demande->date_debut->format('d/m/Y') }} → {{ $demande->date_fin->format('d/m/Y') }}</span></td>
                    <td><span class="ea-chip">{{ $demande->nombre_jours }} j</span></td>
                    <td>{{ $demande->motif->libelle() }}</td>
                    <td><x-statut-demande :statut="$demande->statut" /></td>
                    <td><span class="small text-muted">{{ $demande->created_at->format('d/m/Y') }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('agent.demandes.show', $demande) }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                            <i class="bi bi-eye me-1"></i>Voir
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="ea-vide">
                            <i class="bi bi-inbox"></i>
                            Aucune demande pour le moment.
                            <div class="mt-3">
                                <a href="{{ route('agent.demandes.create') }}" class="btn btn-primary btn-sm">
                                    <i class="bi bi-plus-lg me-1"></i>Déposer une demande
                                </a>
                            </div>
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-data-table>
    </x-card>
@endsection
