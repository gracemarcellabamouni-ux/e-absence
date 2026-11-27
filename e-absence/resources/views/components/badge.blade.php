{{--
  Composant Badge — piloté uniquement par $variant (voir les enums App\Enums\*::badgeVariant())
  Pas de correspondance texte->couleur ici : le variant est toujours déterminé côté PHP par l'enum,
  pour éviter toute divergence entre le libellé affiché et la couleur.

  Style "pastille douce" (fond teinté clair + texte saturé), fidèle aux badges de statut
  de l'application (texte coloré sur fond pastel).

  Exemple d'utilisation:
  <x-badge variant="success" label="Réalisée" />
  <x-badge variant="secondary" :pill="false">Texte personnalisé</x-badge>
--}}
@props(['variant' => 'primary', 'pill' => true, 'label' => null])

@php
    // Classe dédiée par variante (ea-badge-soft--*) plutôt que la combinaison
    // Bootstrap bg-{variant} + bg-opacity-* + text-{variant} : sur ce gabarit
    // (core.css Materio), --bs-bg-opacity est réinitialisée à 1 par la règle
    // .bg-{variant} elle-même, plus tardive dans la feuille de styles — le
    // fond reste donc plein et devient de la même couleur que le texte
    // (texte invisible). Voir _custom.css pour les couleurs pastel réelles.
    $classes = "badge ea-badge-soft ea-badge-soft--{$variant} fw-medium";
    if ($pill) {
        $classes .= " rounded-pill";
    }
@endphp

<span {{ $attributes->merge(['class' => $classes]) }}>
    {{ $label ?? $slot }}
</span>
