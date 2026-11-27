{{--
  Composant Modale
  
  Exemple d'utilisation:
  <x-modal id="myModal" title="Confirmation" size="lg" confirmText="Valider" static="true">
      Êtes-vous sûr de vouloir continuer ?
  </x-modal>
--}}
@props(['id' => 'modal', 'title' => '', 'size' => 'md', 'confirmText' => 'Confirmer', 'cancelText' => 'Annuler', 'confirmVariant' => 'primary', 'static' => false])

<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="{{ $id }}Label" aria-hidden="true" @if($static) data-bs-backdrop="static" data-bs-keyboard="false" @endif {{ $attributes }}>
    <div class="modal-dialog modal-{{ $size }}">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="{{ $id }}Label">{{ $title }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{ $slot }}
            </div>
            @if(isset($footer))
                <div class="modal-footer">
                    {{ $footer }}
                </div>
            @else
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">{{ $cancelText }}</button>
                    <button type="button" class="btn btn-{{ $confirmVariant }}">{{ $confirmText }}</button>
                </div>
            @endif
        </div>
    </div>
</div>
