@extends('layouts.app')

@section('title', 'Laporan & Keuntungan')
@section('page_title', 'Laporan Operasional & Analisa Keuntungan')
@section('page_subtitle', 'Laporan komprehensif penjualan, pembelian, pergerakan stok, dan laba kotor toko')

@section('content')
<!-- Filter & Export Action Bar -->
<div class="card mb-4">
    <div class="card-body p-3">
        <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="col-md-3 col-6">
                <label class="form-label small text-muted mb-1">Dari Tanggal:</label>
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
            </div>
            <div class="col-md-3 col-6">
                <label class="form-label small text-muted mb-1">Sampai Tanggal:</label>
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
            </div>
            <div class="col-md-2 col-12 d-flex align-items-end">
                <button type="submit" class="btn btn-sm btn-primary w-100">
                    <i class="fa-solid fa-filter me-1"></i> Terapkan Periode
                </button>
            </div>
            <div class="col-md-4 col-12 d-flex flex-wrap justify-content-md-end align-items-end gap-2">
                <a href="{{ route('reports.export-excel', ['tab' => $tab, 'start_date' => $startDate, 'end_date' => $endDate]) }}" class="btn btn-sm btn-success flex-grow-1 flex-md-grow-0 text-nowrap">
                    <i class="fa-solid fa-file-excel me-1"></i> Ekspor Excel
                </a>
                <a href="{{ route('reports.print', ['tab' => $tab, 'start_date' => $startDate, 'end_date' => $endDate]) }}" target="_blank" class="btn btn-sm btn-secondary flex-grow-1 flex-md-grow-0 text-nowrap">
                    <i class="fa-solid fa-print me-1"></i> Cetak / PDF
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Navigation Tabs (Horizontally Scrollable on Mobile) -->
<ul class="nav nav-pills mb-4 gap-2 flex-nowrap overflow-auto pb-2" style="-webkit-overflow-scrolling: touch;">
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'sales' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('reports.index', ['tab' => 'sales', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
            <i class="fa-solid fa-receipt me-1"></i> Penjualan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'profit' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('reports.index', ['tab' => 'profit', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
            <i class="fa-solid fa-chart-line me-1"></i> Keuntungan Kotor
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'purchases' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('reports.index', ['tab' => 'purchases', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
            <i class="fa-solid fa-cart-flatbed me-1"></i> Pembelian Supplier
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'stock_out' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('reports.index', ['tab' => 'stock_out', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
            <i class="fa-solid fa-boxes-packing me-1"></i> Barang Keluar
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'inventory' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('reports.index', ['tab' => 'inventory', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
            <i class="fa-solid fa-cubes me-1"></i> Valuasi Persediaan
        </a>
    </li>
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'top_products' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('reports.index', ['tab' => 'top_products', 'start_date' => $startDate, 'end_date' => $endDate]) }}">
            <i class="fa-solid fa-fire me-1"></i> Produk Terlaris
        </a>
    </li>
</ul>

<!-- Report Contents -->
<div class="card">
    @if($tab === 'sales')
        <!-- TAB 1: Penjualan -->
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <span class="fw-bold">Laporan Penjualan ({{ $startDate }} s/d {{ $endDate }})</span>
            <span class="badge bg-primary">{{ $data['totalTrx'] }} Transaksi</span>
        </div>
        <div class="card-body p-0">
            <div class="row g-0 border-bottom bg-light p-3">
                <div class="col-md-3 col-6 text-center border-end">
                    <span class="small text-muted d-block">Total Transaksi:</span>
                    <strong class="fs-5 text-dark">{{ $data['totalTrx'] }}</strong>
                </div>
                <div class="col-md-3 col-6 text-center border-end">
                    <span class="small text-muted d-block">Item Terjual:</span>
                    <strong class="fs-5 text-dark">{{ $data['totalItemsSold'] }} unit</strong>
                </div>
                <div class="col-md-3 col-6 text-center border-end">
                    <span class="small text-muted d-block">Total Diskon:</span>
                    <strong class="fs-5 text-danger">Rp {{ number_format($data['totalDiscount'], 0, ',', '.') }}</strong>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <span class="small text-muted d-block">Total Omset Pendapatan:</span>
                    <strong class="fs-5 text-primary">Rp {{ number_format($data['totalRevenue'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal & Waktu</th>
                            <th>Kasir</th>
                            <th class="text-center">Total Item</th>
                            <th class="text-end">Subtotal</th>
                            <th class="text-end">Diskon</th>
                            <th class="text-end">Total Bayar</th>
                            <th>Metode</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['sales'] as $index => $sale)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-monospace fw-bold">{{ $sale->nomor_transaksi }}</td>
                            <td>{{ $sale->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                            <td>{{ $sale->user->name ?? '-' }}</td>
                            <td class="text-center font-monospace">{{ $sale->total_item }}</td>
                            <td class="text-end text-nowrap">Rp&nbsp;{{ number_format($sale->subtotal, 0, ',', '.') }}</td>
                            <td class="text-end text-muted text-nowrap">{{ $sale->diskon > 0 ? 'Rp ' . number_format($sale->diskon, 0, ',', '.') : '-' }}</td>
                            <td class="text-end fw-bold text-primary text-nowrap">Rp&nbsp;{{ number_format($sale->total_bayar, 0, ',', '.') }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $sale->metode_pembayaran }}</span></td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">Tidak ada transaksi penjualan pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($tab === 'profit')
        <!-- TAB 2: Keuntungan Kotor & Laba Bersih -->
        <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">Laporan Analisa Laba Kotor & Laba Bersih</span>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('expenses.index') }}" class="btn btn-sm btn-outline-primary">Kelola Biaya Operasional</a>
                <span class="badge bg-success">Margin: {{ number_format($data['marginPercent'], 2) }}%</span>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="row g-2 border-bottom bg-light p-3">
                <div class="col-lg col-md-4 col-6 text-center">
                    <span class="small text-muted d-block">Omset Penjualan</span>
                    <strong class="fs-6 text-primary">Rp {{ number_format($data['totalRevenue'], 0, ',', '.') }}</strong>
                </div>
                <div class="col-lg col-md-4 col-6 text-center">
                    <span class="small text-muted d-block">Modal Pokok (HPP)</span>
                    <strong class="fs-6 text-secondary">Rp {{ number_format($data['totalHpp'], 0, ',', '.') }}</strong>
                </div>
                <div class="col-lg col-md-4 col-6 text-center">
                    <span class="small text-muted d-block">Laba Kotor</span>
                    <strong class="fs-6 text-success">Rp {{ number_format($data['grossProfit'], 0, ',', '.') }}</strong>
                </div>
                <div class="col-lg col-md-6 col-6 text-center">
                    <span class="small text-muted d-block">Biaya Operasional</span>
                    <strong class="fs-6 text-danger">- Rp {{ number_format($data['totalExpenses'] ?? 0, 0, ',', '.') }}</strong>
                </div>
                <div class="col-lg col-md-6 col-12 text-center">
                    <span class="small text-muted d-block">Laba Bersih Toko</span>
                    <strong class="fs-5 {{ ($data['netProfit'] ?? 0) >= 0 ? 'text-success' : 'text-danger' }}">Rp {{ number_format($data['netProfit'] ?? $data['grossProfit'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Produk Terjual</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">HPP / Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-end">Total HPP</th>
                            <th class="text-end">Total Jual</th>
                            <th class="text-end text-success">Laba Kotor</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $no = 1; @endphp
                        @forelse($data['sales'] as $sale)
                            @foreach($sale->details as $d)
                            @php
                                $itemHpp = $d->harga_beli * $d->jumlah;
                                $itemJual = $d->subtotal;
                                $itemProfit = $itemJual - $itemHpp;
                            @endphp
                            <tr>
                                <td>{{ $no++ }}</td>
                                <td class="font-monospace small">{{ $sale->nomor_transaksi }}</td>
                                <td>{{ $sale->tanggal_transaksi->format('d/m/Y') }}</td>
                                <td class="fw-semibold">{{ $d->product->nama_barang ?? 'Produk Dihapus' }}</td>
                                <td class="text-center font-monospace">{{ $d->jumlah }}</td>
                                <td class="text-end text-muted small text-nowrap">Rp&nbsp;{{ number_format($d->harga_beli, 0, ',', '.') }}</td>
                                <td class="text-end small text-nowrap">Rp&nbsp;{{ number_format($d->harga_jual, 0, ',', '.') }}</td>
                                <td class="text-end text-muted text-nowrap">Rp&nbsp;{{ number_format($itemHpp, 0, ',', '.') }}</td>
                                <td class="text-end text-dark text-nowrap">Rp&nbsp;{{ number_format($itemJual, 0, ',', '.') }}</td>
                                <td class="text-end fw-bold text-success text-nowrap">Rp&nbsp;{{ number_format($itemProfit, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">Belum ada transaksi pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($tab === 'purchases')
        <!-- TAB 3: Pembelian Supplier -->
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <span class="fw-bold">Laporan Pembelian Barang Masuk</span>
            <span class="badge bg-primary">Total: Rp {{ number_format($data['totalPurchase'], 0, ',', '.') }}</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>No. PO</th>
                            <th>Tanggal</th>
                            <th>Supplier</th>
                            <th>Petugas</th>
                            <th>Metode</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Total Pembelian</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['purchases'] as $index => $p)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-monospace fw-bold">{{ $p->nomor_pembelian }}</td>
                            <td>{{ $p->tanggal_pembelian->format('d/m/Y') }}</td>
                            <td class="fw-semibold">{{ $p->supplier->name ?? '-' }}</td>
                            <td>{{ $p->user->name ?? '-' }}</td>
                            <td><span class="badge bg-light text-dark border">{{ $p->metode_pembayaran }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $p->status_pembayaran === 'Lunas' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $p->status_pembayaran }}
                                </span>
                            </td>
                            <td class="text-end fw-bold text-dark text-nowrap">Rp&nbsp;{{ number_format($p->total_pembelian, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">Tidak ada data pembelian pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($tab === 'stock_out')
        <!-- TAB 4: Barang Keluar -->
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <span class="fw-bold">Laporan Barang Keluar (Non-Penjualan)</span>
            <span class="badge bg-danger">Total: {{ $data['totalItemOut'] }} item</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>No. Transaksi</th>
                            <th>Tanggal</th>
                            <th>Petugas</th>
                            <th>Alasan</th>
                            <th class="text-center">Total Item</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['stockOuts'] as $index => $so)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-monospace fw-bold">{{ $so->nomor_transaksi }}</td>
                            <td>{{ $so->tanggal->format('d/m/Y') }}</td>
                            <td>{{ $so->user->name ?? '-' }}</td>
                            <td><span class="badge bg-danger bg-opacity-10 text-danger border">{{ $so->alasan }}</span></td>
                            <td class="text-center font-monospace fw-bold text-danger">-{{ $so->total_item }}</td>
                            <td class="small text-muted">{{ $so->keterangan ?: '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Tidak ada data barang keluar pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($tab === 'inventory')
        <!-- TAB 5: Valuasi Persediaan -->
        <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <span class="fw-bold">Laporan Valuasi dan Posisi Persediaan Stok</span>
            <span class="badge bg-info">Total Fisik: {{ number_format($data['totalStock']) }} unit</span>
        </div>
        <div class="card-body p-0">
            <div class="row g-0 border-bottom bg-light p-3">
                <div class="col-md-3 col-6 text-center border-end">
                    <span class="small text-muted d-block">Total Fisik Persediaan:</span>
                    <strong class="fs-5 text-dark">{{ number_format($data['totalStock']) }} unit</strong>
                </div>
                <div class="col-md-3 col-6 text-center border-end">
                    <span class="small text-muted d-block">Nilai Modal (Aset Beli):</span>
                    <strong class="fs-5 text-secondary">Rp {{ number_format($data['totalAssetCost'], 0, ',', '.') }}</strong>
                </div>
                <div class="col-md-3 col-6 text-center border-end">
                    <span class="small text-muted d-block">Potensi Nilai Jual:</span>
                    <strong class="fs-5 text-primary">Rp {{ number_format($data['totalAssetSale'], 0, ',', '.') }}</strong>
                </div>
                <div class="col-md-3 col-6 text-center">
                    <span class="small text-muted d-block">Proyeksi Laba Bersih:</span>
                    <strong class="fs-5 text-success">Rp {{ number_format($data['projectedProfit'], 0, ',', '.') }}</strong>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th>Kode</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Satuan</th>
                            <th class="text-end">Harga Beli</th>
                            <th class="text-end">Harga Jual</th>
                            <th class="text-center">Stok</th>
                            <th class="text-end">Valuasi Modal</th>
                            <th class="text-end">Potensi Omset</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data['products'] as $index => $prod)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td class="font-monospace small fw-bold">{{ $prod->kode_barang }}</td>
                            <td class="fw-semibold">{{ $prod->nama_barang }}</td>
                            <td><span class="badge bg-light text-secondary border">{{ $prod->category->name ?? '-' }}</span></td>
                            <td>{{ $prod->satuan }}</td>
                            <td class="text-end text-muted small text-nowrap">Rp&nbsp;{{ number_format($prod->harga_beli, 0, ',', '.') }}</td>
                            <td class="text-end text-muted small text-nowrap">Rp&nbsp;{{ number_format($prod->harga_jual, 0, ',', '.') }}</td>
                            <td class="text-center font-monospace fw-bold {{ $prod->stok <= 0 ? 'text-danger' : 'text-dark' }}">{{ $prod->stok }}</td>
                            <td class="text-end fw-semibold text-nowrap">Rp&nbsp;{{ number_format($prod->stok * $prod->harga_beli, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold text-primary text-nowrap">Rp&nbsp;{{ number_format($prod->stok * $prod->harga_jual, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    @elseif($tab === 'top_products')
        <!-- TAB 6: Produk Terlaris -->
        <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
            <span class="fw-bold">Peringkat Produk Paling Laris Terjual</span>
            <span class="badge bg-success">Periode: {{ $startDate }} s/d {{ $endDate }}</span>
        </div>
        <div class="card-body p-0">
            <!-- Desktop Table View (Layar Tablet & Desktop >= 768px) -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;" class="text-center">Ranking</th>
                            <th style="min-width: 120px;">Kode Barang</th>
                            <th style="min-width: 220px;">Nama Produk ATK</th>
                            <th style="min-width: 140px;">Kategori</th>
                            <th class="text-center text-nowrap" style="width: 130px; white-space: nowrap;">Jumlah Terjual</th>
                            <th class="text-end text-nowrap" style="min-width: 150px; white-space: nowrap;">Total Nilai Penjualan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data['topProducts'] as $rank => $item)
                        <tr>
                            <td class="text-center">
                                @if($rank === 0)
                                    <span class="badge bg-warning text-dark fs-6"><i class="fa-solid fa-crown me-1"></i> #1</span>
                                @elseif($rank === 1)
                                    <span class="badge bg-secondary text-white fs-6">#2</span>
                                @elseif($rank === 2)
                                    <span class="badge bg-danger bg-opacity-75 text-white fs-6">#3</span>
                                @else
                                    <span class="fw-bold text-muted">#{{ $rank + 1 }}</span>
                                @endif
                            </td>
                            <td class="font-monospace small">{{ $item->product->kode_barang ?? '-' }}</td>
                            <td class="fw-semibold">{{ $item->product->nama_barang ?? 'Produk Dihapus' }}</td>
                            <td><span class="badge bg-light text-secondary border">{{ $item->product->category->name ?? '-' }}</span></td>
                            <td class="text-center text-nowrap" style="white-space: nowrap;">
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-3 py-1 fs-6">
                                    {{ $item->total_sold }} {{ $item->product->satuan ?? 'unit' }}
                                </span>
                            </td>
                            <td class="text-end fw-bold text-primary fs-6 text-nowrap" style="white-space: nowrap;">
                                Rp&nbsp;{{ number_format($item->total_revenue, 0, ',', '.') }}
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">Tidak ada penjualan pada periode ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Card List View (Layar Ponsel < 768px: Responsif, Rapi, Nominal Utuh Satu Baris) -->
            <div class="d-block d-md-none p-2 bg-light">
                <div class="d-flex flex-column gap-2">
                    @forelse($data['topProducts'] as $rank => $item)
                    <div class="card border-0 shadow-sm rounded-3 p-3 bg-white" style="border: 1px solid #e2e8f0 !important;">
                        <!-- Baris Atas: Ranking & Kode / Kategori -->
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-1">
                                @if($rank === 0)
                                    <span class="badge bg-warning text-dark fw-bold px-2 py-1 shadow-sm" style="font-size: 0.78rem;"><i class="fa-solid fa-crown text-dark me-1"></i> Juara #1</span>
                                @elseif($rank === 1)
                                    <span class="badge bg-secondary text-white fw-bold px-2 py-1" style="font-size: 0.75rem;">#2 Terlaris</span>
                                @elseif($rank === 2)
                                    <span class="badge bg-danger bg-opacity-75 text-white fw-bold px-2 py-1" style="font-size: 0.75rem;">#3 Terlaris</span>
                                @else
                                    <span class="badge bg-light text-secondary border fw-bold px-2 py-1 font-monospace" style="font-size: 0.75rem;">#{{ $rank + 1 }}</span>
                                @endif
                                <span class="badge bg-light text-muted border font-monospace" style="font-size: 0.72rem;">{{ $item->product->kode_barang ?? '-' }}</span>
                            </div>
                            <span class="badge bg-light text-secondary border" style="font-size: 0.72rem;">
                                {{ $item->product->category->name ?? '-' }}
                            </span>
                        </div>

                        <!-- Nama Produk (Utuh & Terbaca Jelas, Tidak Terpotong) -->
                        <h6 class="fw-bold text-dark mb-2 text-break" style="font-size: 0.95rem; line-height: 1.35;">
                            {{ $item->product->nama_barang ?? 'Produk Dihapus' }}
                        </h6>

                        <!-- Kotak Terjual & Total Nilai Penjualan (Nominal 'Rp ...' Dijamin 1 Baris Utuh Tanpa Terpisah) -->
                        <div class="p-2 bg-light rounded-2 border d-flex justify-content-between align-items-center">
                            <div>
                                <span class="text-muted d-block" style="font-size: 0.68rem; text-transform: uppercase;">Jumlah Terjual</span>
                                <span class="badge bg-success bg-opacity-10 text-success fw-bold px-2 py-1" style="font-size: 0.82rem;">
                                    <i class="fa-solid fa-bag-shopping me-1"></i>{{ $item->total_sold }} {{ $item->product->satuan ?? 'unit' }}
                                </span>
                            </div>
                            <div class="text-end">
                                <span class="text-muted d-block" style="font-size: 0.68rem; text-transform: uppercase;">Total Nilai Penjualan</span>
                                <span class="fw-bold text-primary fs-6 text-nowrap d-inline-block" style="white-space: nowrap;">
                                    Rp&nbsp;{{ number_format($item->total_revenue, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted bg-white rounded-3 p-3">
                        <i class="fa-solid fa-box-open d-block fs-3 mb-2 opacity-50"></i>
                        Tidak ada penjualan pada periode ini.
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    @endif
</div>
@endsection

