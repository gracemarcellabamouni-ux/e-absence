{{--
  Composant Tableau de Données — lignes plates (divide-y) + survol léger,
  sans zébrage.

  Exemple d'utilisation:
  <x-data-table :headers="['Nom', 'Prénom', 'Email', 'Actions']" hover="true">
      <tr>
          <td>Doe</td>
          <td>John</td>
          <td>john@example.com</td>
          <td><x-button size="sm">Voir</x-button></td>
      </tr>
  </x-data-table>
--}}
@props(['headers' => [], 'striped' => false, 'hover' => true, 'bordered' => false, 'responsive' => true])

@php
    $tableClasses = 'table';
    if ($striped) $tableClasses .= ' table-striped';
    if ($hover) $tableClasses .= ' table-hover';
    if ($bordered) $tableClasses .= ' table-bordered';
@endphp

@if($responsive)
    <div class="table-responsive">
@endif

<table {{ $attributes->merge(['class' => $tableClasses]) }}>
    <thead class="table-light">
        <tr>
            @foreach($headers as $header)
                <th>{{ $header }}</th>
            @endforeach
        </tr>
    </thead>
    <tbody>
        {{ $slot }}
    </tbody>
</table>

@if($responsive)
    </div>
@endif
