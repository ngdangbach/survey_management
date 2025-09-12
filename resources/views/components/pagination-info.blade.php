<div style="color: #AFAFAF">
    @if ($paginator->hasMorePages())
        {{ ($paginator->currentPage() - 1) * 10 + 1 }}~{{ $paginator->currentPage() * 10 }}
        件目を表示 / 全{{ $paginator->total() }}件
    @else
        {{ ($paginator->currentPage() - 1) * 10 + 1 }}~{{ ($paginator->currentPage() - 1) * 10 + $paginator->count() }}
        件目を表示 / 全{{ $paginator->total() }}件
    @endif
</div>
