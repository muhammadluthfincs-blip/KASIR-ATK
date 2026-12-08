@extends('layouts.app')

@section('title', 'Laporan Harian Kasir')
@section('page_title', 'Laporan Harian Kasir (Closing Shift)')
@section('page_subtitle', 'Rekapitulasi penjualan, kas masuk, dan rincian item per kasir per hari')

@section('styles')
<style>
    .shift-report-banner {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: clamp(14px, 3vw, 24px);
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
    }
    .shift-tag {
        font-size: 0.72rem;
        letter-spacing: 1.5px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .shift-cashier-title {
        font-size: clamp(1.05rem, 2.2vw, 1.25rem);
        font-weight: 700;
        color: #1e293b;
        word-break: break-word;
    }
    .shift-total-amount {
        font-size: clamp(1.3rem, 3vw, 2.1rem);
        font-weight: 800;
        color: #ca8a04;
        letter-spacing: -0.5px;
        word-break: break-word;
    }
    .closing-stat-card {
        border-radius: 12px;
        padding: 20px 22px;
        border: 1px solid #e2e8f0;
        background: #ffffff;
        box-shadow: 0 1px 3px rgba(0,0,0,0.03);
        height: 100%;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .closing-stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.06);
    }
    .payment-method-row {
        padding: 14px 18px;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: background-color 0.15s ease;
    }
    .payment-method-row:last-child {
        border-bottom: none;
    }
    .payment-method-row:hover {
        background-color: #f8fafc;
    }
</style>
@endsection

@section('content')
<!-- Filter & Action Header -->
<div class="card mb-4 border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important;">
    <div class="card-body p-3">
        <form action="{{ route('cashier.closing') }}" method="GET" class="row g-2 align-items-end">
            <div class="col-md-3 col-6">
                <label class="form-label mb-1 fw-semibold text-secondary small">Tanggal Transaksi:</label>
                <input type="date" name="date" class="form-control form-control-sm" value="{{ $date }}" onchange="this.form.submit()">
            </div>

            @if(auth()->user()->role === 'admin')
            <div class="col-md-3 col-6">
                <label class="form-label mb-1 fw-semibold text-secondary small">Kasir:</label>
                <select name="cashier_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach($cashiersList as $c)
                        <option value="{{ $c->id }}" {{ $cashier->id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif

            <!-- Action Buttons: Thermal & A4 -->
            <div class="col-md-{{ auth()->user()->role === 'admin' ? '6' : '9' }} col-12 d-flex flex-wrap align-items-center justify-content-md-end gap-2 mt-2 mt-md-0">
                <button type="button" class="btn btn-sm btn-outline-primary d-flex align-items-center justify-content-center gap-2 px-3 py-2 shadow-sm flex-grow-1 flex-md-grow-0" data-bs-toggle="modal" data-bs-target="#thermalClosingModal">
                    <i class="fa-solid fa-print"></i>
                    <span>Cetak Struk Rekap</span>
                </button>
                <a href="{{ route('cashier.closing.print-a4', ['date' => $date, 'cashier_id' => $cashier->id]) }}" target="_blank" class="btn btn-sm btn-primary d-flex align-items-center justify-content-center gap-2 px-3 py-2 shadow-sm flex-grow-1 flex-md-grow-0">
                    <i class="fa-solid fa-file-invoice"></i>
                    <span>Laporan Lengkap (A4)</span>
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Kontrol Shift Kasir (Buka Kasir / Modal Awal & Hitung Laci Fisik) -->
<div class="card border-0 shadow-sm mb-4" style="border: 1px solid #cbd5e1 !important; border-radius: 12px;">
    <div class="card-body p-3">
        @if(!$shift)
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <div class="fw-bold text-dark"><i class="fa-solid fa-cash-register text-primary me-2"></i>Status Shift: Belum Dibuka</div>
                    <small class="text-muted">Catat modal awal uang receh/kembalian di laci sebelum melayani transaksi hari ini.</small>
                </div>
                <button type="button" class="btn btn-sm btn-success px-3 py-2" data-bs-toggle="modal" data-bs-target="#openShiftModal">
                    <i class="fa-solid fa-play me-1"></i> Buka Shift &amp; Isi Modal Awal
                </button>
            </div>
        @elseif($shift->status === 'Buka')
            @php $expectedDrawer = (float) $shift->modal_awal + (float) $cashInDrawer; @endphp
            <div class="row g-3 align-items-center">
                <div class="col-md-7 col-12">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge bg-success">SHIFT SEDANG BUKA</span>
                        <span class="small text-muted">Sejak {{ $shift->waktu_buka->format('H:i') }} WIB</span>
                    </div>
                    <div class="small text-dark">
                        Modal Awal Laci: <strong class="font-monospace">Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}</strong> &bull;
                        Seharusnya di Laci (Modal + Tunai): <strong class="text-primary font-monospace">Rp {{ number_format($expectedDrawer, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="col-md-5 col-12 text-md-end">
                    <button type="button" class="btn btn-sm btn-warning px-3 py-2 fw-semibold w-100 w-md-auto" data-bs-toggle="modal" data-bs-target="#closeShiftModal">
                        <i class="fa-solid fa-lock me-1"></i> Tutup Shift &amp; Hitung Uang Fisik
                    </button>
                </div>
            </div>
        @else
            <div class="row g-2 align-items-center">
                <div class="col-md-8 col-12">
                    <span class="badge bg-secondary mb-1">SHIFT SUDAH DITUTUP ({{ $shift->waktu_tutup?->format('H:i') }} WIB)</span>
                    <div class="small text-dark">
                        Modal Awal: <strong>Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}</strong> &bull;
                        Uang Fisik Laci: <strong>Rp {{ number_format($shift->uang_fisik_aktual, 0, ',', '.') }}</strong>
                    </div>
                </div>
                <div class="col-md-4 col-12 text-md-end">
                    <span class="small text-muted d-block">Selisih Kas Laci:</span>
                    <strong class="fs-6 font-monospace {{ $shift->selisih < 0 ? 'text-danger' : ($shift->selisih > 0 ? 'text-primary' : 'text-success') }}">
                        {{ $shift->selisih == 0 ? 'Rp 0 (Sesuai / Pas)' : (($shift->selisih > 0 ? '+' : '-') . ' Rp ' . number_format(abs($shift->selisih), 0, ',', '.')) }}
                    </strong>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- Shift Report Main Banner -->
<div class="shift-report-banner mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div>
            <div class="shift-tag mb-1">Shift Report</div>
            <h3 class="shift-cashier-title mb-1">Laporan Closing: {{ $cashier->name }}</h3>
            <small class="text-muted">Periode: {{ \Carbon\Carbon::parse($date)->isoFormat('dddd, D MMMM Y') }}</small>
        </div>
        <div class="text-end">
            <span class="shift-total-amount font-monospace">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
        </div>
    </div>
</div>

<!-- 4 Closing Stat Cards -->
<div class="row g-2 g-sm-3 mb-3 mb-sm-4">
    <!-- Card 1: Uang Tunai di Laci -->
    <div class="col-xxl-3 col-md-6 col-6">
        <div class="closing-stat-card border-start border-4 border-success p-2 p-sm-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold text-truncate">Tunai Fisik</span>
                <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.95rem;">
                    <i class="fa-solid fa-money-bill-wave"></i>
                </div>
            </div>
            <h4 class="fw-bold mb-1 text-success font-monospace text-truncate" style="font-size: clamp(1.05rem, 1.25vw, 1.55rem);">Rp {{ number_format($cashInDrawer, 0, ',', '.') }}</h4>
            <span class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Di laci kasir</span>
        </div>
    </div>

    <!-- Card 2: Non-Tunai -->
    <div class="col-xxl-3 col-md-6 col-6">
        <div class="closing-stat-card border-start border-4 border-primary p-2 p-sm-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold text-truncate">Non-Tunai</span>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.95rem;">
                    <i class="fa-solid fa-qrcode"></i>
                </div>
            </div>
            <h4 class="fw-bold mb-1 text-primary font-monospace text-truncate" style="font-size: clamp(1.05rem, 1.25vw, 1.55rem);">Rp {{ number_format($nonCash, 0, ',', '.') }}</h4>
            <span class="text-muted d-block text-truncate" style="font-size: 0.72rem;">QRIS & Bank</span>
        </div>
    </div>

    <!-- Card 3: Total Barang Terjual -->
    <div class="col-xxl-3 col-md-6 col-6">
        <div class="closing-stat-card border-start border-4 border-info p-2 p-sm-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold text-truncate">Barang Terjual</span>
                <div class="stat-icon bg-info bg-opacity-10 text-info rounded-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.95rem;">
                    <i class="fa-solid fa-box-open"></i>
                </div>
            </div>
            <h4 class="fw-bold mb-1 text-dark text-truncate" style="font-size: clamp(1.05rem, 1.25vw, 1.55rem);">{{ number_format($totalItemsSold) }} Item</h4>
            <span class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Unit fisik ATK</span>
        </div>
    </div>

    <!-- Card 4: Total Potongan Diskon -->
    <div class="col-xxl-3 col-md-6 col-6">
        <div class="closing-stat-card border-start border-4 border-warning p-2 p-sm-3">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <span class="text-secondary small fw-semibold text-truncate">Total Diskon</span>
                <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.95rem;">
                    <i class="fa-solid fa-tags"></i>
                </div>
            </div>
            <h4 class="fw-bold mb-1 text-warning font-monospace text-truncate" style="font-size: clamp(1.05rem, 1.25vw, 1.55rem);">Rp {{ number_format($totalDiscount, 0, ',', '.') }}</h4>
            <span class="text-muted d-block text-truncate" style="font-size: 0.72rem;">Potongan kasir</span>
        </div>
    </div>
</div>

<!-- Details: Payment Breakdown & Completed Transactions -->
<div class="row g-3">
    <!-- Left Column: Payment Methods -->
    <div class="col-lg-5 col-12">
        <div class="card h-100 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-header bg-white py-3 border-bottom d-flex align-items-center gap-2">
                <i class="fa-solid fa-wallet text-primary"></i>
                <span class="fw-bold text-dark">Rincian Metode Pembayaran</span>
            </div>
            <div class="card-body p-0">
                @foreach($paymentBreakdown as $key => $method)
                <div class="payment-method-row">
                    <div class="d-flex align-items-center gap-3">
                        <div class="stat-icon bg-light rounded-3 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                            <i class="fa-solid {{ $method['icon'] }}"></i>
                        </div>
                        <div>
                            <div class="fw-semibold text-dark">{{ $method['name'] }}</div>
                            <small class="text-muted">{{ $method['count'] }} transaksi</small>
                        </div>
                    </div>
                    <div class="text-end fw-bold font-monospace text-dark fs-6">
                        Rp {{ number_format($method['total'], 0, ',', '.') }}
                    </div>
                </div>
                @endforeach
            </div>
            <div class="card-footer bg-light p-3 border-top d-flex justify-content-between align-items-center">
                <span class="fw-bold text-dark">Total Pemasukan Shift:</span>
                <span class="fw-bold text-primary fs-5 font-monospace">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Right Column: Completed Transactions List -->
    <div class="col-lg-7 col-12">
        <div class="card h-100 shadow-sm border-0" style="border: 1px solid #e2e8f0 !important;">
            <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="fa-solid fa-list-check text-primary"></i>
                    <span class="fw-bold text-dark">Daftar Transaksi Selesai ({{ $totalSalesCount }})</span>
                </div>
                <small class="text-muted">{{ $cashier->name }}</small>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top">
                            <tr>
                                <th>No. Transaksi</th>
                                <th>Waktu</th>
                                <th class="text-center">Item</th>
                                <th>Metode</th>
                                <th class="text-end">Total Bayar</th>
                                <th class="text-center" style="width: 60px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($sales as $s)
                            <tr>
                                <td>
                                    <a href="{{ route('sales.show', $s->id) }}" class="font-monospace fw-bold text-primary text-decoration-none">
                                        {{ $s->nomor_transaksi }}
                                    </a>
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $s->tanggal_transaksi ? $s->tanggal_transaksi->format('H:i') . ' WIB' : '-' }}</span>
                                </td>
                                <td class="text-center font-monospace">{{ $s->total_item }}</td>
                                <td>
                                    <span class="badge bg-light text-dark border">{{ $s->metode_pembayaran }}</span>
                                </td>
                                <td class="text-end fw-bold font-monospace text-dark">
                                    Rp {{ number_format($s->total_bayar, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('sales.receipt', $s->id) }}" target="_blank" class="btn btn-sm btn-outline-secondary p-1 px-2" title="Cetak Struk">
                                        <i class="fa-solid fa-print"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="fa-solid fa-receipt fs-2 d-block mb-2 opacity-50"></i>
                                    Belum ada transaksi selesai pada tanggal ini.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Thermal Rekap Closing Shift -->
<div class="modal fade" id="thermalClosingModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-dark text-white py-2">
                <h6 class="modal-title fw-bold"><i class="fa-solid fa-receipt me-2"></i>Struk Rekap Closing Shift</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-3 bg-light">
                <div class="thermal-receipt shadow-sm mx-auto p-3 bg-white" style="max-width: 380px; font-family: 'Courier New', Courier, monospace; font-size: 13px; border: 1px dashed #cbd5e1;" id="printableThermalClosing">
                    <div class="text-center mb-3">
                        <h6 class="fw-bold mb-0">ATK POS</h6>
                        <small>Rekap Closing Shift Kasir</small><br>
                        <small>{{ date('d/m/Y H:i:s') }}</small>
                    </div>

                    <div class="border-top border-bottom py-2 my-2" style="border-style: dashed !important;">
                        <div class="d-flex justify-content-between">
                            <span>Kasir:</span>
                            <strong>{{ $cashier->name }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Tanggal:</span>
                            <span>{{ $date }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Total Struk:</span>
                            <strong>{{ $totalSalesCount }} Transaksi</strong>
                        </div>
                    </div>

                    <div class="py-1">
                        <div class="d-flex justify-content-between text-success fw-bold">
                            <span>Uang Tunai di Laci:</span>
                            <span>Rp {{ number_format($cashInDrawer, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between text-primary">
                            <span>Total Non-Tunai:</span>
                            <span>Rp {{ number_format($nonCash, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Barang Terjual:</span>
                            <span>{{ $totalItemsSold }} Pcs</span>
                        </div>
                        <div class="d-flex justify-content-between text-danger">
                            <span>Total Diskon:</span>
                            <span>-Rp {{ number_format($totalDiscount, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="border-top border-bottom py-2 my-2 fw-bold" style="border-style: dashed !important; font-size: 14px;">
                        <div class="d-flex justify-content-between">
                            <span>TOTAL OMSET:</span>
                            <span>Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 d-flex justify-content-between text-center" style="font-size: 11px;">
                        <div style="width: 45%;">
                            Kasir Bertugas,<br><br><br>
                            ( {{ $cashier->name }} )
                        </div>
                        <div style="width: 45%;">
                            Owner / Supervisor,<br><br><br>
                            ( .................... )
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-white d-flex justify-content-between">
                <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('cashier.closing.print-thermal', ['date' => $date, 'cashier_id' => $cashier->id]) }}" target="_blank" class="btn btn-primary btn-sm">
                    <i class="fa-solid fa-print me-1"></i> Cetak ke Printer Thermal
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Modal Buka Shift Kasir (Modal Awal) -->
<div class="modal fade" id="openShiftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('cashier.shift.open') }}" method="POST">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h6 class="modal-title fw-bold"><i class="fa-solid fa-play me-2"></i>Buka Shift Kasir</h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Modal Awal Uang Kembalian di Laci (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="modal_awal" class="form-control form-control-lg font-monospace" min="0" step="1000" value="100000" required>
                        <small class="text-muted">Masukkan total uang tunai yang disiapkan di laci saat mulai buka kasir.</small>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan Shift</label>
                        <input type="text" name="catatan" class="form-control" placeholder="Contoh: Shift Pagi">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-success px-4">Mulai Buka Kasir</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tutup Shift & Rekonsiliasi Laci -->
@if($shift && $shift->status === 'Buka')
<div class="modal fade" id="closeShiftModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="{{ route('cashier.shift.close', $shift->id) }}" method="POST">
                @csrf
                <div class="modal-header bg-warning text-dark">
                    <h6 class="modal-title fw-bold"><i class="fa-solid fa-lock me-2"></i>Tutup Shift &amp; Hitung Uang Laci</h6>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @php $expectedDrawerModal = (float) $shift->modal_awal + (float) $cashInDrawer; @endphp
                    <div class="p-3 bg-light rounded border mb-3 small">
                        <div class="d-flex justify-content-between mb-1"><span>Modal Awal Laci:</span><strong class="font-monospace">Rp {{ number_format($shift->modal_awal, 0, ',', '.') }}</strong></div>
                        <div class="d-flex justify-content-between mb-1"><span>Penjualan Tunai Sistem:</span><strong class="font-monospace text-success">+ Rp {{ number_format($cashInDrawer, 0, ',', '.') }}</strong></div>
                        <hr class="my-1">
                        <div class="d-flex justify-content-between"><span>Seharusnya Ada di Laci:</span><strong class="font-monospace text-primary">Rp {{ number_format($expectedDrawerModal, 0, ',', '.') }}</strong></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Total Uang Fisik Hasil Hitung di Laci (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="uang_fisik_aktual" class="form-control form-control-lg font-monospace" min="0" step="500" value="{{ $expectedDrawerModal }}" required>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan Tutup Kasir</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Keterangan jika ada selisih kas...">{{ $shift->catatan }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm btn-warning px-4 fw-bold">Konfirmasi &amp; Tutup Shift</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

