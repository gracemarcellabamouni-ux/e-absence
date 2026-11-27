<!DOCTYPE html>
<html lang="fr" class="layout-menu-fixed layout-navbar-fixed layout-compact" data-assets-path="/vendor/">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'e-Absence') — e-Absence</title>
    <meta name="description" content="Plateforme de demande d'autorisation d'absence du Ministère de la Famille et de la Solidarité — Burkina Faso" />

    <link rel="icon" type="image/svg+xml" href="{{ asset('images/armoiries-bf.svg') }}" />

    <!-- Polices de la charte, auto-hébergées -->
    <link rel="stylesheet" href="{{ asset('vendor/fonts/fonts.css') }}" />
    <!-- Icônes -->
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}" />
    <!-- Socle Bootstrap 5 + structure de layout (gabarit Materio, MIT) -->
    <link rel="stylesheet" href="{{ asset('vendor/css/core.css') }}" />
    <!-- Charte graphique de l'application -->
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />

    @stack('styles')
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">

            <x-sidebar />

            <div class="layout-page">

                <x-header />

                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y py-4">

                        <!-- Fil d'Ariane -->
                        <div class="mb-2">
                            @yield('breadcrumb')
                        </div>

                        <!-- Sous-titre et actions de la page (le titre vit dans l'en-tête) -->
                        @if ($__env->hasSection('page-subtitle') || $__env->hasSection('page-actions'))
                            <div class="d-flex flex-wrap align-items-start justify-content-between mb-4 gap-3">
                                <div>
                                    @hasSection('page-subtitle')
                                        <p class="ea-page-subtitle mb-0">@yield('page-subtitle')</p>
                                    @endif
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @yield('page-actions')
                                </div>
                            </div>
                        @endif

                        <!-- Messages flash -->
                        @if (session('succes'))
                            <x-alert type="success" dismissible="true">{{ session('succes') }}</x-alert>
                        @endif
                        @if (session('erreur'))
                            <x-alert type="danger" dismissible="true">{{ session('erreur') }}</x-alert>
                        @endif
                        @if ($errors->any())
                            <x-alert type="danger" dismissible="true">
                                <strong>Le formulaire contient des erreurs :</strong>
                                <ul class="mb-0 mt-1 ps-3">
                                    @foreach ($errors->all() as $erreur)
                                        <li>{{ $erreur }}</li>
                                    @endforeach
                                </ul>
                            </x-alert>
                        @endif

                        @yield('content')

                    </div>
                </div>

            </div>
        </div>

        <!-- Voile du menu mobile -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
