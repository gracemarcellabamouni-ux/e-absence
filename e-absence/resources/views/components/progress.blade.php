{{--
  Composant Barre de progression — enrobage unique de Bootstrap .progress,
  pour remplacer les multiples barres codées à la main (recommandations/show,
  statistiques/index) et garder une seule échelle de couleur.

  Exemple d'utilisation:
  <x-progress :value="72" variant="success" height="8" />
  <x-progress :value="35" /> (variant auto selon la valeur)
--}}
@props(['value' => 0, 'variant' => null, 'height' => 6, 'showLabel' => false])

@php
    $value = max(0, min(100, (int) round($value)));
    $variant = $variant ?? ($value === 100 ? 'success' : ($value >= 50 ? 'info' : ($value > 0 ? 'warning' : 'secondary')));
@endphp

<div class="d-flex align-items-center gap-2">
    <div class="progress flex-grow-1" style="height: {{ $height }}px;">
        <div class="progress-bar bg-{{ $variant }}" role="progressbar" style="width: {{ $value }}%;" aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    @if($showLabel)
        <span class="small fw-semibold text-{{ $variant }}" style="min-width: 2.5rem; text-align: right;">{{ $value }}%</span>
    @endif
</div>
