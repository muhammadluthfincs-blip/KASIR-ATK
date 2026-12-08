@extends('layouts.app')

@section('title', 'Retur Penjualan ' . $sale->nomor_transaksi)
@section('page_title', 'Form Retur Penjualan')
@section('page_subtitle', 'Pilih barang yang dikembalikan oleh pembeli untuk mengembalikan stok & saldo')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9 col-12">
        <form action="{{ route('returns.sales.store', $sale->id) }}" method="POST">
            @csrf
            <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
                <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <span class="fw-bold font-monospace text-primary">{{ $sale->nomor_transaksi }}</span>
                        <span class="small text-muted ms-2">{{ $sale->tanggal_transaksi->format('d/m/Y H:i') }}</span>
                    </div>
                    <a href="{{ route('sales.show', $sale->id) }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
                </div>
                <div class="card-body p-3 p-sm-4">
                    <div class="row g-3 mb-4">
                        <div class="col-md-6 col-12">
                            <label class="form-label small fw-semibold">Alasan Retur <span class="text-danger">*</span></label>
                            <input type="text" name="alasan" class="form-control" required placeholder="Contoh: Barang cacat / Pembeli tukar barang / Salah input">
                        </div>
                        <div class="col-md-6 col-12">
                            <label class="form-label small fw-semibold">Metode Pengembalian Dana</label>
                            <select name="metode_pengembalian" class="form-select">
                                <option value="Tunai">Tunai (Kembalikan Uang Kas)</option>
                                @if($sale->sisa_piutang > 0)
                                    <option value="Potong Piutang">Potong Sisa Piutang / Tempo</option>
                                @endif
                                <option value="Tukar Barang">Tukar Barang Sejenis</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Catatan Tambahan</label>
                            <input type="text" name="catatan" class="form-control" placeholder="Opsional...">
                        </div>
                    </div>

                    <h6 class="fw-bold mb-2">Daftar Barang dalam Struk:</h6>
                    <div class="d-flex flex-column gap-2">
                        @foreach($sale->details as $idx => $d)
                        @php
                            $sudahRetur = $returnedQtyMap[$d->product_id] ?? 0;
                            $sisaBisaRetur = max(0, $d->jumlah - $sudahRetur);
                        @endphp
                        <div class="p-3 border rounded-3 bg-white">
                            <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $d->product_id }}">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                <div>
                                    <div class="fw-bold text-dark">{{ $d->product->nama_barang ?? '-' }}</div>
                                    <small class="text-muted">Dibeli: {{ $d->jumlah }} &bull; Sudah Diretur: {{ $sudahRetur }} &bull; Maks Retur: <strong>{{ $sisaBisaRetur }}</strong></small>
                                </div>
                                <div class="fw-semibold text-primary">Rp {{ number_format($d->harga_jual, 0, ',', '.') }} / unit</div>
                            </div>
                            <div class="row g-2 align-items-center">
                                <div class="col-sm-4 col-6">
                                    <label class="form-label small mb-1">Jumlah Retur</label>
                                    <input type="number" name="items[{{ $idx }}][jumlah]" class="form-control form-control-sm" min="0" max="{{ $sisaBisaRetur }}" value="0" {{ $sisaBisaRetur <= 0 ? 'readonly' : '' }}>
                                </div>
                                <div class="col-sm-8 col-6 pt-4">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="items[{{ $idx }}][kembalikan_stok]" value="1" id="retStok{{ $idx }}" checked>
                                        <label class="form-check-label small" for="retStok{{ $idx }}">Kembalikan ke stok gudang/rak</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer bg-light p-3 text-end">
                    <button type="submit" class="btn btn-sm btn-danger px-4">Simpan Retur Penjualan</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
