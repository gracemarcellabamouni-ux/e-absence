@props(['items' => []])

{{-- 
    Example usage:
    <x-breadcrumb :items="[
        ['label' => 'Accueil', 'url' => '/dashboard'],
        ['label' => 'Recommandations', 'url' => '/recommandations'],
        ['label' => 'Ajouter']
    ]" />
--}}

@if(!empty($items))
<nav aria-label="breadcrumb">
    <ol class="breadcrumb mb-0">
        @foreach($items as $item)
            @if($loop->last || !isset($item['url']))
                <li class="breadcrumb-item active" aria-current="page">{{ $item['label'] }}</li>
            @else
                <li class="breadcrumb-item">
                    <a href="{{ $item['url'] }}">{{ $item['label'] }}</a>
                </li>
            @endif
        @endforeach
    </ol>
</nav>
@endif
