@extends('layouts.app')

@section('title', 'Retur Barang')
@section('page_title', 'Manajemen Retur Barang')
@section('page_subtitle', 'Proses pengembalian barang dari pembeli atau retur pembelian ke supplier dengan penyesuaian stok otomatis')

@section('content')
<!-- Quick Action Bar: Pilih Transaksi untuk Diretur -->
<div class="card border-0 shadow-sm mb-4" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-body p-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-6 col-12">
                <label class="form-label small fw-bold text-dark mb-1">Buat Retur Penjualan (Dari Struk Kasir):</label>
                <div class="input-group input-group-sm">
                    <select id="selectSaleReturn" class="form-select">
                        <option value="">-- Pilih Nomor Struk Penjualan Terbaru --</option>
                        @foreach($recentSales as $rs)
                            <option value="{{ route('returns.sales.create', $rs->id) }}">
                                {{ $rs->nomor_transaksi }} ({{ $rs->tanggal_transaksi->format('d/m H:i') }} &bull; Rp {{ number_format($rs->total_bayar, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-primary" onclick="goReturnUrl('selectSaleReturn')">Proses Retur</button>
                </div>
            </div>
            @if(auth()->user()->role === 'admin')
            <div class="col-md-6 col-12">
                <label class="form-label small fw-bold text-dark mb-1">Buat Retur Pembelian (Ke Supplier):</label>
                <div class="input-group input-group-sm">
                    <select id="selectPurchaseReturn" class="form-select">
                        <option value="">-- Pilih Nomor PO Pembelian Terbaru --</option>
                        @foreach($recentPurchases as $rp)
                            <option value="{{ route('returns.purchases.create', $rp->id) }}">
                                {{ $rp->nomor_pembelian }} ({{ $rp->supplier->name ?? '-' }} &bull; Rp {{ number_format($rp->total_pembelian, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-outline-danger" onclick="goReturnUrl('selectPurchaseReturn')">Retur Supplier</button>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Tabs -->
<ul class="nav nav-pills mb-3 gap-2">
    <li class="nav-item">
        <a class="nav-link {{ $tab !== 'purchases' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('returns.index', ['tab' => 'sales']) }}">
            <i class="fa-solid fa-receipt me-1"></i> Retur Penjualan ({{ $saleReturns->total() }})
        </a>
    </li>
    @if(auth()->user()->role === 'admin')
    <li class="nav-item">
        <a class="nav-link {{ $tab === 'purchases' ? 'active' : 'bg-white border text-dark' }}" href="{{ route('returns.index', ['tab' => 'purchases']) }}">
            <i class="fa-solid fa-truck-ramp-box me-1"></i> Retur Pembelian Supplier ({{ $purchaseReturns->total() }})
        </a>
    </li>
    @endif
</ul>

<div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-body p-0">
        @if($tab !== 'purchases')
            <!-- Desktop Table Retur Penjualan -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Retur</th>
                            <th>Tanggal</th>
                            <th>No. Struk Asal</th>
                            <th>Barang Diretur</th>
                            <th>Alasan &amp; Metode</th>
                            <th class="text-end">Nilai Retur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($saleReturns as $sr)
                        <tr>
                            <td class="font-monospace fw-bold text-danger">{{ $sr->nomor_retur }}</td>
                            <td class="small">{{ $sr->tanggal_retur->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('sales.show', $sr->sale_id) }}" class="font-monospace fw-bold text-primary text-decoration-none">{{ $sr->sale->nomor_transaksi ?? '-' }}</a>
                            </td>
                            <td class="small">
                                @foreach($sr->details as $d)
                                    <div>{{ $d->product->nama_barang ?? '-' }} (<strong>x{{ $d->jumlah }}</strong>)</div>
                                @endforeach
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $sr->alasan }}</div>
                                <span class="badge bg-light text-dark border">{{ $sr->metode_pengembalian }}</span>
                            </td>
                            <td class="text-end fw-bold text-danger">Rp {{ number_format($sr->total_retur, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada catatan retur penjualan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="d-block d-md-none p-2 bg-light">
                <div class="d-flex flex-column gap-2">
                    @forelse($saleReturns as $sr)
                    <div class="card border p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="font-monospace fw-bold text-danger">{{ $sr->nomor_retur }}</span>
                            <span class="badge bg-light text-dark border">{{ $sr->metode_pengembalian }}</span>
                        </div>
                        <div class="small text-muted mb-2">Struk: {{ $sr->sale->nomor_transaksi ?? '-' }} &bull; {{ $sr->tanggal_retur->format('d/m/Y H:i') }}</div>
                        <div class="small mb-2">
                            @foreach($sr->details as $d)
                                <div>&bull; {{ $d->product->nama_barang ?? '-' }} (x{{ $d->jumlah }})</div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border">
                            <span class="small text-muted">{{ $sr->alasan }}</span>
                            <strong class="text-danger">Rp {{ number_format($sr->total_retur, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted bg-white rounded p-3">Belum ada catatan retur penjualan.</div>
                    @endforelse
                </div>
            </div>
        @else
            <!-- Desktop Table Retur Supplier -->
            <div class="table-responsive d-none d-md-block">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Retur</th>
                            <th>Tanggal</th>
                            <th>No. PO &amp; Supplier</th>
                            <th>Barang Diretur</th>
                            <th>Alasan</th>
                            <th class="text-end">Nilai Retur</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchaseReturns as $pr)
                        <tr>
                            <td class="font-monospace fw-bold text-danger">{{ $pr->nomor_retur }}</td>
                            <td class="small">{{ $pr->tanggal_retur->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('purchases.show', $pr->purchase_id) }}" class="font-monospace fw-bold text-primary text-decoration-none">{{ $pr->purchase->nomor_pembelian ?? '-' }}</a>
                                <div class="small text-muted">{{ $pr->supplier->name ?? '-' }}</div>
                            </td>
                            <td class="small">
                                @foreach($pr->details as $d)
                                    <div>{{ $d->product->nama_barang ?? '-' }} (<strong>x{{ $d->jumlah }}</strong>)</div>
                                @endforeach
                            </td>
                            <td class="small">{{ $pr->alasan }}</td>
                            <td class="text-end fw-bold text-danger">Rp {{ number_format($pr->total_retur, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada catatan retur pembelian ke supplier.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="d-block d-md-none p-2 bg-light">
                <div class="d-flex flex-column gap-2">
                    @forelse($purchaseReturns as $pr)
                    <div class="card border p-3 bg-white">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <span class="font-monospace fw-bold text-danger">{{ $pr->nomor_retur }}</span>
                            <span class="small text-muted">{{ $pr->tanggal_retur->format('d/m/Y') }}</span>
                        </div>
                        <div class="small fw-semibold mb-1">{{ $pr->supplier->name ?? '-' }} ({{ $pr->purchase->nomor_pembelian ?? '-' }})</div>
                        <div class="small mb-2">
                            @foreach($pr->details as $d)
                                <div>&bull; {{ $d->product->nama_barang ?? '-' }} (x{{ $d->jumlah }})</div>
                            @endforeach
                        </div>
                        <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border">
                            <span class="small text-muted">{{ $pr->alasan }}</span>
                            <strong class="text-danger">Rp {{ number_format($pr->total_retur, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-4 text-muted bg-white rounded p-3">Belum ada catatan retur pembelian.</div>
                    @endforelse
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function goReturnUrl(selectId) {
        const val = document.getElementById(selectId)?.value;
        if (!val) {
            alert('Silakan pilih nomor transaksi terlebih dahulu.');
            return;
        }
        window.location.href = val;
    }
</script>
@endsection
