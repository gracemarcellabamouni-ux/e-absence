{{--
  Composant Alerte
  
  Exemple d'utilisation:
  <x-alert type="warning" dismissible="true">
      Attention, cette action est irréversible.
  </x-alert>
--}}
@props(['type' => 'info', 'dismissible' => false, 'icon' => null])

@php
    $iconMap = [
        'info' => 'info-circle',
        'success' => 'check-circle',
        'warning' => 'exclamation-triangle',
        'danger' => 'x-circle'
    ];
    
    $mappedIcon = $icon ?? $iconMap[$type] ?? 'info-circle';
    
    $classes = "alert alert-{$type}";
    if ($dismissible) {
        $classes .= " alert-dismissible fade show";
    }
@endphp

<div {{ $attributes->merge(['class' => $classes]) }} role="alert">
    <div class="d-flex align-items-center">
        <i class="bi bi-{{ $mappedIcon }} me-2 fs-5"></i>
        <div>
            {{ $slot }}
        </div>
    </div>
    @if($dismissible)
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    @endif
</div>
