@if ($paginator->hasPages())
    <nav aria-label="Navigasi halaman">
        <ul class="kd-pagination">
            @if ($paginator->onFirstPage())
                <li class="kd-page-item is-disabled" aria-disabled="true">
                    <span class="kd-page-link">&lsaquo;</span>
                </li>
            @else
                <li class="kd-page-item">
                    <a class="kd-page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya">&lsaquo;</a>
                </li>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="kd-page-item is-disabled" aria-disabled="true">
                        <span class="kd-page-link">{{ $element }}</span>
                    </li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li class="kd-page-item is-active" aria-current="page">
                                <span class="kd-page-link">{{ $page }}</span>
                            </li>
                        @else
                            <li class="kd-page-item">
                                <a class="kd-page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <li class="kd-page-item">
                    <a class="kd-page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya">&rsaquo;</a>
                </li>
            @else
                <li class="kd-page-item is-disabled" aria-disabled="true">
                    <span class="kd-page-link">&rsaquo;</span>
                </li>
            @endif
        </ul>
    </nav>
@endif
