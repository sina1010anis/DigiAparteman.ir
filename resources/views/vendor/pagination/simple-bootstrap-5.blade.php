@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation">
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link my-font-IYM co-sa-1 my-f-11">{!! __('pagination.previous') !!}</span>
                </li>
            @else
                <li class="page-item">
                    <a class=" h-100 my-font-IYM co-sa-1 my-f-11 my-font-IYM my-f-12 text-decoration-none  text-center mx-2 d-flex justify-content-center align-items-center flex-column co-sa-1" href="{{ $paginator->previousPageUrl() }}" rel="prev">
                        {!! __('pagination.previous') !!}
                    </a>
                </li>
            @endif

            {{-- Next Page Link --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class=" h-100 my-font-IYM co-sa-1 my-f-11 my-font-IYM my-f-12 text-decoration-none  text-center mx-2 d-flex justify-content-center align-items-center flex-column co-sa-1" href="{{ $paginator->nextPageUrl() }}" rel="next">{!! __('pagination.next') !!}</a>
                </li>
            @else
                <li class="page-item disabled" aria-disabled="true">
                    <span class="page-link my-font-IYM co-sa-1 my-f-11">{!! __('pagination.next') !!}</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
