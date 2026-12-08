@extends('layouts.app')

@section('title', 'Stock Opname Fisik')
@section('page_title', 'Stock Opname & Penyesuaian Rak')
@section('page_subtitle', 'Cocokkan stok fisik barang di toko dengan data komputer dan catat selisihnya')

@section('content')
<div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <span class="fw-bold text-dark">Riwayat Stock Opname ({{ $opnames->total() }} dokumen)</span>
        <a href="{{ route('stock-opnames.create') }}" class="btn btn-sm btn-primary d-flex align-items-center gap-2">
            <i class="fa-solid fa-clipboard-list"></i>
            <span>Mulai Stock Opname Baru</span>
        </a>
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>No. Opname</th>
                        <th>Tanggal</th>
                        <th>Petugas</th>
                        <th class="text-center">Jumlah Item Dicek</th>
                        <th class="text-center">Item Berselisih</th>
                        <th>Catatan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($opnames as $index => $op)
                    @php $diffCount = $op->details->where('selisih', '!=', 0)->count(); @endphp
                    <tr>
                        <td class="text-muted">{{ $opnames->firstItem() + $index }}</td>
                        <td class="font-monospace fw-bold text-primary">{{ $op->nomor_opname }}</td>
                        <td>{{ $op->tanggal->format('d/m/Y') }}</td>
                        <td>{{ $op->user->name ?? '-' }}</td>
                        <td class="text-center font-monospace fw-bold">{{ $op->details->count() }} Barang</td>
                        <td class="text-center">
                            <span class="badge {{ $diffCount > 0 ? 'bg-warning text-dark' : 'bg-success bg-opacity-10 text-success' }}">
                                {{ $diffCount }} Selisih
                            </span>
                        </td>
                        <td class="small text-muted">{{ $op->catatan ?: '-' }}</td>
                        <td class="text-center">
                            <a href="{{ route('stock-opnames.show', $op->id) }}" class="btn btn-sm btn-outline-info">
                                <i class="fa-solid fa-eye me-1"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-list-check fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada riwayat stock opname fisik.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @forelse($opnames as $op)
                @php $diffCount = $op->details->where('selisih', '!=', 0)->count(); @endphp
                <div class="card border shadow-sm p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="font-monospace fw-bold text-primary">{{ $op->nomor_opname }}</span>
                        <span class="badge {{ $diffCount > 0 ? 'bg-warning text-dark' : 'bg-success bg-opacity-10 text-success' }}">{{ $diffCount }} Selisih</span>
                    </div>
                    <div class="small text-muted mb-2">Tanggal: {{ $op->tanggal->format('d/m/Y') }} &bull; Petugas: {{ $op->user->name ?? '-' }}</div>
                    <a href="{{ route('stock-opnames.show', $op->id) }}" class="btn btn-sm btn-outline-primary w-100">Lihat Hasil Opname ({{ $op->details->count() }} Barang)</a>
                </div>
                @empty
                <div class="text-center py-4 text-muted bg-white rounded p-3">Belum ada riwayat stock opname.</div>
                @endforelse
            </div>
        </div>
    </div>

    @if($opnames->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $opnames->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection
