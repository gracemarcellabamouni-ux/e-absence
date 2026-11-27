@extends('layouts.app')

@section('title', 'Mes notifications')

@section('breadcrumb')
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => route('tableau-de-bord')],
        ['label' => 'Notifications']
    ]" />
@endsection

@section('page-title', 'Mes notifications')
@section('page-subtitle', 'Décisions prises sur vos demandes')

@section('page-actions')
    @if (auth()->user()->unreadNotifications->count() > 0)
        <form method="POST" action="{{ route('notifications.tout-lire') }}">
            @csrf
            <x-button type="submit" variant="secondary" outline size="sm" icon="check2-all">Tout marquer comme lu</x-button>
        </form>
    @endif
@endsection

@section('content')
    <x-card :padding="false">
        <div class="ea-notif-panel__list" style="max-height: none;">
            @forelse ($notifications as $notification)
                @php($acceptee = ($notification->data['statut'] ?? '') === 'acceptee')
                <a href="{{ route('notifications.lire', $notification->id) }}"
                   class="ea-notif-panel__item {{ $notification->read_at ? '' : 'bg-light' }}">
                    <span class="ea-notif-panel__icon ea-notif-panel__icon--{{ $acceptee ? 'info' : 'danger' }}">
                        <i class="bi bi-{{ $acceptee ? 'check-circle' : 'x-circle' }}"></i>
                    </span>
                    <span class="ea-notif-panel__body">
                        <span class="ea-notif-panel__title">
                            {{ $notification->data['titre'] ?? 'Notification' }}
                            @if (! $notification->read_at)
                                <x-badge variant="primary" class="ms-1">Nouveau</x-badge>
                            @endif
                        </span>
                        <span class="ea-notif-panel__text">{{ $notification->data['message'] ?? '' }}</span>
                        @if (! empty($notification->data['motif_refus']))
                            <span class="ea-notif-panel__text text-danger">Motif : {{ $notification->data['motif_refus'] }}</span>
                        @endif
                        <span class="ea-notif-panel__time">{{ $notification->created_at->format('d/m/Y à H:i') }}</span>
                    </span>
                </a>
            @empty
                <div class="ea-vide"><i class="bi bi-bell-slash"></i>Vous n'avez aucune notification.</div>
            @endforelse
        </div>
        @if ($notifications->hasPages())
            <div class="px-4 py-3">{{ $notifications->links() }}</div>
        @endif
    </x-card>
@endsection
