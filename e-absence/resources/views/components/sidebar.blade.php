{{-- Barre latérale e-Absence — même structure que la charte de référence --}}
@php($agent = auth()->user())

<aside id="layout-menu" class="layout-menu menu-vertical menu ea-sidebar">
    <!-- Bloc marque -->
    <div class="ea-sidebar__brand">
        <a href="{{ route('tableau-de-bord') }}" class="ea-sidebar__brand-link">
            <span class="ea-sidebar__brand-icon">
                <img src="{{ asset('images/armoiries-bf.svg') }}" alt="Armoiries du Burkina Faso">
            </span>
            <span class="ea-sidebar__brand-text">
                <span class="ea-sidebar__brand-title">e-Absence</span>
                <span class="ea-sidebar__brand-subtitle">Ministère de la Famille et de la Solidarité</span>
            </span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle ea-sidebar__toggle d-xl-none">
            <i class="bi bi-chevron-left"></i>
        </a>
    </div>

    <!-- Navigation -->
    <nav class="ea-sidebar__nav">

        {{-- ------------------------------ Agent ------------------------------ --}}
        @if ($agent->estAgent())
            <p class="ea-sidebar__section-label">Tableau de bord</p>
            <a href="{{ route('agent.dashboard') }}"
               class="ea-sidebar__link {{ request()->routeIs('agent.dashboard') ? 'is-active' : '' }}">
                <i class="bi bi-speedometer2 ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Tableau de bord</span>
                @if (request()->routeIs('agent.dashboard'))
                    <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
                @endif
            </a>

            <p class="ea-sidebar__section-label">Mes demandes</p>
            <a href="{{ route('agent.demandes.create') }}"
               class="ea-sidebar__link {{ request()->routeIs('agent.demandes.create') ? 'is-active' : '' }}">
                <i class="bi bi-plus-circle ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Nouvelle demande</span>
                @if (request()->routeIs('agent.demandes.create'))
                    <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
                @endif
            </a>
            @php($actifHistorique = request()->routeIs('agent.demandes.*') && ! request()->routeIs('agent.demandes.create'))
            <a href="{{ route('agent.demandes.index') }}"
               class="ea-sidebar__link {{ $actifHistorique ? 'is-active' : '' }}">
                <i class="bi bi-clock-history ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Historique</span>
                @if ($actifHistorique)
                    <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
                @endif
            </a>
        @endif

        {{-- ------------------------------- DSI ------------------------------- --}}
        @if ($agent->estDsi())
            <p class="ea-sidebar__section-label">Tableau de bord</p>
            <a href="{{ route('dsi.dashboard') }}"
               class="ea-sidebar__link {{ request()->routeIs('dsi.dashboard') ? 'is-active' : '' }}">
                <i class="bi bi-speedometer2 ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Tableau de bord</span>
                @if (request()->routeIs('dsi.dashboard'))
                    <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
                @endif
            </a>

            <p class="ea-sidebar__section-label">Traitement</p>
            @php($nbEnAttente = \App\Models\Demande::enAttente()->count())
            <a href="{{ route('dsi.demandes.index', ['statut' => 'en_attente']) }}"
               class="ea-sidebar__link {{ request()->routeIs('dsi.demandes.*') && request()->query('statut') === 'en_attente' ? 'is-active' : '' }}">
                <i class="bi bi-inbox ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">À traiter</span>
                @if ($nbEnAttente > 0)
                    <span class="ea-sidebar__badge ea-sidebar__badge--danger">{{ $nbEnAttente }}</span>
                @endif
            </a>
            @php($actifToutes = request()->routeIs('dsi.demandes.*') && request()->query('statut') !== 'en_attente')
            <a href="{{ route('dsi.demandes.index') }}"
               class="ea-sidebar__link {{ $actifToutes ? 'is-active' : '' }}">
                <i class="bi bi-list-check ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Toutes les demandes</span>
                @if ($actifToutes)
                    <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
                @endif
            </a>
        @endif

        {{-- ---------------------------- Secrétaire ---------------------------- --}}
        @if ($agent->estSecretaire())
            <p class="ea-sidebar__section-label">Tableau de bord</p>
            <a href="{{ route('secretaire.dashboard') }}"
               class="ea-sidebar__link {{ request()->routeIs('secretaire.dashboard') ? 'is-active' : '' }}">
                <i class="bi bi-graph-up-arrow ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Statistiques</span>
                @if (request()->routeIs('secretaire.dashboard'))
                    <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
                @endif
            </a>

            <p class="ea-sidebar__section-label">Suivi</p>
            <a href="{{ route('secretaire.demandes.index') }}"
               class="ea-sidebar__link {{ request()->routeIs('secretaire.demandes.*') ? 'is-active' : '' }}">
                <i class="bi bi-list-check ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Liste des demandes</span>
                @if (request()->routeIs('secretaire.demandes.*'))
                    <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
                @endif
            </a>
        @endif

        {{-- --------------------------- Commun --------------------------- --}}
        <p class="ea-sidebar__section-label">Compte</p>
        @php($nbNonLues = $agent->unreadNotifications->count())
        <a href="{{ route('notifications.index') }}"
           class="ea-sidebar__link {{ request()->routeIs('notifications.*') ? 'is-active' : '' }}">
            <i class="bi bi-bell ea-sidebar__icon"></i>
            <span class="ea-sidebar__label">Notifications</span>
            @if ($nbNonLues > 0)
                <span class="ea-sidebar__badge">{{ $nbNonLues }}</span>
            @elseif (request()->routeIs('notifications.*'))
                <i class="bi bi-chevron-right ea-sidebar__chevron"></i>
            @endif
        </a>
    </nav>

    <!-- Pied de sidebar -->
    <div class="ea-sidebar__footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="ea-sidebar__link ea-sidebar__link--btn">
                <i class="bi bi-box-arrow-right ea-sidebar__icon"></i>
                <span class="ea-sidebar__label">Se déconnecter</span>
            </button>
        </form>
    </div>
</aside>
