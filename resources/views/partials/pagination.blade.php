@if($paginator->hasPages())
    <nav class="pagination"><a class="secondary {{ $paginator->onFirstPage() ? 'disabled' : '' }}"
            href="{{ $paginator->previousPageUrl() ?: '#' }}">Previous</a><span>Page {{ $paginator->currentPage() }} of
            {{ $paginator->lastPage() }}</span><a class="secondary {{ !$paginator->hasMorePages() ? 'disabled' : '' }}"
href="{{ $paginator->nextPageUrl() ?: '#' }}">Next</a></nav>@endif