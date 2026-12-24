@if ($paginator->hasPages())
    <nav class="mt-14 flex items-center justify-center gap-6" aria-label="Halaman">
        @if ($paginator->onFirstPage())
            <span class="opacity-50">Sebelumnya</span>
        @else
            <a class="tautan" href="{{ $paginator->previousPageUrl() }}" rel="prev">Sebelumnya</a>
        @endif

        <span>{{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}</span>

        @if ($paginator->hasMorePages())
            <a class="tautan" href="{{ $paginator->nextPageUrl() }}" rel="next">Berikutnya</a>
        @else
            <span class="opacity-50">Berikutnya</span>
        @endif
    </nav>
@endif
