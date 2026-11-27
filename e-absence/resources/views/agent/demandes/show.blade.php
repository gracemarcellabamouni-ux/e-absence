@extends('layouts.app')

@section('title', 'Demande n°' . $demande->id)

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Mes demandes', 'url' => route('agent.demandes.index')],
        ['label' => 'Demande n°' . $demande->id]
    ]" />
@endsection

@section('page-title', 'Demande n°' . $demande->id)
@section('page-subtitle', 'Déposée le ' . $demande->created_at->format('d/m/Y à H:i'))

@section('page-actions')
    @if ($demande->estModifiable())
        <x-button variant="secondary" outline size="sm" icon="pencil" :href="route('agent.demandes.edit', $demande)">Modifier</x-button>
        <form method="POST" action="{{ route('agent.demandes.destroy', $demande) }}" class="d-inline"
              data-ea-confirmer="Supprimer définitivement cette demande ?">
            @csrf
            @method('DELETE')
            <x-button type="submit" variant="danger" outline size="sm" icon="trash">Supprimer</x-button>
        </form>
    @endif
@endsection

@section('content')
    @if ($demande->statut === \App\Enums\StatutDemande::REFUSEE)
        <div class="ea-inline-alert ea-inline-alert--warning mb-4">
            <div class="d-flex align-items-start gap-2">
                <i class="bi bi-x-circle mt-1"></i>
                <span><strong>Motif du refus :</strong> {{ $demande->motif_refus }}</span>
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
                        <dt>Date de début</dt>
                        <dd>{{ $demande->date_debut->format('d/m/Y') }}</dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Date de fin</dt>
                        <dd>{{ $demande->date_fin->format('d/m/Y') }}</dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Durée</dt>
                        <dd>{{ $demande->nombre_jours }} jour(s)</dd>
                    </div>
                    <div class="col-sm-6">
                        <dt>Motif</dt>
                        <dd>{{ $demande->motif->libelle() }}</dd>
                    </div>
                    <div class="col-12">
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
                </dl>
            </x-card>
        </div>

        <div class="col-lg-4">
            <x-card title="Suivi">
                <ul class="ea-frise">
                    <li class="ea-frise__etape">
                        <span class="ea-frise__pastille ea-frise__pastille--success"><i class="bi bi-check-lg"></i></span>
                        <div>
                            <div class="ea-frise__titre">Demande déposée</div>
                            <div class="ea-frise__date">{{ $demande->created_at->format('d/m/Y à H:i') }}</div>
                        </div>
                    </li>
                    <li class="ea-frise__etape">
                        @if ($demande->estEnAttente())
                            <span class="ea-frise__pastille ea-frise__pastille--warning"><i class="bi bi-hourglass-split"></i></span>
                            <div>
                                <div class="ea-frise__titre">En attente de décision du DSI</div>
                                <div class="ea-frise__date">Pas encore traitée</div>
                            </div>
                        @else
                            @php($acceptee = $demande->statut === \App\Enums\StatutDemande::ACCEPTEE)
                            <span class="ea-frise__pastille ea-frise__pastille--{{ $acceptee ? 'success' : 'danger' }}">
                                <i class="bi bi-{{ $acceptee ? 'check-lg' : 'x-lg' }}"></i>
                            </span>
                            <div>
                                <div class="ea-frise__titre">{{ $acceptee ? 'Acceptée par le DSI' : 'Refusée par le DSI' }}</div>
                                <div class="ea-frise__date">{{ $demande->traite_le?->format('d/m/Y à H:i') }}</div>
                            </div>
                        @endif
                    </li>
                </ul>
            </x-card>
        </div>
    </div>
@endsection
