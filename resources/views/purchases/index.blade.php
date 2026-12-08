@extends('layouts.app')

@section('title', 'Barang Masuk / Pembelian')
@section('page_title', 'Barang Masuk (Pembelian Supplier)')
@section('page_subtitle', 'Catatan pengadaan barang dan penambahan stok dari supplier')

@section('content')
<div class="card mb-4">
    <div class="card-body p-3">
        <form action="{{ route('purchases.index') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-3 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari No. PO..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-md-2 col-6">
                <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}" placeholder="Dari tanggal">
            </div>
            <div class="col-md-2 col-6">
                <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}" placeholder="Sampai tanggal">
            </div>
            <div class="col-md-2 col-6">
                <select name="supplier_id" class="form-select form-select-sm">
                    <option value="">Semua Supplier</option>
                    @foreach($suppliers as $sup)
                        <option value="{{ $sup->id }}" {{ $supplierId == $sup->id ? 'selected' : '' }}>{{ $sup->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 col-6">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="Lunas" {{ $status === 'Lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="Belum Lunas" {{ $status === 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas</option>
                </select>
            </div>
            <div class="col-md-1 col-12 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
                @if($search || $startDate || $endDate || $supplierId || $status)
                <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset filter">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-2">
        <span class="fw-semibold">Riwayat Transaksi Pembelian (Total {{ $purchases->total() }} transaksi)</span>
        <a href="{{ route('purchases.create') }}" class="btn btn-sm btn-primary d-flex align-items-center gap-2">
            <i class="fa-solid fa-cart-flatbed"></i>
            <span>Catat Pembelian Baru</span>
        </a>
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table View -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>No. Pembelian (PO)</th>
                        <th>Tanggal</th>
                        <th>Supplier</th>
                        <th>Petugas</th>
                        <th>Metode</th>
                        <th class="text-center">Status</th>
                        <th class="text-end">Total Pembelian</th>
                        <th class="text-center" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $index => $po)
                    <tr>
                        <td class="text-muted">{{ $purchases->firstItem() + $index }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('purchases.show', $po->id) }}" class="font-monospace fw-bold text-primary text-decoration-none">
                                {{ $po->nomor_pembelian }}
                            </a>
                        </td>
                        <td class="text-nowrap">{{ $po->tanggal_pembelian->format('d/m/Y') }}</td>
                        <td class="fw-semibold text-dark text-nowrap">{{ $po->supplier->name ?? '-' }}</td>
                        <td class="small text-muted text-nowrap">{{ $po->user->name ?? '-' }}</td>
                        <td class="text-nowrap"><span class="badge bg-light text-dark border">{{ $po->metode_pembayaran }}</span></td>
                        <td class="text-center text-nowrap">
                            <span class="badge {{ $po->status_pembayaran === 'Lunas' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning-emphasis' }} px-2 py-1">
                                {{ $po->status_pembayaran }}
                            </span>
                            @if($po->status_pembayaran === 'Belum Lunas' && $po->jatuh_tempo)
                                <div class="small text-danger" style="font-size: 0.72rem;">Tempo: {{ $po->jatuh_tempo->format('d/m/Y') }}</div>
                            @endif
                        </td>
                        <td class="text-end fw-bold text-dark text-nowrap">
                            Rp {{ number_format($po->total_pembelian, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('purchases.show', $po->id) }}" class="btn btn-outline-info" title="Lihat Detail">
                                    <i class="fa-solid fa-eye"></i>
                                </a>
                                <a href="{{ route('purchases.print', $po->id) }}" target="_blank" class="btn btn-outline-secondary" title="Cetak Bukti">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="9" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-cart-flatbed fs-2 d-block mb-2 opacity-50"></i>
                            Tidak ada data transaksi pembelian barang.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card List View -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @forelse($purchases as $po)
                <div class="card border shadow-sm p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <a href="{{ route('purchases.show', $po->id) }}" class="font-monospace fw-bold text-primary text-decoration-none">{{ $po->nomor_pembelian }}</a>
                        <span class="badge {{ $po->status_pembayaran === 'Lunas' ? 'bg-success bg-opacity-10 text-success' : 'bg-warning bg-opacity-10 text-warning-emphasis' }}">
                            {{ $po->status_pembayaran }}
                        </span>
                    </div>
                    <div class="fw-bold text-dark mb-1 text-break">{{ $po->supplier->name ?? '-' }}</div>
                    <div class="small text-muted mb-2">{{ $po->tanggal_pembelian->format('d/m/Y') }} &bull; {{ $po->metode_pembayaran }}</div>
                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border mb-2">
                        <span class="small text-muted">Total Pembelian:</span>
                        <strong class="text-dark">Rp {{ number_format($po->total_pembelian, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="{{ route('purchases.show', $po->id) }}" class="btn btn-sm btn-outline-primary flex-grow-1">Detail PO</a>
                        <a href="{{ route('purchases.print', $po->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-print"></i></a>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted bg-white rounded p-3">Tidak ada data transaksi pembelian.</div>
                @endforelse
            </div>
        </div>
    </div>

    @if($purchases->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $purchases->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

