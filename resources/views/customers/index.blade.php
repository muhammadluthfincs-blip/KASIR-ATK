@extends('layouts.app')

@section('title', 'Pelanggan & Piutang')
@section('page_title', 'Data Pelanggan & Catatan Piutang')
@section('page_subtitle', 'Kelola pelanggan umum, instansi/sekolah, reseller, dan pelunasan pembayaran tempo')

@section('content')
<!-- Ringkasan Piutang -->
<div class="row g-2 g-sm-3 mb-3 mb-sm-4">
    <div class="col-md-4 col-6">
        <div class="card stat-card bg-white h-100 shadow-sm p-3">
            <span class="text-muted small fw-semibold d-block">Total Pelanggan Terdaftar</span>
            <h3 class="fw-bold mb-0 text-dark font-monospace" style="font-size: clamp(1.15rem, 1.4vw, 1.5rem);">{{ number_format($customers->total()) }}</h3>
            <small class="text-muted">Pelanggan aktif</small>
        </div>
    </div>
    <div class="col-md-4 col-6">
        <div class="card stat-card bg-white h-100 shadow-sm p-3">
            <span class="text-muted small fw-semibold d-block">Faktur Tempo Berjalan</span>
            <h3 class="fw-bold mb-0 text-warning-emphasis font-monospace" style="font-size: clamp(1.15rem, 1.4vw, 1.5rem);">{{ number_format($piutangSales->count()) }}</h3>
            <small class="text-muted">Menunggu pelunasan</small>
        </div>
    </div>
    <div class="col-md-4 col-12">
        <div class="card stat-card bg-white h-100 shadow-sm p-3 border-start border-4 border-danger">
            <span class="text-muted small fw-semibold d-block">Total Sisa Piutang / Tempo</span>
            <h3 class="fw-bold mb-0 text-danger font-monospace" style="font-size: clamp(1.1rem, 1.35vw, 1.45rem);">Rp {{ number_format($totalSemuaPiutang, 0, ',', '.') }}</h3>
            <small class="text-muted">Belum dibayar lunas</small>
        </div>
    </div>
</div>

<!-- Tagihan Tempo Berjalan (Jika Ada) -->
@if($piutangSales->count() > 0)
<div class="card border-0 shadow-sm mb-4" style="border: 1px solid #fecaca !important; border-radius: 12px;">
    <div class="card-header bg-danger bg-opacity-10 py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <span class="fw-bold text-danger"><i class="fa-solid fa-clock me-2"></i>Tagihan Tempo / Piutang Berjalan</span>
        <span class="badge bg-danger">{{ $piutangSales->count() }} Nota</span>
    </div>
    <div class="card-body p-0">
        <!-- Desktop Table -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>No. Nota</th>
                        <th>Pelanggan</th>
                        <th>Tgl Transaksi</th>
                        <th>Jatuh Tempo</th>
                        <th class="text-end">Total Tagihan</th>
                        <th class="text-end">Sisa Piutang</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($piutangSales as $ps)
                    @php $isOverdue = $ps->jatuh_tempo && $ps->jatuh_tempo->isPast(); @endphp
                    <tr>
                        <td>
                            <a href="{{ route('sales.show', $ps->id) }}" class="font-monospace fw-bold text-primary text-decoration-none">{{ $ps->nomor_transaksi }}</a>
                        </td>
                        <td class="fw-semibold">{{ $ps->customer->nama ?? 'Umum' }}</td>
                        <td class="small">{{ $ps->tanggal_transaksi->format('d/m/Y') }}</td>
                        <td>
                            @if($ps->jatuh_tempo)
                                <span class="badge {{ $isOverdue ? 'bg-danger' : 'bg-warning text-dark' }}">
                                    {{ $ps->jatuh_tempo->format('d/m/Y') }} {{ $isOverdue ? '(Lewat Tempo)' : '' }}
                                </span>
                            @else
                                -
                            @endif
                        </td>
                        <td class="text-end text-nowrap">Rp {{ number_format($ps->total_bayar, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-danger text-nowrap">Rp {{ number_format($ps->sisa_piutang, 0, ',', '.') }}</td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-success text-nowrap"
                                data-bs-toggle="modal"
                                data-bs-target="#payDebtModal"
                                data-sale-id="{{ $ps->id }}"
                                data-trx="{{ $ps->nomor_transaksi }}"
                                data-customer="{{ $ps->customer->nama ?? 'Umum' }}"
                                data-sisa="{{ (float) $ps->sisa_piutang }}">
                                <i class="fa-solid fa-money-bill-wave me-1"></i> Bayar
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @foreach($piutangSales as $ps)
                @php $isOverdue = $ps->jatuh_tempo && $ps->jatuh_tempo->isPast(); @endphp
                <div class="card border shadow-sm p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <a href="{{ route('sales.show', $ps->id) }}" class="font-monospace fw-bold text-primary text-decoration-none">{{ $ps->nomor_transaksi }}</a>
                            <div class="fw-bold text-dark mt-1">{{ $ps->customer->nama ?? 'Umum' }}</div>
                        </div>
                        @if($ps->jatuh_tempo)
                            <span class="badge {{ $isOverdue ? 'bg-danger' : 'bg-warning text-dark' }}">
                                Tempo: {{ $ps->jatuh_tempo->format('d/m/Y') }}
                            </span>
                        @endif
                    </div>
                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border mb-2">
                        <span class="small text-muted">Sisa Piutang:</span>
                        <strong class="text-danger fs-6">Rp {{ number_format($ps->sisa_piutang, 0, ',', '.') }}</strong>
                    </div>
                    <button type="button" class="btn btn-sm btn-success w-100 py-2"
                        data-bs-toggle="modal"
                        data-bs-target="#payDebtModal"
                        data-sale-id="{{ $ps->id }}"
                        data-trx="{{ $ps->nomor_transaksi }}"
                        data-customer="{{ $ps->customer->nama ?? 'Umum' }}"
                        data-sisa="{{ (float) $ps->sisa_piutang }}">
                        <i class="fa-solid fa-money-bill-wave me-1"></i> Catat Pelunasan / Cicilan
                    </button>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

<!-- Daftar Pelanggan -->
<div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-header bg-white py-3 d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="{{ route('customers.index') }}" method="GET" class="row g-2 align-items-center flex-grow-1">
            <div class="col-md-5 col-12">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, kode, atau telepon..." value="{{ $search }}">
                </div>
            </div>
            <div class="col-md-4 col-7">
                <select name="tipe" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Semua Tipe Pelanggan</option>
                    <option value="Umum" {{ $tipe === 'Umum' ? 'selected' : '' }}>Umum</option>
                    <option value="Instansi/Sekolah" {{ $tipe === 'Instansi/Sekolah' ? 'selected' : '' }}>Instansi / Sekolah</option>
                    <option value="Reseller" {{ $tipe === 'Reseller' ? 'selected' : '' }}>Reseller / Toko</option>
                </select>
            </div>
            <div class="col-md-3 col-5 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-secondary w-100">Filter</button>
                @if($search || $tipe)
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary" title="Reset">
                    <i class="fa-solid fa-rotate-left"></i>
                </a>
                @endif
            </div>
        </form>

        <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-2 ms-md-auto" data-bs-toggle="modal" data-bs-target="#addCustomerModal">
            <i class="fa-solid fa-user-plus"></i>
            <span>Tambah Pelanggan</span>
        </button>
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Kode</th>
                        <th>Nama Pelanggan</th>
                        <th>Tipe</th>
                        <th>Telepon &amp; Alamat</th>
                        <th class="text-center">Transaksi</th>
                        <th class="text-end">Sisa Piutang</th>
                        <th class="text-center" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $index => $cust)
                    <tr>
                        <td class="text-muted">{{ $customers->firstItem() + $index }}</td>
                        <td class="font-monospace fw-bold text-dark">{{ $cust->kode_pelanggan }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $cust->nama }}</div>
                            @if($cust->catatan) <small class="text-muted">{{ $cust->catatan }}</small> @endif
                        </td>
                        <td><span class="badge bg-light text-dark border">{{ $cust->tipe }}</span></td>
                        <td class="small">
                            <div>{{ $cust->telepon ?: '-' }}</div>
                            <div class="text-muted">{{ $cust->alamat ?: '-' }}</div>
                        </td>
                        <td class="text-center"><span class="badge bg-info bg-opacity-10 text-info">{{ $cust->sales_count }} Struk</span></td>
                        <td class="text-end fw-bold {{ ($cust->total_piutang ?? 0) > 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($cust->total_piutang ?? 0, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <button type="button" class="btn btn-sm btn-outline-secondary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editCustomerModal"
                                    data-id="{{ $cust->id }}"
                                    data-nama="{{ $cust->nama }}"
                                    data-tipe="{{ $cust->tipe }}"
                                    data-telepon="{{ $cust->telepon }}"
                                    data-alamat="{{ $cust->alamat }}"
                                    data-catatan="{{ $cust->catatan }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                @if(auth()->user()->role === 'admin' && $cust->sales_count == 0)
                                <form action="{{ route('customers.destroy', $cust->id) }}" method="POST" onsubmit="return confirm('Hapus pelanggan {{ $cust->nama }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash-can"></i></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <i class="fa-solid fa-address-book fs-2 d-block mb-2 opacity-50"></i>
                            Belum ada data pelanggan terdaftar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @forelse($customers as $index => $cust)
                <div class="card border shadow-sm p-3 bg-white">
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div>
                            <span class="badge bg-light text-dark border font-monospace">{{ $cust->kode_pelanggan }}</span>
                            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $cust->tipe }}</span>
                        </div>
                        <span class="badge bg-info bg-opacity-10 text-info">{{ $cust->sales_count }} Struk</span>
                    </div>
                    <h6 class="fw-bold text-dark mb-1 text-break">{{ $cust->nama }}</h6>
                    <div class="small text-muted mb-2 text-break">
                        {{ $cust->telepon ?: 'Tanpa No. HP' }} &bull; {{ $cust->alamat ?: 'Tanpa alamat' }}
                    </div>
                    <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded border mb-2">
                        <span class="small text-muted">Piutang Tempo:</span>
                        <strong class="{{ ($cust->total_piutang ?? 0) > 0 ? 'text-danger' : 'text-success' }}">Rp {{ number_format($cust->total_piutang ?? 0, 0, ',', '.') }}</strong>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-outline-secondary flex-grow-1"
                            data-bs-toggle="modal"
                            data-bs-target="#editCustomerModal"
                            data-id="{{ $cust->id }}"
                            data-nama="{{ $cust->nama }}"
                            data-tipe="{{ $cust->tipe }}"
                            data-telepon="{{ $cust->telepon }}"
                            data-alamat="{{ $cust->alamat }}"
                            data-catatan="{{ $cust->catatan }}">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit Data
                        </button>
                    </div>
                </div>
                @empty
                <div class="text-center py-4 text-muted bg-white rounded p-3">Belum ada data pelanggan.</div>
                @endforelse
            </div>
        </div>
    </div>

    @if($customers->hasPages())
    <div class="card-footer bg-white border-top py-3">
        {{ $customers->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<!-- Modal Tambah Pelanggan -->
<div class="modal fade" id="addCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('customers.store') }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Tambah Pelanggan Baru</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Pelanggan / Instansi <span class="text-danger">*</span></label>
                        <input type="text" name="nama" class="form-control" required placeholder="Contoh: SDN 01 / Bapak Andi">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tipe Pelanggan</label>
                            <select name="tipe" class="form-select">
                                <option value="Umum">Umum</option>
                                <option value="Instansi/Sekolah">Instansi / Sekolah</option>
                                <option value="Reseller">Reseller / Toko</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">No. Telepon / WA</label>
                            <input type="text" name="telepon" class="form-control" placeholder="08...">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2"></textarea>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan</label>
                        <input type="text" name="catatan" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4">Simpan Pelanggan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Pelanggan -->
<div class="modal fade" id="editCustomerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="editCustomerForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-header">
                    <h6 class="modal-title fw-bold">Edit Data Pelanggan</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nama Pelanggan / Instansi <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="editCustNama" class="form-control" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold">Tipe Pelanggan</label>
                            <select name="tipe" id="editCustTipe" class="form-select">
                                <option value="Umum">Umum</option>
                                <option value="Instansi/Sekolah">Instansi / Sekolah</option>
                                <option value="Reseller">Reseller / Toko</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold">No. Telepon / WA</label>
                            <input type="text" name="telepon" id="editCustTelp" class="form-control">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alamat</label>
                        <textarea name="alamat" id="editCustAlamat" class="form-control" rows="2"></textarea>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan</label>
                        <input type="text" name="catatan" id="editCustCatatan" class="form-control">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-primary px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Bayar Piutang / Tempo -->
<div class="modal fade" id="payDebtModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form id="payDebtForm" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h6 class="modal-title fw-bold">Catat Pembayaran Piutang / Tempo</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="p-3 bg-light rounded border mb-3">
                        <div class="small text-muted">No. Nota: <strong id="debtTrxNo" class="text-dark"></strong></div>
                        <div class="small text-muted">Pelanggan: <strong id="debtCustName" class="text-dark"></strong></div>
                        <div class="mt-2 d-flex justify-content-between align-items-center">
                            <span class="small text-muted">Sisa Piutang:</span>
                            <strong class="text-danger fs-5" id="debtSisaDisplay">Rp 0</strong>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Nominal Pembayaran (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_bayar" id="debtPayAmount" class="form-control" min="1" step="100" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select name="metode_pembayaran" class="form-select">
                            <option value="Tunai">Tunai</option>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="QRIS">QRIS</option>
                            <option value="Debit">Debit</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Pelunasan / Cicilan ke-1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success px-4">Simpan Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('editCustomerModal')?.addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        document.getElementById('editCustomerForm').action = '/customers/' + btn.dataset.id;
        document.getElementById('editCustNama').value = btn.dataset.nama || '';
        document.getElementById('editCustTipe').value = btn.dataset.tipe || 'Umum';
        document.getElementById('editCustTelp').value = btn.dataset.telepon || '';
        document.getElementById('editCustAlamat').value = btn.dataset.alamat || '';
        document.getElementById('editCustCatatan').value = btn.dataset.catatan || '';
    });

    document.getElementById('payDebtModal')?.addEventListener('show.bs.modal', function (e) {
        const btn = e.relatedTarget;
        const sisa = parseFloat(btn.dataset.sisa || 0);
        document.getElementById('payDebtForm').action = '/sales/' + btn.dataset.saleId + '/pay-debt';
        document.getElementById('debtTrxNo').textContent = btn.dataset.trx;
        document.getElementById('debtCustName').textContent = btn.dataset.customer;
        document.getElementById('debtSisaDisplay').textContent = 'Rp ' + Number(sisa).toLocaleString('id-ID');
        document.getElementById('debtPayAmount').value = sisa;
        document.getElementById('debtPayAmount').max = sisa;
    });
</script>
@endsection
