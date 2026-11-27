{{-- En-tête e-Absence — même bandeau que la charte de référence.
     Les menus déroulants utilisent le JavaScript natif de Bootstrap 5. --}}
@php
    $agent = auth()->user();
    $nonLues = $agent->unreadNotifications;
    $libellePage = trim(html_entity_decode(strip_tags((string) ($__env->yieldContent('page-title') ?? ''))));
@endphp

<nav class="layout-navbar ea-header navbar navbar-expand-xl align-items-center" id="layout-navbar">

    <!-- Bouton du menu sur mobile -->
    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-3 me-xl-0 d-xl-none">
        <a class="nav-item nav-link px-0 me-xl-4" href="javascript:void(0)">
            <i class="bi bi-list fs-3"></i>
        </a>
    </div>

    <!-- Repère : rôle › page -->
    <div class="ea-header__crumb d-none d-md-flex">
        <span class="ea-header__crumb-role">{{ $agent->role->libelle() }}</span>
        @if ($libellePage !== '')
            <i class="bi bi-chevron-right"></i>
            <span class="ea-header__crumb-label">{{ $libellePage }}</span>
        @endif
    </div>

    <div class="navbar-nav-right d-flex align-items-center ms-auto" id="navbar-collapse">
        <ul class="navbar-nav flex-row align-items-center gap-1">

            <!-- Notifications -->
            <li class="nav-item dropdown-notifications navbar-dropdown dropdown">
                <a class="nav-link dropdown-toggle hide-arrow ea-header__bell" href="javascript:void(0);"
                   data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                    <i class="bi bi-bell"></i>
                    @if ($nonLues->count())
                        <span class="ea-header__bell-badge">{{ $nonLues->count() }}</span>
                    @endif
                </a>
                <div class="dropdown-menu dropdown-menu-end ea-notif-panel p-0">
                    <div class="ea-notif-panel__header">Notifications</div>
                    <div class="ea-notif-panel__list">
                        @forelse ($nonLues->take(6) as $notification)
                            @php($acceptee = ($notification->data['statut'] ?? '') === 'acceptee')
                            <a href="{{ route('notifications.lire', $notification->id) }}" class="ea-notif-panel__item">
                                <span class="ea-notif-panel__icon ea-notif-panel__icon--{{ $acceptee ? 'info' : 'danger' }}">
                                    <i class="bi bi-{{ $acceptee ? 'check-circle' : 'x-circle' }}"></i>
                                </span>
                                <span class="ea-notif-panel__body">
                                    <span class="ea-notif-panel__title">{{ $notification->data['titre'] ?? 'Notification' }}</span>
                                    <span class="ea-notif-panel__text">{{ $notification->data['message'] ?? '' }}</span>
                                    <span class="ea-notif-panel__time">{{ $notification->created_at->diffForHumans() }}</span>
                                </span>
                            </a>
                        @empty
                            <p class="ea-notif-panel__empty">Aucune notification</p>
                        @endforelse
                    </div>
                    <a href="{{ route('notifications.index') }}" class="dropdown-item text-center small py-2 border-top">
                        Voir toutes les notifications
                    </a>
                </div>
            </li>

            <!-- Compte connecté -->
            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                <a class="nav-link dropdown-toggle hide-arrow ea-header__user-trigger" href="javascript:void(0);"
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="ea-header__avatar">{{ $agent->initiales }}</span>
                    <span class="ea-header__user-meta d-none d-sm-flex">
                        <span class="ea-header__user-name">{{ $agent->nom_complet }}</span>
                        <span class="ea-header__user-role">
                            {{ $agent->role->libelle() }}@if ($agent->service !== $agent->role->libelle()) &middot; {{ $agent->service }}@endif
                        </span>
                    </span>
                    <i class="bi bi-chevron-down ea-header__chevron d-none d-sm-inline-block"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <div class="dropdown-item" style="cursor: default;">
                            <div class="d-flex">
                                <div class="flex-shrink-0 me-3">
                                    <div class="avatar avatar-online">
                                        <span class="avatar-initial rounded-circle bg-primary text-white">{{ $agent->initiales }}</span>
                                    </div>
                                </div>
                                <div class="flex-grow-1">
                                    <span class="fw-semibold d-block">{{ $agent->nom_complet }}</span>
                                    <small class="text-muted">Matricule {{ $agent->matricule }}</small>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><div class="dropdown-divider"></div></li>
                    <li>
                        <a class="dropdown-item" href="{{ route('notifications.index') }}">
                            <i class="bi bi-bell me-2"></i>
                            <span class="align-middle">Mes notifications</span>
                        </a>
                    </li>
                    <li><div class="dropdown-divider"></div></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                <span class="align-middle">Déconnexion</span>
                            </button>
                        </form>
                    </li>
                </ul>
            </li>

        </ul>
    </div>
</nav>
