@extends('layouts.app')

@section('title', 'Demande n°' . $demande->id)

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Liste des demandes', 'url' => route('secretaire.demandes.index')],
        ['label' => 'Demande n°' . $demande->id]
    ]" />
@endsection

@section('page-title', 'Demande n°' . $demande->id)
@section('page-subtitle', 'Consultation en lecture seule')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <x-card title="Détail de la demande">
                <x-slot name="headerActions">
                    <x-statut-demande :statut="$demande->statut" />
                </x-slot>

                <dl class="row ea-details mb-0">
                    <div class="col-sm-6">
                        <dt>Période demandée</dt>
                        <dd>Du {{ $demande->date_debut->format('d/m/Y') }} au {{ $demande->date_fin->format('d/m/Y') }}</dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Durée</dt>
                        <dd>{{ $demande->nombre_jours }} jour(s)</dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Motif</dt>
                        <dd>{{ $demande->motif->libelle() }}</dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Justificatif</dt>
                        <dd>
                            @if ($demande->justificatif)
                                <a href="{{ asset('storage/' . $demande->justificatif) }}" target="_blank" class="text-decoration-none">
                                    <i class="bi bi-paperclip me-1"></i>Ouvrir le justificatif
                                </a>
                            @else
                                <span class="text-muted">Aucun</span>
                            @endif
                        </dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Déposée le</dt>
                        <dd>{{ $demande->created_at->format('d/m/Y à H:i') }}</dd>
                    </div>
                    @if ($demande->traite_le)
                        <div class="col-sm-6">
                            <dt>Traitée le</dt>
                            <dd>
                                {{ $demande->traite_le->format('d/m/Y à H:i') }}
                                @if ($demande->traitePar)
                                    <span class="text-muted small d-block">par {{ $demande->traitePar->nom_complet }}</span>
                                @endif
                            </dd>
                        </div>
                    @endif
                    @if ($demande->motif_refus)
                        <div class="col-12">
                            <dt>Motif du refus</dt>
                            <dd class="text-danger">{{ $demande->motif_refus }}</dd>
                        </div>
                    @endif
                </dl>

                <x-slot name="footer">
                    <span class="small text-muted"><i class="bi bi-lock me-1"></i>La décision relève exclusivement du DSI.</span>
                </x-slot>
            </x-card>
        </div>

        <div class="col-lg-4">
            <x-card title="Agent demandeur">
                <div class="d-flex align-items-center gap-3 mb-3">
                    <span class="ea-header__avatar">{{ $demande->agent->initiales }}</span>
                    <div>
                        <div class="fw-semibold">{{ $demande->agent->nom_complet }}</div>
                        <div class="small text-muted">{{ $demande->agent->fonction ?: 'Agent' }}</div>
                    </div>
                </div>
                <dl class="ea-details mb-0">
                    <dt>Matricule</dt>
                    <dd class="font-monospace">{{ $demande->agent->matricule }}</dd>
                    <dt>Service</dt>
                    <dd><span class="ea-chip">{{ $demande->agent->service }}</span></dd>
                    <dt>E-mail</dt>
                    <dd class="text-break">{{ $demande->agent->email }}</dd>
                </dl>
            </x-card>
        </div>
    </div>
@endsection
