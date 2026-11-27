{{--
  Composant Onglets de filtre (query string), utilisé sur les files d'attente
  (soumissions des structures, demandes d'abandon) pour basculer entre les
  statuts sans recharger toute la page de navigation.

  Exemple d'utilisation:
  <x-filter-tabs :tabs="[
      ['value' => 'valide', 'label' => 'Enregistrées'],
      ['value' => 'rejete', 'label' => 'Rejetées'],
  ]" :active="$statut" />
--}}
@props(['tabs' => [], 'active' => null, 'param' => 'statut'])

<div class="d-flex flex-wrap gap-2 mb-3">
    @foreach($tabs as $tab)
        @php($isActive = $active === $tab['value'])
        <a href="{{ request()->fullUrlWithQuery([$param => $tab['value']]) }}"
           class="btn btn-sm rounded-pill {{ $isActive ? 'btn-primary' : 'btn-outline-secondary' }}">
            {{ $tab['label'] }}
            @isset($tab['count'])
                <span class="badge rounded-pill ms-1 {{ $isActive ? 'bg-white text-primary' : 'bg-secondary' }}">{{ $tab['count'] }}</span>
            @endisset
        </a>
    @endforeach
</div>
