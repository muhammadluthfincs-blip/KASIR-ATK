@extends('layouts.app')

@section('title', 'Buat Stock Opname')
@section('page_title', 'Input Stock Opname Fisik')
@section('page_subtitle', 'Masukkan hasil hitung stok fisik di rak; selisih akan otomatis menyesuaikan stok sistem')

@section('content')
<div class="card border-0 shadow-sm mb-3" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
    <div class="card-body p-3">
        <form action="{{ route('stock-opnames.create') }}" method="GET" class="row g-2 align-items-center">
            <div class="col-md-5 col-12">
                <label class="form-label small fw-semibold mb-1">Filter Kategori Barang (Opsional):</label>
                <select name="category_id" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="">Tampilkan Semua Barang Fisik</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-7 col-12 text-md-end small text-muted">
                No. Referensi: <strong class="font-monospace text-primary">{{ $nextNumber }}</strong>
            </div>
        </form>
    </div>
</div>

<form action="{{ route('stock-opnames.store') }}" method="POST">
    @csrf
    <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
        <div class="card-header bg-white py-3">
            <div class="row g-2 align-items-center">
                <div class="col-md-3 col-12">
                    <label class="form-label small fw-semibold mb-1">Tanggal Opname <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-md-9 col-12">
                    <label class="form-label small fw-semibold mb-1">Catatan Stock Opname</label>
                    <input type="text" name="catatan" class="form-control form-control-sm" placeholder="Contoh: Cek fisik bulanan rak alat tulis & kertas...">
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <!-- Responsive Table/Cards (Unified responsive form inputs) -->
            <div class="p-2 p-md-0">
                <div class="row g-2 d-md-none">
                    @foreach($products as $idx => $p)
                    <div class="col-12">
                        <div class="card border p-3 bg-white">
                            <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $p->id }}" class="opname-pid-{{ $p->id }}">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <div>
                                    <span class="badge bg-light text-dark border font-monospace">{{ $p->kode_barang }}</span>
                                    <h6 class="fw-bold text-dark mt-1 mb-0 text-break">{{ $p->nama_barang }}</h6>
                                </div>
                                <span class="badge bg-secondary bg-opacity-10 text-dark">Sistem: {{ $p->stok }} {{ $p->satuan }}</span>
                            </div>
                            <div class="row g-2 align-items-center">
                                <div class="col-5">
                                    <label class="form-label small mb-1 fw-semibold">Stok Fisik</label>
                                    <input type="number" name="items[{{ $idx }}][stok_fisik]" class="form-control form-control-sm fw-bold opname-input" data-idx="{{ $idx }}" data-system="{{ $p->stok }}" value="{{ $p->stok }}" min="0" required>
                                </div>
                                <div class="col-7">
                                    <label class="form-label small mb-1">Keterangan Selisih</label>
                                    <input type="text" name="items[{{ $idx }}][keterangan]" class="form-control form-control-sm" placeholder="Opsional...">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="table-responsive d-none d-md-block">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">No</th>
                                <th>Kode &amp; Nama Barang</th>
                                <th class="text-center">Stok Sistem</th>
                                <th class="text-center" style="width: 150px;">Stok Fisik Nyata</th>
                                <th class="text-center">Selisih</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($products as $idx => $p)
                            <tr>
                                <td class="text-muted">{{ $idx + 1 }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $p->nama_barang }}</div>
                                    <small class="text-muted font-monospace">{{ $p->kode_barang }} &bull; {{ $p->satuan }}</small>
                                </td>
                                <td class="text-center font-monospace fw-bold">{{ $p->stok }}</td>
                                <td>
                                    <input type="hidden" name="items[{{ $idx }}][product_id]" value="{{ $p->id }}">
                                    <input type="number" name="items[{{ $idx }}][stok_fisik]" class="form-control form-control-sm text-center fw-bold desktop-opname-input" data-row="{{ $idx }}" data-system="{{ $p->stok }}" value="{{ $p->stok }}" min="0" required>
                                </td>
                                <td class="text-center font-monospace fw-bold" id="diffBadge-{{ $idx }}">0</td>
                                <td>
                                    <input type="text" name="items[{{ $idx }}][keterangan]" class="form-control form-control-sm" placeholder="Catatan selisih...">
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="card-footer bg-light p-3 d-flex justify-content-between flex-wrap gap-2">
            <a href="{{ route('stock-opnames.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fa-solid fa-arrow-left me-1"></i> Batal
            </a>
            <button type="submit" class="btn btn-sm btn-primary px-4" onclick="return confirm('Simpan Stock Opname? Stok komputer akan disesuaikan dengan stok fisik nyata.')">
                <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Hasil Stock Opname
            </button>
        </div>
    </div>
</form>
@endsection

@section('scripts')
<script>
    // Sync mobile and desktop inputs so no duplicate field name clash happens on submit!
    function syncOpnameInputs() {
        const isMobile = window.innerWidth < 768;
        document.querySelectorAll('.d-md-none input').forEach(el => el.disabled = !isMobile);
        document.querySelectorAll('.d-none.d-md-block input').forEach(el => el.disabled = isMobile);
    }
    window.addEventListener('resize', syncOpnameInputs);
    document.addEventListener('DOMContentLoaded', syncOpnameInputs);

    document.querySelectorAll('.desktop-opname-input').forEach(inp => {
        inp.addEventListener('input', function () {
            const sys = parseInt(this.dataset.system || 0);
            const fis = parseInt(this.value || 0);
            const diff = fis - sys;
            const badge = document.getElementById('diffBadge-' + this.dataset.row);
            if (badge) {
                badge.textContent = (diff > 0 ? '+' : '') + diff;
                badge.className = 'text-center font-monospace fw-bold ' + (diff < 0 ? 'text-danger' : (diff > 0 ? 'text-success' : 'text-muted'));
            }
        });
    });
</script>
@endsection
