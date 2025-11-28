@if ($paginator->hasPages())
    <div class="pagesDiv">
        <ul class="pagination">
            {{-- Anterior Page Link --}}
            @if ($paginator->onFirstPage())
                <li class="disabled" aria-disabled="true">
                    <span class="pageNroClickActual" aria-hidden="true">&lsaquo;</span>
                </li>
            @else
                <li>
                    <a href="#" class="pageNroClick" data-url="{{ $paginator->previousPageUrl() }}" rel="prev">&lsaquo;</a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @foreach ($elements as $element)
                {{-- "Three Dots" Separator --}}
                @if (is_string($element))
                    <li class="disabled" aria-disabled="true"><span class="pageNroClickActual">{{ $element }}</span></li>
                @endif

                {{-- Array Of Links --}}
                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="active" aria-current="page">
                                <span class="pageNroClickActual">{{ $page }}</span>
                            </li>
                        @else
                            <li>
                                <a href="#" class="pageNroClick" data-url="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            {{-- Siguiente Page Link --}}
            @if ($paginator->hasMorePages())
                <li>
                    <a href="#" class="pageNroClick" data-url="{{ $paginator->nextPageUrl() }}" rel="next">&rsaquo;</a>
                </li>
            @else
                <li class="disabled" aria-disabled="true">
                    <span class="pageNroClickActual" aria-hidden="true">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </div>
@endif
