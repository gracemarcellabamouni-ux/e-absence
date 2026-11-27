{{--
  Composant Carte de chiffre clé : carte plate, bordure fine,
  libellé discret en majuscules, grande valeur, légende optionnelle.
  Pas d'icône décorative ni d'ombre.

  Exemple d'utilisation:
  <x-stat-card value="150" label="Recommandations" sub="Ce trimestre" variant="success" />
--}}
@props(['value' => '0', 'label' => '', 'sub' => null, 'icon' => null, 'trend' => null, 'trendValue' => null, 'variant' => null])

@php
    $valueColorClass = match ($variant) {
        'success' => 'ea-kpi-value--success',
        'danger' => 'ea-kpi-value--danger',
        'warning' => 'ea-kpi-value--warning',
        default => '',
    };
@endphp

<div {{ $attributes->merge(['class' => 'card ea-kpi-card']) }}>
    <div class="card-body">
        <p class="ea-kpi-label mb-0">{{ $label }}</p>
        <p class="ea-kpi-value {{ $valueColorClass }}">{{ $value }}</p>
        @if($sub)
            <p class="ea-kpi-sub mb-0">{{ $sub }}</p>
        @endif
        @if($trend)
            <div class="ea-kpi-trend mt-1 {{ $trend === 'up' ? 'trend-up' : 'trend-down' }}">
                <i class="bi bi-arrow-{{ $trend === 'up' ? 'up' : 'down' }}"></i>
                <span>{{ $trendValue }}</span>
            </div>
        @endif
    </div>
</div>
