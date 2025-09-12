<nav>
        <ul class="pagination">
            {{-- Previous button --}}
            @if ($paginator->onFirstPage())
                <li class="page-item disabled"><span class="page-link"><</span></li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev"><</a>
                </li>
            @endif

            @php
                $current = $paginator->currentPage();
                $last = $paginator->lastPage();
                $start = max(1, $current - 2); // lùi 2 trang
                $end = min($last, $current + 2); // tiến 2 trang

                // Nếu còn thiếu số để đủ 5 thì bù thêm
                if ($end - $start < 4) {
                    if ($start == 1) {
                        $end = min($start + 4, $last);
                    } else {
                        $start = max($end - 4, 1);
                    }
                }
            @endphp

            @for ($i = $start; $i <= $end; $i++)
                <li class="page-item {{ ($current == $i) ? 'active' : '' }}">
                    <a class="page-link" href="{{ $paginator->url($i) }}">{{ $i }}</a>
                </li>
            @endfor

            {{-- Next button --}}
            @if ($paginator->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next">></a>
                </li>
            @else
                <li class="page-item disabled"><span class="page-link">></span></li>
            @endif
        </ul>
    </nav>