@extends('layouts.guest')

@section('title', 'Création de compte')

@section('content')
<div class="card shadow-lg border-0 rounded-4 w-100">
    <div class="card-header bg-transparent border-0 text-center pt-4 pb-2">
        <p class="text-muted mb-0">Créez votre compte agent</p>
    </div>
    <div class="card-body px-4 px-md-5 pb-5 pt-0">
        @if ($errors->any())
            <x-alert type="danger" icon="exclamation-triangle">
                {{ $errors->first() }}
            </x-alert>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="prenom" class="form-label fw-semibold">Prénom</label>
                    <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}"
                           class="form-control @error('prenom') is-invalid @enderror" required autofocus>
                </div>
                <div class="col-sm-6">
                    <label for="nom" class="form-label fw-semibold">Nom</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom') }}"
                           class="form-control @error('nom') is-invalid @enderror" required>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <label for="matricule" class="form-label fw-semibold">Matricule</label>
                    <input type="text" id="matricule" name="matricule" value="{{ old('matricule') }}"
                           class="form-control @error('matricule') is-invalid @enderror" required>
                </div>
                <div class="col-sm-6">
                    <label for="service" class="form-label fw-semibold">Service / direction</label>
                    <input type="text" id="service" name="service" value="{{ old('service') }}"
                           class="form-control @error('service') is-invalid @enderror" placeholder="DSI, DRH…" required>
                </div>
            </div>

            <div class="mb-3">
                <label for="fonction" class="form-label fw-semibold">Fonction <span class="text-muted fw-normal">(facultatif)</span></label>
                <input type="text" id="fonction" name="fonction" value="{{ old('fonction') }}"
                       class="form-control @error('fonction') is-invalid @enderror">
            </div>

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Adresse e-mail professionnelle</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" placeholder="prenom.nom@mfsnah.gov.bf" required>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-sm-6">
                    <label for="password" class="form-label fw-semibold">Mot de passe</label>
                    <input type="password" id="password" name="password"
                           class="form-control @error('password') is-invalid @enderror" placeholder="8 caractères min." required>
                </div>
                <div class="col-sm-6">
                    <label for="password_confirmation" class="form-label fw-semibold">Confirmation</label>
                    <input type="password" id="password_confirmation" name="password_confirmation"
                           class="form-control" required>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg text-white shadow-sm">
                    Créer mon compte
                </button>
            </div>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted small mb-0">
                Déjà inscrit ?
                <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Se connecter</a>
            </p>
        </div>
    </div>
</div>
@endsection
