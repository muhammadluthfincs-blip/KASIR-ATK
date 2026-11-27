@if ($paginator->hasPages())
    <nav class="d-flex justify-content-between align-items-center w-100 gap-2" role="navigation" aria-label="Navigasi Halaman">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="btn btn-sm btn-outline-secondary disabled rounded-2 px-3 py-1 opacity-50 text-nowrap" style="font-size: 0.8rem;">
                &laquo; Sebelumnya
            </span>
        @else
            <a class="btn btn-sm btn-outline-primary rounded-2 px-3 py-1 shadow-sm text-nowrap" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="font-size: 0.8rem;">
                &laquo; Sebelumnya
            </a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a class="btn btn-sm btn-outline-primary rounded-2 px-3 py-1 shadow-sm text-nowrap" href="{{ $paginator->nextPageUrl() }}" rel="next" style="font-size: 0.8rem;">
                Berikutnya &raquo;
            </a>
        @else
            <span class="btn btn-sm btn-outline-secondary disabled rounded-2 px-3 py-1 opacity-50 text-nowrap" style="font-size: 0.8rem;">
                Berikutnya &raquo;
            </span>
        @endif
    </nav>
@endif
