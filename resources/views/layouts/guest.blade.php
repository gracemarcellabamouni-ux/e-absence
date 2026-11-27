<!DOCTYPE html>
<html lang="fr" class="layout-compact">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Connexion') — e-Absence</title>

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/armoiries-bf.svg') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
</head>

<body>
    <div class="flag-stripe" style="position: fixed; top: 0; left: 0; z-index: 1050;"></div>

    <div class="ea-auth">

        <!-- Photo institutionnelle (écrans larges) -->
        <div class="ea-auth__photo" style="background-image: url('{{ asset('images/accueil.jpg') }}');">
            <div class="ea-auth__photo-texte">
                <div class="flag-stripe"></div>
                <p class="ea-auth__photo-titre">e-Absence</p>
                <p class="ea-auth__photo-sous-titre">
                    Déposez, suivez et traitez les demandes d'autorisation d'absence,
                    sans circuit papier.
                </p>
            </div>
        </div>

        <!-- Formulaire -->
        <div class="ea-auth__formulaire">
            <div class="ea-auth__formulaire-interne">

                <!-- Bandeau photo (mobile) -->
                <div class="ea-auth__bandeau-mobile" style="background-image: url('{{ asset('images/accueil.jpg') }}');"></div>

                <!-- En-tête institutionnel -->
                <div class="text-center mb-4">
                    <div class="d-inline-flex align-items-center justify-content-center p-3 bg-white rounded-circle shadow-sm mb-3 position-relative">
                        <img src="{{ asset('images/armoiries-bf.svg') }}" alt="Armoiries du Burkina Faso" class="auth-logo mb-0" style="width: 54px; height: auto;" />
                        <span class="position-absolute d-flex align-items-center justify-content-center rounded-circle shadow-sm"
                              style="width: 22px; height: 22px; bottom: -2px; right: -2px; background-color: var(--ea-warning); border: 2px solid #fff;">
                            <i class="bi bi-star-fill" style="font-size: 0.6rem; color: #7a5c00;"></i>
                        </span>
                    </div>
                    <h2 class="fw-bold mb-1" style="font-family: var(--ea-font-heading); color: var(--ea-primary);">e-Absence</h2>
                    <p class="text-muted small mb-0">
                        Plateforme de demande d'autorisation d'absence<br>
                        <strong>Ministère de la Famille et de la Solidarité</strong>
                    </p>
                </div>

                @yield('content')

                <div class="text-center mt-4">
                    <p class="text-muted small mb-0">&copy; {{ date('Y') }} MFS — Burkina Faso</p>
                </div>

            </div>
        </div>
    </div>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
