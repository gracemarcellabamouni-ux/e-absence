@extends('layouts.app')

@section('title', 'Modifier la demande')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Mes demandes', 'url' => route('agent.demandes.index')],
        ['label' => 'Demande n°' . $demande->id, 'url' => route('agent.demandes.show', $demande)],
        ['label' => 'Modifier']
    ]" />
@endsection

@section('page-title', 'Modifier la demande n°' . $demande->id)
@section('page-subtitle', 'Modification possible tant que la demande est en attente.')

@section('content')
    <div class="row g-4">
        <div class="col-lg-8">
            <x-card title="Demande n°{{ $demande->id }}">
                <form method="POST" action="{{ route('agent.demandes.update', $demande) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('agent.demandes._formulaire')

                    <div class="d-flex gap-2 mt-4">
                        <x-button type="submit" icon="check-lg">Enregistrer les modifications</x-button>
                        <x-button variant="secondary" outline :href="route('agent.demandes.show', $demande)">Annuler</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
@endsection
