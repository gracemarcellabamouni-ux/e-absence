{{-- Pages d'erreur : utilisables avec ou sans session ouverte --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield('title') — e-Absence</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/armoiries-bf.svg') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
</head>
<body>
    <div class="flag-stripe" style="position: fixed; top: 0; left: 0; z-index: 1050;"></div>
    <div class="error-wrapper">
        <img src="{{ asset('images/armoiries-bf.svg') }}" alt="" style="width: 56px;" class="mb-4">
        <p class="error-code">@yield('code')</p>
        <h1 class="h4 mb-2">@yield('title')</h1>
        <p class="text-muted mb-4" style="max-width: 32rem;">@yield('message')</p>
        @auth
            <a href="{{ route('tableau-de-bord') }}" class="btn btn-primary">
                <i class="bi bi-arrow-left me-1"></i>Retour à mon tableau de bord
            </a>
        @else
            <a href="{{ route('login') }}" class="btn btn-primary">
                <i class="bi bi-box-arrow-in-right me-1"></i>Se connecter
            </a>
        @endauth
    </div>
</body>
</html>
