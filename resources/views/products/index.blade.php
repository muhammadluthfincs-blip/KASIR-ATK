@extends('layouts.app')

@section('title', 'Data & Katalog Produk ATK')
@section('page_title', 'Data & Katalog Produk ATK')
@section('page_subtitle', 'Katalog master barang, pengecekan harga jual, varian warna, dan sisa stok fisik')

@section('styles')
<style>
    .mobile-pagination .pagination {
        margin: 0;
        flex-wrap: wrap;
        justify-content: center;
        gap: 4px;
    }
    .mobile-pagination .page-item .page-link {
        border-radius: 8px !important;
        font-size: 0.82rem;
        padding: 7px 14px;
        color: #1e293b;
        border: 1px solid #cbd5e1;
        font-weight: 600;
        min-width: 38px;
        min-height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        background-color: #ffffff;
        box-shadow: 0 1px 2px rgba(0,0,0,0.04);
    }
    .mobile-pagination .page-item.active .page-link {
        background-color: #2563eb !important;
        border-color: #2563eb !important;
        color: #ffffff !important;
        box-shadow: 0 2px 4px rgba(37,99,235,0.25);
    }
    .mobile-pagination .page-item.disabled .page-link {
        color: #94a3b8 !important;
        background-color: #f8fafc !important;
        border-color: #e2e8f0 !important;
        box-shadow: none;
    }
</style>
@endsection

@section('content')
<!-- Filter & Pencarian Bar -->
<div class="card mb-4 border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
    <div class="card-body p-3">
        <form action="{{ route('products.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-lg-4 col-md-12 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, varian, kode, atau barcode..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <select name="color" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Varian Warna</option>
                    @foreach($colorOptions as $cKey => $cLabel)
                        <option value="{{ $cKey }}" {{ ($color ?? '') === $cKey ? 'selected' : '' }}>{{ $cLabel }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 col-md-3 col-6">
                <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Status Stok</option>
                    <option value="aman" {{ $status === 'aman' ? 'selected' : '' }}>Stok Aman</option>
                    <option value="menipis" {{ $status === 'menipis' ? 'selected' : '' }}>Stok Menipis</option>
                    <option value="habis" {{ $status === 'habis' ? 'selected' : '' }}>Stok Habis</option>
                    <option value="jasa" {{ $status === 'jasa' ? 'selected' : '' }}>Jasa / Layanan</option>
                </select>
            </div>
            <div class="col-lg-2 col-md-3 col-6 d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary w-100 d-flex align-items-center justify-content-center gap-1 shadow-sm text-nowrap">
                    <i class="fa-solid fa-filter"></i>
                    <span>Filter</span>
                </button>
                @if($search || $categoryId || $status || !empty($color))
                <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Tabel Katalog Produk -->
<div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
    <div class="card-header bg-white py-3 px-3 px-sm-4 d-flex align-items-center justify-content-between flex-wrap gap-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark fs-6">Katalog Produk ATK</span>
            <span class="badge bg-light text-secondary border fw-medium px-2 py-1" style="font-size: 0.75rem;">Total {{ $products->total() }} barang</span>
        </div>
        @if(auth()->user()->role === 'admin')
        <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary d-flex align-items-center gap-2 shadow-sm text-nowrap">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk Baru</span>
        </a>
        @endif
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table View (Layar Tablet & Desktop >= 768px) -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead style="background-color: #f8fafc; border-bottom: 2px solid #e2e8f0;">
                    <tr>
                        <th style="width: 50px;" class="text-center text-secondary small fw-bold">No</th>
                        <th class="text-secondary small fw-bold" style="min-width: 150px;">Kode / Barcode</th>
                        <th class="text-secondary small fw-bold" style="min-width: 240px;">Nama Barang & Varian</th>
                        <th class="text-secondary small fw-bold" style="min-width: 140px;">Kategori</th>
                        <th class="text-secondary small fw-bold text-center" style="min-width: 90px;">Satuan</th>
                        @if(auth()->user()->role === 'admin')
                        <th class="text-secondary small fw-bold text-end" style="min-width: 120px;">Harga Beli</th>
                        @endif
                        <th class="text-secondary small fw-bold text-end" style="min-width: 120px;">Harga Jual</th>
                        <th class="text-secondary small fw-bold text-center" style="min-width: 100px;">Sisa Stok</th>
                        <th class="text-secondary small fw-bold text-center" style="min-width: 130px;">Status</th>
                        <th class="text-secondary small fw-bold text-center" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $index => $prod)
                    <tr>
                        <td class="text-center text-muted small">{{ $products->firstItem() + $index }}</td>
                        <td>
                            <div class="font-monospace fw-bold text-dark" style="font-size: 0.88rem;">{{ $prod->kode_barang }}</div>
                            <div class="small text-muted font-monospace d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-barcode text-primary"></i>
                                <span>{{ $prod->barcode ?? $prod->kode_barang }}</span>
                            </div>
                            <button type="button" class="btn btn-link p-0 text-decoration-none d-inline-flex align-items-center gap-1 mt-1 text-primary fw-medium" style="font-size: 0.72rem;" data-bs-toggle="modal" data-bs-target="#quickDetailModal{{ $prod->id }}" title="Lihat Barcode Garis & Cetak Label">
                                <i class="fa-solid fa-eye"></i> <span>Lihat Barcode</span>
                            </button>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark" style="font-size: 0.9rem;">
                                {{ $prod->nama_barang }}
                            </div>
                            @if($prod->variant_badge)
                                <div class="mt-1">
                                    <span class="badge" style="background-color: {{ $prod->variant_badge['bg'] }}; color: {{ $prod->variant_badge['text'] }}; font-size: 0.72rem; padding: 3px 8px; border-radius: 6px; font-weight: 600;">
                                        <span style="color: {{ $prod->variant_badge['dot'] }}; margin-right: 3px;">●</span> {{ $prod->variant_badge['label'] }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-light text-secondary border px-2 py-1 fw-medium" style="font-size: 0.78rem;">
                                {{ $prod->category->name ?? '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-light text-dark border px-2 py-1 fw-normal" style="font-size: 0.78rem;">
                                {{ $prod->satuan }}
                            </span>
                        </td>
                        @if(auth()->user()->role === 'admin')
                        <td class="text-end text-muted small">
                            Rp {{ number_format($prod->harga_beli, 0, ',', '.') }}
                        </td>
                        @endif
                        <td class="text-end fw-bold text-primary" style="font-size: 0.95rem;">
                            <div>Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</div>
                            @if($prod->min_grosir && $prod->harga_grosir)
                                <small class="badge bg-info bg-opacity-10 text-info border border-info-subtle fw-semibold" style="font-size: 0.68rem;">
                                    Grosir ≥{{ $prod->min_grosir }}: Rp {{ number_format($prod->harga_grosir, 0, ',', '.') }}
                                </small>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($prod->is_service)
                                <span class="text-info fw-semibold small">Tanpa Stok</span>
                            @else
                                <div class="fw-bold {{ $prod->stok <= $prod->stok_minimum ? ($prod->stok <= 0 ? 'text-danger' : 'text-warning-emphasis') : 'text-success' }}" style="font-size: 0.95rem;">
                                    {{ $prod->stok }}
                                </div>
                                <small class="text-muted d-block" style="font-size: 0.72rem;">Min: {{ $prod->stok_minimum }}</small>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($prod->is_service)
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1 fw-semibold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-briefcase me-1"></i> Jasa / Layanan
                                </span>
                            @elseif($prod->stok <= 0)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-semibold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Stok Habis
                                </span>
                            @elseif($prod->stok <= $prod->stok_minimum)
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 fw-semibold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Stok Menipis
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold" style="font-size: 0.75rem;">
                                    <i class="fa-solid fa-circle-check me-1"></i> Stok Aman
                                </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1 align-items-center">
                                <button type="button" class="btn btn-sm btn-outline-primary px-2 py-1" data-bs-toggle="modal" data-bs-target="#quickDetailModal{{ $prod->id }}" title="Lihat Detail Barang">
                                    <i class="fa-regular fa-id-card"></i>
                                </button>

                                @if(auth()->user()->role === 'admin')
                                <a href="{{ route('products.edit', $prod->id) }}" class="btn btn-sm btn-outline-secondary px-2 py-1" title="Edit Produk">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <form action="{{ route('products.destroy', $prod->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus produk {{ $prod->nama_barang }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-2 py-1" title="Hapus Produk">
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ auth()->user()->role === 'admin' ? 10 : 9 }}" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-box-open fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada produk ATK yang cocok dengan filter.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card List View (Layar Ponsel < 768px: Responsif, Rapi, Bebas Scroll Horizontal) -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @forelse($products as $index => $prod)
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white" style="border: 1px solid #e2e8f0 !important;">
                    <!-- Baris Atas: Kode Barang & Status Stok -->
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div class="d-flex align-items-center gap-1">
                            <span class="text-muted small">#{{ $products->firstItem() + $index }}</span>
                            <span class="badge bg-light text-dark border font-monospace" style="font-size: 0.76rem;">{{ $prod->kode_barang }}</span>
                        </div>
                        <div>
                            @if($prod->is_service)
                                <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-2 py-1 fw-semibold" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-briefcase me-1"></i> Jasa
                                </span>
                            @elseif($prod->stok <= 0)
                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1 fw-semibold" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-circle-xmark me-1"></i> Habis
                                </span>
                            @elseif($prod->stok <= $prod->stok_minimum)
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1 fw-semibold" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-triangle-exclamation me-1"></i> Menipis
                                </span>
                            @else
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1 fw-semibold" style="font-size: 0.72rem;">
                                    <i class="fa-solid fa-circle-check me-1"></i> Aman
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Nama Barang (Utuh, Jelas & Nyaman Dibaca) -->
                    <h6 class="fw-bold text-dark mb-1" style="font-size: 0.95rem; line-height: 1.35;">
                        {{ $prod->nama_barang }}
                    </h6>

                    <!-- Badges Info -->
                    <div class="d-flex align-items-center gap-1 flex-wrap mb-2">
                        @if($prod->variant_badge)
                            <span class="badge" style="background-color: {{ $prod->variant_badge['bg'] }}; color: {{ $prod->variant_badge['text'] }}; font-size: 0.72rem; padding: 2px 7px; border-radius: 6px; font-weight: 600;">
                                <span style="color: {{ $prod->variant_badge['dot'] }}; margin-right: 3px;">●</span> {{ $prod->variant_badge['label'] }}
                            </span>
                        @endif
                        <span class="badge bg-light text-secondary border" style="font-size: 0.72rem;">
                            {{ $prod->category->name ?? '-' }}
                        </span>
                        <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-barcode text-primary me-1"></i>{{ $prod->barcode ?: $prod->kode_barang }}
                        </span>
                    </div>

                    <!-- Kotak Harga & Sisa Stok -->
                    <div class="p-2 bg-light rounded-2 d-flex justify-content-between align-items-center mb-3 border">
                        <div>
                            <span class="text-muted d-block" style="font-size: 0.68rem; text-transform: uppercase;">Harga Jual</span>
                            <span class="fw-bold text-primary fs-6">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</span>
                            <small class="text-muted">/ {{ $prod->satuan }}</small>
                            @if($prod->min_grosir && $prod->harga_grosir)
                                <div class="text-info fw-semibold" style="font-size: 0.72rem;">Grosir ≥{{ $prod->min_grosir }}: Rp {{ number_format($prod->harga_grosir, 0, ',', '.') }}</div>
                            @endif
                        </div>
                        <div class="text-end">
                            <span class="text-muted d-block" style="font-size: 0.68rem; text-transform: uppercase;">Sisa Stok</span>
                            @if($prod->is_service)
                                <span class="fw-bold text-info" style="font-size: 0.85rem;">Non-Stok</span>
                            @else
                                <span class="fw-bold font-monospace fs-6 {{ $prod->stok <= 0 ? 'text-danger' : ($prod->stok <= $prod->stok_minimum ? 'text-warning-emphasis' : 'text-success') }}">
                                    {{ $prod->stok }} {{ $prod->satuan }}
                                </span>
                                <small class="text-muted d-block" style="font-size: 0.68rem;">Min: {{ $prod->stok_minimum }}</small>
                            @endif
                        </div>
                    </div>

                    <!-- Tombol Aksi di Layar HP (Besar, Rapi & Mudah Ditekan) -->
                    <div class="d-flex align-items-stretch gap-2 mt-1">
                        <button type="button" class="btn btn-sm btn-outline-primary flex-grow-1 d-flex align-items-center justify-content-center gap-2 py-2 px-3 fw-semibold rounded-3 shadow-sm" style="font-size: 0.82rem; min-height: 42px;" data-bs-toggle="modal" data-bs-target="#quickDetailModal{{ $prod->id }}">
                            <i class="fa-solid fa-barcode fs-6"></i>
                            <span class="text-nowrap">Lihat Barcode & Detail</span>
                        </button>
                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('products.edit', $prod->id) }}" class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center px-3 py-2 rounded-3 shadow-sm" style="min-width: 44px; min-height: 42px;" title="Edit Produk">
                            <i class="fa-solid fa-pen-to-square fs-6"></i>
                        </a>
                        @endif
                    </div>
                </div>
                @empty
                <div class="text-center py-5 text-muted bg-white rounded-3 p-3">
                    <i class="fa-solid fa-box-open fs-2 d-block mb-2 opacity-50"></i>
                    Tidak ada produk ATK yang cocok dengan filter.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Modals Quick Detail & Visual Barcode (Satu Definisi untuk Setiap Produk) -->
    @foreach($products as $prod)
    <div class="modal fade" id="quickDetailModal{{ $prod->id }}" tabindex="-1" aria-hidden="true" style="text-align: left;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header border-bottom py-3">
                    <h6 class="modal-title fw-bold text-dark d-flex align-items-center gap-2">
                        <i class="fa-solid fa-box-archive text-primary"></i>
                        <span>Detail Informasi Produk ATK</span>
                    </h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-sm-4">
                    <!-- Visual Barcode Card -->
                    <div class="text-center mb-3 p-3 bg-white rounded-3 border shadow-sm">
                        <div class="small text-muted text-uppercase fw-semibold mb-1" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            <i class="fa-solid fa-barcode text-primary me-1"></i>Barcode Fisik Produk (Bisa di-scan kamera HP)
                        </div>
                        <div class="d-flex justify-content-center align-items-center mb-2" style="overflow-x: auto; min-height: 65px;">
                            <svg id="barcodeSvgModal{{ $prod->id }}" class="barcode-svg" data-barcode="{{ $prod->barcode ?: $prod->kode_barang }}" style="max-width: 100%; height: 58px;"></svg>
                        </div>
                        <div class="d-flex justify-content-center gap-2 mt-2">
                            <button type="button" class="btn btn-sm btn-outline-primary py-1 px-3" style="font-size: 0.78rem;" 
                                    onclick="printSingleBarcode('{{ $prod->id }}', '{{ addslashes($prod->nama_barang) }}', '{{ number_format($prod->harga_jual, 0, ',', '.') }}')">
                                <i class="fa-solid fa-print me-1"></i> Cetak Stiker Label
                            </button>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="text-secondary small fw-semibold">Nama Barang & Varian:</label>
                        <div class="fs-6 fw-bold text-dark">{{ $prod->nama_barang }}</div>
                        @if($prod->variant_badge)
                            <span class="badge mt-1" style="background-color: {{ $prod->variant_badge['bg'] }}; color: {{ $prod->variant_badge['text'] }}; font-size: 0.75rem; padding: 4px 10px; border-radius: 6px;">
                                <span style="color: {{ $prod->variant_badge['dot'] }}; margin-right: 4px;">●</span> Varian: {{ $prod->variant_badge['label'] }}
                            </span>
                        @endif
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="text-secondary small fw-semibold">Kode Barang:</label>
                            <div class="font-monospace fw-bold">{{ $prod->kode_barang }}</div>
                        </div>
                        <div class="col-6">
                            <label class="text-secondary small fw-semibold">Kategori:</label>
                            <div><span class="badge bg-light text-dark border">{{ $prod->category->name ?? '-' }}</span></div>
                        </div>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="text-secondary small fw-semibold">Harga Jual:</label>
                            <div class="fs-5 fw-bold text-primary">Rp {{ number_format($prod->harga_jual, 0, ',', '.') }}</div>
                            <small class="text-muted">per {{ $prod->satuan }}</small>
                        </div>
                        <div class="col-6">
                            <label class="text-secondary small fw-semibold">Sisa Stok Fisik:</label>
                            <div class="fs-5 fw-bold {{ $prod->stok <= $prod->stok_minimum ? 'text-danger' : 'text-success' }}">
                                {{ $prod->stok }} <span class="fs-6 fw-normal text-muted">{{ $prod->satuan }}</span>
                            </div>
                            <small class="text-muted">Batas Minimum: {{ $prod->stok_minimum }} {{ $prod->satuan }}</small>
                        </div>
                    </div>

                    @if($prod->deskripsi)
                    <div class="mb-2">
                        <label class="text-secondary small fw-semibold">Keterangan / Lokasi Rak:</label>
                        <div class="small text-muted p-2 bg-light rounded border">{{ $prod->deskripsi }}</div>
                    </div>
                    @endif
                </div>
                <div class="modal-footer border-top py-2 px-3">
                    <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
                    <a href="{{ route('stocks.card', $prod->id) }}" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-1">
                        <i class="fa-solid fa-list-check"></i>
                        <span>Lihat Kartu Stok</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
    @endforeach

    @if($products->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $products->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        function renderAllBarcodes() {
            if (typeof JsBarcode === 'undefined') return;
            document.querySelectorAll('.barcode-svg').forEach(function(el) {
                const val = el.getAttribute('data-barcode');
                if (val && !el.hasAttribute('data-rendered')) {
                    try {
                        JsBarcode(el, val, {
                            format: "CODE128",
                            width: 2,
                            height: 50,
                            displayValue: true,
                            fontSize: 12,
                            font: "monospace",
                            margin: 4
                        });
                        el.setAttribute('data-rendered', 'true');
                    } catch(e) {
                        console.error("JsBarcode error:", e);
                    }
                }
            });
        }

        renderAllBarcodes();

        // Re-render when any modal is opened
        document.querySelectorAll('.modal').forEach(function(m) {
            m.addEventListener('shown.bs.modal', function () {
                renderAllBarcodes();
            });
        });
    });

    // Pure DOM iframe printing (Zero HTML string tags, impossible to leak into page)
    function printSingleBarcode(prodId, productName, priceText) {
        const svgEl = document.getElementById('barcodeSvgModal' + prodId);
        if (!svgEl) return;

        let iframe = document.getElementById('barcodePrintFrame');
        if (!iframe) {
            iframe = document.createElement('iframe');
            iframe.id = 'barcodePrintFrame';
            iframe.style.position = 'fixed';
            iframe.style.right = '0';
            iframe.style.bottom = '0';
            iframe.style.width = '0';
            iframe.style.height = '0';
            iframe.style.border = '0';
            iframe.style.visibility = 'hidden';
            document.body.appendChild(iframe);
        }

        const doc = iframe.contentDocument || iframe.contentWindow.document;
        doc.body.innerHTML = '';
        if (doc.head) {
            doc.head.innerHTML = '';
        }

        const style = doc.createElement('style');
        style.type = 'text/css';
        style.textContent = '@page { size: auto; margin: 0; } ' +
            'body { font-family: Arial, sans-serif; text-align: center; padding: 14px; margin: 0; background: #fff; } ' +
            '.barcode-card { display: inline-block; border: 1px dashed #444; padding: 12px 16px; border-radius: 8px; max-width: 290px; } ' +
            '.store-title { font-size: 10px; font-weight: bold; color: #555; text-transform: uppercase; letter-spacing: 0.5px; } ' +
            '.prod-title { font-size: 13px; font-weight: bold; margin: 4px 0; color: #000; line-height: 1.25; } ' +
            '.price-title { font-size: 16px; font-weight: bold; color: #000; margin-top: 4px; } ' +
            'svg { max-width: 100%; height: auto; display: block; margin: 4px auto; }';
        doc.head.appendChild(style);

        const card = doc.createElement('div');
        card.className = 'barcode-card';

        const storeEl = doc.createElement('div');
        storeEl.className = 'store-title';
        storeEl.textContent = 'ATK POS \u2022 TOKO ALAT TULIS';
        card.appendChild(storeEl);

        const titleEl = doc.createElement('div');
        titleEl.className = 'prod-title';
        titleEl.textContent = productName;
        card.appendChild(titleEl);

        const cloneSvg = svgEl.cloneNode(true);
        cloneSvg.removeAttribute('id');
        cloneSvg.style.maxWidth = '100%';
        cloneSvg.style.height = 'auto';
        cloneSvg.style.display = 'block';
        cloneSvg.style.margin = '4px auto';
        card.appendChild(cloneSvg);

        const priceEl = doc.createElement('div');
        priceEl.className = 'price-title';
        priceEl.textContent = 'Rp ' + priceText;
        card.appendChild(priceEl);

        doc.body.appendChild(card);

        setTimeout(function () {
            iframe.contentWindow.focus();
            iframe.contentWindow.print();
        }, 250);
    }
</script>
@endsection
