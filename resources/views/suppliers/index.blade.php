@extends('layouts.app')

@section('title', 'Data Supplier')
@section('page_title', 'Data Supplier')
@section('page_subtitle', 'Kelola distributor dan penyedia barang ATK')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
        <form action="{{ route('suppliers.index') }}" method="GET" class="d-flex align-items-center gap-2">
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama, telepon, email..." value="{{ $search }}">
            </div>
            @if($search)
            <a href="{{ route('suppliers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        <button type="button" class="btn btn-sm btn-primary d-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#addSupplierModal">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Supplier</span>
        </button>
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table View (Layar Tablet & Desktop >= 768px) -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Nama Supplier</th>
                        <th>Kontak Telepon</th>
                        <th>Email</th>
                        <th>Alamat</th>
                        <th class="text-center" style="width: 120px;">Pembelian</th>
                        <th class="text-center" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($suppliers as $index => $sup)
                    <tr>
                        <td class="text-muted">{{ $suppliers->firstItem() + $index }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $sup->name }}</div>
                            <small class="text-muted">{{ $sup->description ?: '-' }}</small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace">
                                <i class="fa-solid fa-phone me-1 text-primary"></i> {{ $sup->phone }}
                            </span>
                        </td>
                        <td class="small">{{ $sup->email ?: '-' }}</td>
                        <td class="small text-muted">{{ $sup->address ?: '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-info bg-opacity-10 text-info px-3 py-1">
                                {{ $sup->purchases_count }} PO
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 shadow-sm" title="Edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editSupplierModal"
                                    data-id="{{ $sup->id }}"
                                    data-name="{{ $sup->name }}"
                                    data-phone="{{ $sup->phone }}"
                                    data-email="{{ $sup->email }}"
                                    data-address="{{ $sup->address }}"
                                    data-description="{{ $sup->description }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('suppliers.destroy', $sup->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 shadow-sm" title="Hapus" {{ $sup->purchases_count > 0 ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-truck-ramp-box fs-3 d-block mb-2 opacity-50"></i>
                            Tidak ada data supplier ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card List View (Layar Ponsel < 768px: Responsif, Rapi, Bebas Potongan) -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @forelse($suppliers as $index => $sup)
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white" style="border: 1px solid #e2e8f0 !important;">
                    <!-- Baris Atas: Nomor Urut, Nama Supplier & Badge PO -->
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex align-items-start gap-2 min-w-0">
                            <span class="badge bg-secondary-subtle text-secondary font-monospace rounded-pill flex-shrink-0" style="font-size: 0.75rem; padding: 4px 8px;">
                                #{{ $suppliers->firstItem() + $index }}
                            </span>
                            <div class="min-w-0">
                                <h6 class="fw-bold text-dark mb-0 text-break" style="font-size: 0.95rem; line-height: 1.35;">
                                    {{ $sup->name }}
                                </h6>
                                @if($sup->description)
                                    <p class="text-muted small mb-0 mt-1" style="font-size: 0.8rem; line-height: 1.35;">
                                        {{ $sup->description }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        <span class="badge bg-info bg-opacity-10 text-info px-2 py-1 flex-shrink-0" style="font-size: 0.72rem;">
                            <i class="fa-solid fa-file-invoice me-1"></i>{{ $sup->purchases_count }} PO
                        </span>
                    </div>

                    <!-- Kotak Informasi Kontak: Telepon, Email Lengkap, Alamat -->
                    <div class="p-2 bg-light rounded-2 border my-2 d-flex flex-column gap-2">
                        <!-- Telepon -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                            <span class="text-muted small" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-phone text-primary me-1"></i> Kontak Telepon
                            </span>
                            <a href="tel:{{ $sup->phone }}" class="badge bg-white text-dark border font-monospace text-decoration-none py-1 px-2 shadow-sm" style="font-size: 0.76rem;">
                                <i class="fa-solid fa-phone-volume text-success me-1"></i>{{ $sup->phone }}
                            </a>
                        </div>

                        <!-- Email Lengkap & Utuh (Break-all agar tidak terpotong di tepi kanan) -->
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-1 pt-1 border-top border-white">
                            <span class="text-muted small" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-envelope text-primary me-1"></i> Email
                            </span>
                            <span class="text-dark small fw-medium" style="font-size: 0.8rem; word-break: break-all;">
                                {{ $sup->email ?: '-' }}
                            </span>
                        </div>

                        <!-- Alamat -->
                        @if($sup->address)
                        <div class="d-flex align-items-start justify-content-between flex-wrap gap-1 pt-1 border-top border-white">
                            <span class="text-muted small" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-location-dot text-danger me-1"></i> Alamat
                            </span>
                            <span class="text-muted small text-end" style="font-size: 0.78rem; max-width: 70%; word-break: break-word;">
                                {{ $sup->address }}
                            </span>
                        </div>
                        @endif
                    </div>

                    <!-- Tombol Aksi di Layar HP (Mudah Diklik & Rapi) -->
                    <div class="d-flex align-items-center justify-content-end gap-2 mt-2 pt-2 border-top">
                        <button type="button" class="btn btn-sm btn-outline-secondary d-flex align-items-center gap-1 py-1 px-3 rounded-2 shadow-sm"
                                style="font-size: 0.82rem; min-height: 36px;"
                                data-bs-toggle="modal"
                                data-bs-target="#editSupplierModal"
                                data-id="{{ $sup->id }}"
                                data-name="{{ $sup->name }}"
                                data-phone="{{ $sup->phone }}"
                                data-email="{{ $sup->email }}"
                                data-address="{{ $sup->address }}"
                                data-description="{{ $sup->description }}">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit Supplier</span>
                        </button>
                        <form action="{{ route('suppliers.destroy', $sup->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus supplier ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1 py-1 px-3 rounded-2 shadow-sm"
                                    style="font-size: 0.82rem; min-height: 36px;"
                                    {{ $sup->purchases_count > 0 ? 'disabled' : '' }}>
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 text-muted bg-white rounded-3 p-3">
                    <i class="fa-solid fa-truck-ramp-box fs-2 d-block mb-2 opacity-50"></i>
                    Tidak ada data supplier ditemukan.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    @if($suppliers->hasPages())
    <div class="card-footer bg-white border-top py-3">
        <div class="d-flex justify-content-center align-items-center flex-wrap mobile-pagination">
            {{ $suppliers->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

<!-- Modal Tambah Supplier -->
<div class="modal fade" id="addSupplierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('suppliers.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-truck-field text-primary me-2"></i>Tambah Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Supplier / PT / CV <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: PT. Sinar Dunia Sentosa" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" class="form-control" placeholder="021-xxxx / 0812xxxx" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="sales@supplier.com">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat Lengkap</label>
                    <textarea name="address" class="form-control" rows="2" placeholder="Alamat kantor / gudang supplier..."></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Keterangan Tambahan</label>
                    <textarea name="description" class="form-control" rows="2" placeholder="Catatan produk yang disuplai atau terms..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Simpan Supplier</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Supplier -->
<div class="modal fade" id="editSupplierModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editSupplierForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Supplier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Supplier / PT / CV <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editSupplierName" class="form-control" required>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="editSupplierPhone" class="form-control" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label fw-semibold small">Email</label>
                        <input type="email" name="email" id="editSupplierEmail" class="form-control">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Alamat Lengkap</label>
                    <textarea name="address" id="editSupplierAddress" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Keterangan Tambahan</label>
                    <textarea name="description" id="editSupplierDescription" class="form-control" rows="2"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Perbarui Supplier</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editModal = document.getElementById('editSupplierModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const phone = button.getAttribute('data-phone');
            const email = button.getAttribute('data-email');
            const address = button.getAttribute('data-address');
            const desc = button.getAttribute('data-description');

            const form = document.getElementById('editSupplierForm');
            form.action = '/suppliers/' + id;

            document.getElementById('editSupplierName').value = name;
            document.getElementById('editSupplierPhone').value = phone;
            document.getElementById('editSupplierEmail').value = email || '';
            document.getElementById('editSupplierAddress').value = address || '';
            document.getElementById('editSupplierDescription').value = desc || '';
        });
    });
</script>
@endsection

