@extends('layouts.guest')

@section('title', 'Connexion')

@section('content')
<div class="card shadow-lg border-0 rounded-4 w-100">
    <div class="card-header bg-transparent border-0 text-center pt-4 pb-2">
        <p class="text-muted mb-0">Connectez-vous à votre compte</p>
    </div>
    <div class="card-body px-4 px-md-5 pb-5 pt-0">
        @if (session('succes'))
            <x-alert type="success">{{ session('succes') }}</x-alert>
        @endif

        @if ($errors->any())
            <x-alert type="danger" icon="exclamation-triangle">
                {{ $errors->first() }}
            </x-alert>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Adresse e-mail professionnelle</label>
                <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror"
                       id="email" name="email" value="{{ old('email') }}"
                       placeholder="agent@mfsnah.gov.bf" required autofocus>
            </div>

            <div class="mb-4">
                <label for="password" class="form-label fw-semibold">Mot de passe</label>
                <div class="input-group">
                    <input type="password" class="form-control form-control-lg border-end-0"
                           id="password" name="password" placeholder="••••••••" required>
                    <button class="btn btn-outline-secondary border-start-0 ea-mdp-bascule" type="button"
                            data-ea-bascule-mdp="password" aria-label="Afficher le mot de passe">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember">
                <label class="form-check-label" for="remember">Se souvenir de moi</label>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary btn-lg text-white shadow-sm">
                    Se connecter
                </button>
            </div>
        </form>

        <div class="text-center mt-4">
            <p class="text-muted small mb-0">
                Pas encore de compte ?
                <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Créer un compte agent</a>
            </p>
        </div>
    </div>
</div>
@endsection
