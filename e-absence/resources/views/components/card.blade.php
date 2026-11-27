{{--
  Composant Carte — bordure fine, sans ombre par défaut.

  Exemple d'utilisation:
  <x-card title="Titre de la carte" subtitle="Sous-titre" padding="true">
      <x-slot name="headerActions">
          <x-button size="sm">Action</x-button>
      </x-slot>
      Contenu de la carte
      <x-slot name="footer">
          Pied de page
      </x-slot>
  </x-card>
--}}
@props(['title' => null, 'subtitle' => null, 'padding' => true, 'shadow' => false, 'headerActions' => null])

<div {{ $attributes->merge(['class' => 'card ' . ($shadow ? 'shadow-sm' : '')]) }}>
    @if($title || $headerActions)
        <div class="card-header ea-card-header d-flex justify-content-between align-items-center">
            <div>
                @if($title)
                    <h3 class="card-title ea-card-title mb-0">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <small class="text-muted">{{ $subtitle }}</small>
                @endif
            </div>
            @if($headerActions)
                <div>
                    {{ $headerActions }}
                </div>
            @endif
        </div>
    @endif

    <div class="card-body {{ $padding ? 'p-4' : 'p-0' }}">
        {{ $slot }}
    </div>

    @if(isset($footer))
        <div class="card-footer">
            {{ $footer }}
        </div>
    @endif
</div>
