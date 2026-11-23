@extends('layouts.app')

@section('title', 'Detail Produk: ' . $product->nama_barang)
@section('page_title', 'Detail Produk ATK')
@section('page_subtitle', 'Informasi spesifikasi, riwayat pergerakan stok, dan valuasi harga')

@section('content')
<div class="row g-4">
    <!-- Left Column: Product Summary Card -->
    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-body text-center p-4">
                <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width: 64px; height: 64px; font-size: 1.8rem; border-radius: 16px;">
                    <i class="fa-solid fa-box-open"></i>
                </div>
                <h5 class="fw-bold text-dark mb-1">{{ $product->nama_barang }}</h5>
                <span class="badge bg-light text-secondary border mb-3">{{ $product->category->name ?? 'Tanpa Kategori' }}</span>

                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge {{ $product->stock_status_badge['class'] }} px-3 py-2">
                        <i class="fa-solid {{ $product->stock_status_badge['icon'] }} me-1"></i>
                        {{ $product->stock_status_badge['label'] }}
                    </span>
                </div>

                <div class="p-3 bg-light rounded-3 mb-3 text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Kode Barang:</span>
                        <strong class="font-monospace">{{ $product->kode_barang }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Barcode:</span>
                        <strong class="font-monospace">{{ $product->barcode ?: '-' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Satuan:</span>
                        <strong>{{ $product->satuan }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted small">Stok Tersedia:</span>
                        <strong class="fs-5 text-primary">{{ $product->stok }} {{ $product->satuan }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Stok Minimum:</span>
                        <span class="text-muted">{{ $product->stok_minimum }} {{ $product->satuan }}</span>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <a href="{{ route('stocks.card', $product->id) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fa-solid fa-clipboard-list me-1"></i> Buka Kartu Stok Lengkap
                    </a>
                    <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-pen-to-square me-1"></i> Edit Data Produk
                    </a>
                </div>
            </div>
        </div>

        <!-- Visual Scannable Barcode Card -->
        <div class="card mb-4 border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center justify-content-between">
                <span class="fw-bold text-dark small text-uppercase">
                    <i class="fa-solid fa-barcode text-primary me-2"></i>Barcode Fisik Produk
                </span>
                <span class="badge bg-light text-secondary border font-monospace" style="font-size: 0.72rem;">
                    Code128
                </span>
            </div>
            <div class="card-body text-center p-3">
                <div class="p-3 bg-white rounded-3 border d-flex justify-content-center align-items-center mb-3" style="min-height: 90px; overflow-x: auto;">
                    <svg id="productVisualBarcode" style="max-width: 100%; height: auto;"></svg>
                </div>
                <div class="d-flex gap-2 justify-content-center flex-wrap">
                    <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-1 shadow-sm" 
                            onclick="printBarcodeLabel('{{ $product->barcode ?: $product->kode_barang }}', '{{ addslashes($product->nama_barang) }}', '{{ number_format($product->harga_jual, 0, ',', '.') }}', '{{ $product->kode_barang }}')">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak Label Stiker</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1" onclick="downloadBarcode()">
                        <i class="fa-solid fa-download"></i>
                        <span>Unduh SVG</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Pricing Card -->
        <div class="card">
            <div class="card-header bg-light">
                <span class="fw-bold small text-uppercase text-secondary">Analisa Harga & Margin</span>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Harga Beli (HPP):</span>
                    <strong class="text-dark">Rp {{ number_format($product->harga_beli, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Harga Jual:</span>
                    <strong class="text-primary fs-6">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</strong>
                </div>
                <hr class="my-2">
                @php
                    $labaUnit = $product->harga_jual - $product->harga_beli;
                    $margin = $product->harga_jual > 0 ? ($labaUnit / $product->harga_jual) * 100 : 0;
                @endphp
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted small">Laba Kotor Unit:</span>
                    <strong class="text-success">Rp {{ number_format($labaUnit, 0, ',', '.') }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span class="text-muted small">Persentase Margin:</span>
                    <strong class="badge bg-success bg-opacity-10 text-success fs-6">{{ number_format($margin, 1) }}%</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Description & Stock Movements History -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-light">
                <span class="fw-bold"><i class="fa-solid fa-circle-info text-primary me-2"></i>Deskripsi Produk</span>
            </div>
            <div class="card-body">
                <p class="mb-0 text-secondary">{{ $product->deskripsi ?: 'Tidak ada deskripsi atau spesifikasi tambahan untuk produk ini.' }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center bg-light">
                <span class="fw-bold"><i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>Riwayat Mutasi Stok Terakhir</span>
                <a href="{{ route('stocks.card', $product->id) }}" class="btn btn-sm btn-outline-primary">Lihat Semua Mutasi</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Tipe</th>
                                <th>Referensi</th>
                                <th class="text-center text-success">Masuk</th>
                                <th class="text-center text-danger">Keluar</th>
                                <th class="text-center">Sisa</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($product->stockMovements()->latest('tanggal')->limit(10)->get() as $mov)
                            <tr>
                                <td class="small">{{ $mov->tanggal->format('d/m/Y H:i') }}</td>
                                <td>
                                    @if($mov->tipe === 'masuk' || $mov->tipe === 'pembelian')
                                        <span class="badge bg-success bg-opacity-10 text-success">Masuk</span>
                                    @elseif($mov->tipe === 'penjualan')
                                        <span class="badge bg-primary bg-opacity-10 text-primary">Penjualan</span>
                                    @elseif($mov->tipe === 'keluar')
                                        <span class="badge bg-danger bg-opacity-10 text-danger">Keluar</span>
                                    @else
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ ucfirst($mov->tipe) }}</span>
                                    @endif
                                </td>
                                <td class="font-monospace small">{{ $mov->referensi ?: '-' }}</td>
                                <td class="text-center fw-bold text-success">{{ $mov->jumlah_masuk > 0 ? '+' . $mov->jumlah_masuk : '-' }}</td>
                                <td class="text-center fw-bold text-danger">{{ $mov->jumlah_keluar > 0 ? '-' . $mov->jumlah_keluar : '-' }}</td>
                                <td class="text-center fw-bold text-dark">{{ $mov->sisa_stok }}</td>
                                <td class="small text-muted">{{ $mov->alasan }} - {{ $mov->keterangan }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">Belum ada riwayat pergerakan stok untuk produk ini.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const barcodeVal = "{{ $product->barcode ?: $product->kode_barang }}";
        if (barcodeVal && typeof JsBarcode !== 'undefined') {
            try {
                JsBarcode("#productVisualBarcode", barcodeVal, {
                    format: "CODE128",
                    width: 2,
                    height: 55,
                    displayValue: true,
                    fontSize: 14,
                    font: "monospace",
                    margin: 8
                });
            } catch(e) {
                console.error("JsBarcode error:", e);
            }
        }
    });

    function printBarcodeLabel(barcodeValue, productName, priceText, skuText) {
        const printWindow = window.open('', '_blank', 'width=450,height=420');
        printWindow.document.write(`
            <!DOCTYPE html>
            <html>
            <head>
                <title>Cetak Barcode - ${productName}</title>
                <style>
                    @page { size: auto; margin: 0; }
                    body {
                        font-family: Arial, sans-serif;
                        text-align: center;
                        padding: 15px;
                        margin: 0;
                        background: #fff;
                    }
                    .barcode-card {
                        display: inline-block;
                        border: 1px dashed #777;
                        padding: 12px 18px;
                        border-radius: 8px;
                        max-width: 280px;
                    }
                    .store-title { font-size: 10px; font-weight: bold; color: #555; text-transform: uppercase; letter-spacing: 0.5px; }
                    .prod-title { font-size: 13px; font-weight: bold; margin: 4px 0; color: #000; line-height: 1.25; }
                    .price-title { font-size: 16px; font-weight: bold; color: #000; margin-top: 4px; }
                    svg { max-width: 100%; height: auto; }
                </style>
            </head>
            <body>
                <div class="barcode-card">
                    <div class="store-title">ATK POS • PERLENGKAPAN ALAT TULIS</div>
                    <div class="prod-title">${productName}</div>
                    <svg id="printSvg"></svg>
                    <div class="price-title">Rp ${priceText}</div>
                </div>
                <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"><\/script>
                <script>
                    window.onload = function() {
                        JsBarcode("#printSvg", "${barcodeValue}", {
                            format: "CODE128",
                            width: 2,
                            height: 55,
                            displayValue: true,
                            fontSize: 13,
                            font: "monospace",
                            margin: 6
                        });
                        setTimeout(function() {
                            window.print();
                            window.close();
                        }, 400);
                    };
                <\/script>
            </body>
            </html>
        `);
        printWindow.document.close();
    }

    function downloadBarcode() {
        const svg = document.getElementById("productVisualBarcode");
        if (!svg) return;
        const svgData = new XMLSerializer().serializeToString(svg);
        const svgBlob = new Blob([svgData], { type: "image/svg+xml;charset=utf-8" });
        const svgUrl = URL.createObjectURL(svgBlob);
        const downloadLink = document.createElement("a");
        downloadLink.href = svgUrl;
        downloadLink.download = "barcode_{{ $product->kode_barang }}.svg";
        document.body.appendChild(downloadLink);
        downloadLink.click();
        document.body.removeChild(downloadLink);
    }
</script>
@endsection

