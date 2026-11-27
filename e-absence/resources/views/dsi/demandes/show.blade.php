@extends('layouts.app')

@section('title', 'Demande n°' . $demande->id)

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Demandes d\'absence', 'url' => route('dsi.demandes.index')],
        ['label' => 'Demande n°' . $demande->id]
    ]" />
@endsection

@section('page-title', 'Demande n°' . $demande->id)
@section('page-subtitle', 'Déposée par ' . $demande->agent->nom_complet . ' le ' . $demande->created_at->format('d/m/Y à H:i'))

@if ($demande->estEnAttente())
    @section('page-actions')
        <form method="POST" action="{{ route('dsi.demandes.accepter', $demande) }}" class="d-inline"
              data-ea-confirmer="Accepter cette demande d'absence ?">
            @csrf
            <x-button type="submit" variant="success" icon="check-lg">Accepter</x-button>
        </form>
        <x-button variant="danger" outline icon="x-lg" data-bs-toggle="modal" data-bs-target="#modalRefus">Refuser</x-button>
    @endsection
@endif

@section('content')
    @if ($demande->estEnAttente())
        <div class="ea-inline-alert ea-inline-alert--info mb-4">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-info-circle"></i>
                <span>L'agent sera automatiquement notifié de votre décision.</span>
            </div>
        </div>
    @endif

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
                                <span class="text-muted">Aucun justificatif joint</span>
                            @endif
                        </dd>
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

    {{-- Fenêtre de refus : le motif est obligatoire --}}
    @if ($demande->estEnAttente())
        <div class="modal fade" id="modalRefus" tabindex="-1" aria-labelledby="modalRefusLabel" aria-hidden="true">
            <div class="modal-dialog">
                <form method="POST" action="{{ route('dsi.demandes.refuser', $demande) }}" class="modal-content">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalRefusLabel">Refuser la demande n°{{ $demande->id }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                    </div>
                    <div class="modal-body">
                        <label for="motif_refus" class="form-label fw-semibold">Motif du refus <span class="text-danger">*</span></label>
                        <textarea id="motif_refus" name="motif_refus" rows="4" minlength="10" required
                                  class="form-control @error('motif_refus') is-invalid @enderror"
                                  placeholder="Expliquez la raison du refus…">{{ old('motif_refus') }}</textarea>
                        @error('motif_refus')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        <div class="form-text">Ce motif sera communiqué à l'agent dans sa notification.</div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                        <button type="submit" class="btn btn-danger">Confirmer le refus</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
    @if ($errors->has('motif_refus'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                new bootstrap.Modal(document.getElementById('modalRefus')).show();
            });
        </script>
    @endif
@endpush
