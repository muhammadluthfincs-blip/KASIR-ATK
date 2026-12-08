@extends('layouts.app')

@section('title', 'Biaya Operasional')
@section('page_title', 'Catatan Biaya Operasional Toko')
@section('page_subtitle', 'Catat pengeluaran operasional agar laporan menghitung laba bersih toko secara akurat')

@section('content')
<!-- Ringkasan & Tombol Tambah -->
<div class="row g-3 mb-4">
    <div class="col-md-5 col-12">
        <div class="card stat-card bg-white h-100 p-3 shadow-sm border-start border-4 border-danger">
            <span class="text-muted small fw-semibold d-block">Total Biaya Operasional (Sesuai Filter)</span>
            <h3 class="fw-bold mb-0 text-danger font-monospace" style="font-size: clamp(1.2rem, 1.5vw, 1.65rem);">Rp {{ number_format($totalNominal, 0, ',', '.') }}</h3>
            <small class="text-muted">Otomatis memotong Laba Kotor di Laporan Keuntungan</small>
        </div>
    </div>
    <div class="col-md-7 col-12">
        <div class="card border-0 shadow-sm h-100" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
            <div class="card-body p-3 d-flex align-items-center">
                <form action="{{ route('expenses.index') }}" method="GET" class="row g-2 w-100 align-items-center">
                    <div class="col-sm-4 col-12">
                        <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari keterangan..." value="{{ $search }}">
                    </div>
                    <div class="col-sm-3 col-6">
                        <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}">
                    </div>
                    <div class="col-sm-3 col-6">
                        <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}">
                    </div>
                    <div class="col-sm-2 col-12">
                        <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Daftar Biaya Operasional -->
<div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold text-dark">Riwayat Pengeluaran Operasional ({{ $expenses->total() }} catatan)</span>
        <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addExpenseModal">
            <i class="fa-solid fa-plus"></i>
            <span>Catat Biaya Baru</span>
        </button>
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kode &amp; Tanggal</th>
                        <th>Kategori</th>
                        <th>Keterangan Pengeluaran</th>
                        <th>Metode</th>
                        <th class="text-end">Nominal</th>
                        <th class="text-center" style="width: 100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $index => $exp)
                    <tr>
                        <td class="text-muted">{{ $expenses->firstItem() + $index }}</td>
                        <td>
                            <div class="font-monospace fw-bold text-dark small">{{ $exp->kode_biaya }}</div>
                            <small class="text-muted">{{ $exp->tanggal->format('d/m/Y') }}</small>
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $exp->kategori }}</span></td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $exp->keterangan }}</div>
                            @if($exp->catatan) <small class="text-muted">{{ $exp->catatan }}</small> @endif
                        </td>
                        <td><span class="badge bg-light text-secondary border">{{ $exp->metode_pembayaran }}</span></td>
                        <td class="text-end fw-bold text-danger text-nowrap">Rp {{ number_format($exp->nominal, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <form action="{{ route('expenses.destroy', $exp->id) }}" method="POST" onsubmit="return confirm('Hapus catatan biaya ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-wallet fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada pengeluaran operasional pada periode ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @forelse($expenses as $exp)
                <div class="card border shadow-sm p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                        <span class="badge bg-light text-dark border font-monospace">{{ $exp->tanggal->format('d/m/Y') }}</span>
                        <span class="badge bg-secondary bg-opacity-10 text-dark">{{ $exp->kategori }}</span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1 text-break">{{ $exp->keterangan }}</h6>
                    @if($exp->catatan) <p class="small text-muted mb-2 text-break">{{ $exp->catatan }}</p> @endif
                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border">
                        <strong class="text-danger fs-6">Rp {{ number_format($exp->nominal, 0, ',', '.') }}</strong>
                        <form action="{{ route('expenses.destroy', $exp->id) }}" method="POST" onsubmit="return confirm('Hapus biaya ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash-can me-1"></i> Hapus</button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted bg-white rounded p-3">Belum ada catatan biaya operasional.</div>
                @endforelse
            </div>
        </div>
    </div>

    @if($expenses->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $expenses->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<!-- Modal Tambah Biaya -->
<div class="modal fade" id="addExpenseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('expenses.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Catat Biaya Operasional Toko</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tanggal <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Metode Bayar</label>
                            <select name="metode_pembayaran" class="form-select">
                                <option value="Tunai">Tunai</option>
                                <option value="Transfer Bank">Transfer Bank</option>
                                <option value="QRIS">QRIS</option>
                                <option value="Debit">Debit</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Kategori Biaya <span class="text-danger">*</span></label>
                        <select name="kategori" class="form-select" required>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Keterangan Pengeluaran <span class="text-danger">*</span></label>
                        <input type="text" name="keterangan" class="form-control" required placeholder="Contoh: Token Listrik / Gaji Karyawan / Kertas Plastik">
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nominal Biaya (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="nominal" class="form-control" min="1" step="500" required placeholder="0">
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan Tambahan</label>
                        <textarea name="catatan" class="form-control" rows="2"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4">Simpan Biaya</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
