{{--
  Composant Pastille de statut "douce" (fond translucide, texte coloré)
  Utilisé pour les statuts secondaires superposés à une ligne (ex: statut d'une demande
  d'abandon à côté du badge de niveau d'une action), pour ne pas rivaliser visuellement
  avec le badge principal de la ligne.

  Exemple d'utilisation:
  <x-status-pill variant="warning" icon="hourglass-split" label="Abandon en attente" />
--}}
@props(['variant' => 'secondary', 'icon' => null, 'label' => null])

<span {{ $attributes->merge(['class' => "badge ea-badge-soft ea-badge-soft--{$variant} rounded-pill fw-medium"]) }}>
    @if($icon)
        <i class="bi bi-{{ $icon }} me-1"></i>
    @endif{{ $label ?? $slot }}
</span>
