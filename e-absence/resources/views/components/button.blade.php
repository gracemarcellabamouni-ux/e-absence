{{--
  Composant Bouton
  
  Exemple d'utilisation:
  <x-button variant="primary" size="lg" icon="plus" type="submit">
      Ajouter
  </x-button>
  <x-button variant="danger" outline href="/delete">
      Supprimer
  </x-button>
--}}
@props(['variant' => 'primary', 'size' => 'md', 'icon' => null, 'type' => 'button', 'outline' => false, 'href' => null])

@php
    $btnClass = $outline ? "btn-outline-{$variant}" : "btn-{$variant}";
    if ($size !== 'md') {
        $btnClass .= " btn-{$size}";
    }
    $classes = "btn {$btnClass}";
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <i class="bi bi-{{ $icon }} me-1"></i>
        @endif
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        @if($icon)
            <i class="bi bi-{{ $icon }} me-1"></i>
        @endif
        {{ $slot }}
    </button>
@endif
