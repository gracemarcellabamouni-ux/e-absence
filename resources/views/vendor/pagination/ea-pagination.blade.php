{{-- Pagination — gabarit maison (léger, cohérent avec les tokens .ea-*),
     à la place du rendu Tailwind par défaut de Laravel qu'aucune CSS de
     l'app ne stylise. Voir AppServiceProvider::boot() pour l'enregistrement
     en tant que vue de pagination par défaut. --}}
@if ($paginator->hasPages())
    <nav class="ea-pagination" role="navigation" aria-label="Pagination">
        <p class="ea-pagination__summary">
            {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} sur {{ $paginator->total() }}
        </p>

        <ul class="ea-pagination__list">
            {{-- Précédent --}}
            @if ($paginator->onFirstPage())
                <li class="ea-pagination__item ea-pagination__item--disabled" aria-disabled="true">
                    <span><i class="bi bi-chevron-left"></i></span>
                </li>
            @else
                <li class="ea-pagination__item">
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev"><i class="bi bi-chevron-left"></i></a>
                </li>
            @endif

            {{-- Numéros de page --}}
            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="ea-pagination__item ea-pagination__item--dots"><span>{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="ea-pagination__item ea-pagination__item--active" aria-current="page">
                                <span>{{ $page }}</span>
                            </li>
                        @else
                            <li class="ea-pagination__item">
                                <a href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Suivant --}}
            @if ($paginator->hasMorePages())
                <li class="ea-pagination__item">
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next"><i class="bi bi-chevron-right"></i></a>
                </li>
            @else
                <li class="ea-pagination__item ea-pagination__item--disabled" aria-disabled="true">
                    <span><i class="bi bi-chevron-right"></i></span>
                </li>
            @endif
        </ul>
    </nav>
@endif
