{{--
  Badge de statut d'une demande, piloté par l'enum StatutDemande
  (même principe que <x-badge> : la couleur vient toujours de l'enum).

  <x-statut-demande :statut="$demande->statut" />
--}}
@props(['statut'])

<x-badge :variant="$statut->couleur()" {{ $attributes }}>
    <i class="bi bi-{{ $statut->icone() }} me-1"></i>{{ $statut->libelle() }}
</x-badge>
