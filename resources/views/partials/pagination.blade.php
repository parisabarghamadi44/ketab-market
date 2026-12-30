@php
    $paginator = $paginator ?? null;
@endphp

@if($paginator && ($paginator->hasPages() || !empty($always)))
    @php
        $current = $paginator->currentPage();
        $last = $paginator->lastPage();
        $start = max(1, $current - 2);
        $end = min($last, $current + 2);
        $queryPaginator = $paginator->appends(request()->query());
    @endphp

    <nav class="custom-pagination" aria-label="صفحه‌بندی">
        @if($paginator->onFirstPage())
            <span class="pagination-btn disabled" aria-disabled="true">قبلی</span>
        @else
            <a href="{{ $queryPaginator->previousPageUrl() }}" class="pagination-btn" rel="prev">قبلی</a>
        @endif

        @if($start > 1)
            <a href="{{ $queryPaginator->url(1) }}" class="pagination-btn">{{ fa_num(1) }}</a>
            @if($start > 2)
                <span class="pagination-dots">…</span>
            @endif
        @endif

        @for($page = $start; $page <= $end; $page++)
            @if($page === $current)
                <span class="pagination-btn active" aria-current="page">{{ fa_num($page) }}</span>
            @else
                <a href="{{ $queryPaginator->url($page) }}" class="pagination-btn">{{ fa_num($page) }}</a>
            @endif
        @endfor

        @if($end < $last)
            @if($end < $last - 1)
                <span class="pagination-dots">…</span>
            @endif
            <a href="{{ $queryPaginator->url($last) }}" class="pagination-btn">{{ fa_num($last) }}</a>
        @endif

        @if($paginator->hasMorePages())
            <a href="{{ $queryPaginator->nextPageUrl() }}" class="pagination-btn" rel="next">بعدی</a>
        @else
            <span class="pagination-btn disabled" aria-disabled="true">بعدی</span>
        @endif
    </nav>
@endif
