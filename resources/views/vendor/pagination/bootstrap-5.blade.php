@if ($paginator->hasPages())
    <nav class="d-flex flex-wrap align-items-center justify-content-between gap-2 w-100" aria-label="Navigasi Halaman">
        {{-- Tampilan Mobile (< 576px): Tombol Sebelumnya & Berikutnya Proporsional --}}
        <div class="d-flex justify-content-between align-items-center w-100 d-sm-none gap-2">
            @if ($paginator->onFirstPage())
                <span class="btn btn-sm btn-outline-secondary disabled rounded-2 px-3 py-1 opacity-50 text-nowrap" style="font-size: 0.8rem;">
                    &laquo; Sebelumnya
                </span>
            @else
                <a class="btn btn-sm btn-outline-primary rounded-2 px-3 py-1 shadow-sm text-nowrap" href="{{ $paginator->previousPageUrl() }}" rel="prev" style="font-size: 0.8rem;">
                    &laquo; Sebelumnya
                </a>
            @endif

            <span class="small text-muted font-monospace text-nowrap" style="font-size: 0.76rem;">
                Hal {{ $paginator->currentPage() }} dari {{ $paginator->lastPage() }}
            </span>

            @if ($paginator->hasMorePages())
                <a class="btn btn-sm btn-outline-primary rounded-2 px-3 py-1 shadow-sm text-nowrap" href="{{ $paginator->nextPageUrl() }}" rel="next" style="font-size: 0.8rem;">
                    Berikutnya &raquo;
                </a>
            @else
                <span class="btn btn-sm btn-outline-secondary disabled rounded-2 px-3 py-1 opacity-50 text-nowrap" style="font-size: 0.8rem;">
                    Berikutnya &raquo;
                </span>
            @endif
        </div>

        {{-- Tampilan Desktop & Tablet (>= 576px): Menampilkan X sampai Y dari Z data & Tombol Navigasi --}}
        <div class="d-none d-sm-flex align-items-center justify-content-between flex-wrap gap-2 w-100">
            <div class="small text-muted text-nowrap">
                Menampilkan <span class="fw-bold text-dark">{{ $paginator->firstItem() }}</span> sampai <span class="fw-bold text-dark">{{ $paginator->lastItem() }}</span> dari <span class="fw-bold text-dark">{{ $paginator->total() }}</span> data
            </div>

            <div>
                <ul class="pagination pagination-sm mb-0">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item disabled" aria-disabled="true" aria-label="Sebelumnya">
                            <span class="page-link" aria-hidden="true">&lsaquo;</span>
                        </li>
                    @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya">&lsaquo;</a>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)
                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)
                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                                @else
                                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya">&rsaquo;</a>
                        </li>
                    @else
                        <li class="page-item disabled" aria-disabled="true" aria-label="Berikutnya">
                            <span class="page-link" aria-hidden="true">&rsaquo;</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
@endif
