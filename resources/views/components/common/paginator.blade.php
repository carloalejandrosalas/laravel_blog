<nav class="paginator" aria-label="Pagination">
    @if ($totalPages > 0)
        <ul class="paginator__list">
            @if ($currentPage > 1)
                <li>
                    <a href="{{ url()->query($baseUrl, array_merge(request()->query(), [$pageArg => $previousPage()])) }}"
                        class="paginator__link" aria-label="Previous page">
                        <i data-feather="chevron-left" aria-hidden="true"></i>
                    </a>
                </li>
            @else
                <li>
                    <span class="paginator__link paginator__link--disabled" aria-disabled="true"
                        aria-label="Previous page">
                        <i data-feather="chevron-left" aria-hidden="true"></i>
                    </span>
                </li>
            @endif

            @for ($i = 1; $i <= $totalPages; $i++)
                <li>
                    <a class="paginator__link {{ $i === $currentPage ? 'paginator__link--active' : '' }}"
                        @if ($i === $currentPage) aria-current="page" @endif
                        aria-label="Page {{ $i }}"
                        href="{{ url()->query($baseUrl, array_merge(request()->query(), [$pageArg => $i])) }}">{{ $i }}</a>
                </li>
            @endfor

            @if ($currentPage < $totalPages)
                <li>
                    <a href="{{ url()->query($baseUrl, array_merge(request()->query(), [$pageArg => $nextPage()])) }}"
                        class="paginator__link" aria-label="Next page">
                        <i data-feather="chevron-right" aria-hidden="true"></i>
                    </a>
                </li>
            @else
                <li>
                    <span class="paginator__link paginator__link--disabled" aria-disabled="true" aria-label="Next page">
                        <i data-feather="chevron-right" aria-hidden="true"></i>
                    </span>
                </li>
            @endif
        </ul>
    @else
        <p class="paginator__empty">{{ $emptyMessage }}</p>
    @endif
</nav>
