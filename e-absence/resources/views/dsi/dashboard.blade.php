@extends('layouts.app')

@section('title', 'Tableau de bord DSI')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Tableau de bord']
    ]" />
@endsection

@section('page-title', 'Tableau de bord — DSI')
@section('page-subtitle', 'Vue consolidée des demandes d\'autorisation d\'absence')

@section('content')
    @if ($enAttente > 0)
        <div class="ea-inline-alert ea-inline-alert--warning mb-4">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-exclamation-triangle"></i>
                <span>{{ $enAttente }} demande(s) en attente de votre décision</span>
            </div>
            <a href="{{ route('dsi.demandes.index', ['statut' => 'en_attente']) }}" class="ea-inline-alert__action">
                Traiter <i class="bi bi-chevron-right"></i>
            </a>
        </div>
    @endif

    <!-- KPI -->
    <div class="row g-4 mb-4">
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$enAttente" label="À traiter" sub="En attente de décision" variant="warning" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$acceptees" label="Acceptées" :sub="$total . ' demandes au total'" variant="success" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$refusees" label="Refusées" sub="Avec motif communiqué" variant="danger" />
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <x-stat-card :value="$traiteesCeMois" label="Traitées ce mois" :sub="ucfirst(now()->translatedFormat('F Y'))" />
        </div>
    </div>

    <!-- File d'attente -->
    <x-card title="Demandes en attente ({{ $enAttente }})" :padding="false">
        <x-slot name="headerActions">
            <a href="{{ route('dsi.demandes.index', ['statut' => 'en_attente']) }}" class="btn btn-sm btn-link ea-link-muted text-decoration-none">
                Tout voir <i class="bi bi-chevron-right"></i>
            </a>
        </x-slot>

        <x-data-table :headers="['Agent', 'Service', 'Période', 'Motif', 'Reçue', '']">
            @forelse ($aTraiter as $demande)
                <tr>
                    <td>
                        <span class="fw-medium d-block">{{ $demande->agent->nom_complet }}</span>
                        <span class="small font-monospace text-muted">{{ $demande->agent->matricule }}</span>
                    </td>
                    <td><span class="ea-chip">{{ $demande->agent->service }}</span></td>
                    <td>
                        <span class="small font-monospace text-nowrap">{{ $demande->date_debut->format('d/m/Y') }} → {{ $demande->date_fin->format('d/m/Y') }}</span>
                        <span class="small text-muted d-block">{{ $demande->nombre_jours }} jour(s)</span>
                    </td>
                    <td>{{ $demande->motif->libelle() }}</td>
                    <td><span class="small text-muted">{{ $demande->created_at->diffForHumans() }}</span></td>
                    <td class="text-end">
                        <a href="{{ route('dsi.demandes.show', $demande) }}" class="btn btn-sm btn-primary">
                            Traiter <i class="bi bi-chevron-right"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">
                        <div class="ea-vide">
                            <i class="bi bi-check2-circle"></i>
                            Aucune demande en attente. Tout est à jour.
                        </div>
                    </td>
                </tr>
            @endforelse
        </x-data-table>
    </x-card>
@endsection
