@extends('layouts.app')

@section('title', 'Detail Stock Opname')
@section('page_title', 'Detail Stock Opname ' . $stockOpname->nomor_opname)
@section('page_subtitle', 'Rincian selisih antara stok komputer dan stok fisik toko')

@section('content')
<div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <span class="fw-bold font-monospace text-primary fs-5">{{ $stockOpname->nomor_opname }}</span>
            <div class="small text-muted">Tanggal: {{ $stockOpname->tanggal->format('d/m/Y') }} &bull; Petugas: {{ $stockOpname->user->name ?? '-' }}</div>
        </div>
        <a href="{{ route('stock-opnames.index') }}" class="btn btn-sm btn-outline-secondary">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-0">
        @if($stockOpname->catatan)
        <div class="p-3 bg-light border-bottom small">
            <strong>Catatan:</strong> {{ $stockOpname->catatan }}
        </div>
        @endif

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Barang</th>
                        <th class="text-center">Stok Sistem</th>
                        <th class="text-center">Stok Fisik</th>
                        <th class="text-center">Selisih</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($stockOpname->details as $i => $d)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $d->product->nama_barang ?? '-' }}</div>
                            <small class="text-muted font-monospace">{{ $d->product->kode_barang ?? '' }}</small>
                        </td>
                        <td class="text-center font-monospace">{{ $d->stok_sistem }}</td>
                        <td class="text-center font-monospace fw-bold">{{ $d->stok_fisik }}</td>
                        <td class="text-center font-monospace fw-bold {{ $d->selisih < 0 ? 'text-danger' : ($d->selisih > 0 ? 'text-success' : 'text-muted') }}">
                            {{ $d->selisih > 0 ? '+' . $d->selisih : $d->selisih }}
                        </td>
                        <td class="small text-muted">{{ $d->keterangan ?: '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
