@extends('layouts.app')

@section('title', 'Nouvelle demande')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Mes demandes', 'url' => route('agent.demandes.index')],
        ['label' => 'Nouvelle demande']
    ]" />
@endsection

@section('page-title', 'Nouvelle demande d\'absence')
@section('page-subtitle', 'Une fois transmise, votre demande est examinée par le DSI.')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <x-card title="Formulaire de demande">
                <form method="POST" action="{{ route('agent.demandes.store') }}" enctype="multipart/form-data">
                    @csrf
                    @include('agent.demandes._formulaire')

                    <div class="d-flex gap-2 mt-4">
                        <x-button type="submit" icon="send">Transmettre la demande</x-button>
                        <x-button variant="secondary" outline :href="route('agent.dashboard')">Annuler</x-button>
                    </div>
                </form>
            </x-card>
        </div>

        <div class="col-lg-4">
            <x-card title="Bon à savoir">
                <ul class="small text-muted ps-3 mb-0">
                    <li class="mb-2">La demande part immédiatement chez le DSI avec le statut « En attente ».</li>
                    <li class="mb-2">Vous pouvez la modifier ou la supprimer tant qu'elle n'a pas été traitée.</li>
                    <li class="mb-2">Vous êtes notifié dès qu'une décision est prise.</li>
                    <li>En cas de refus, le motif vous est communiqué.</li>
                </ul>
            </x-card>
        </div>
    </div>
@endsection
