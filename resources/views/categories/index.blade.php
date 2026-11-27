@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page_title', 'Kategori Barang')
@section('page_subtitle', 'Kelola kelompok dan klasifikasi produk ATK')

@section('content')
<div class="card">
    <div class="card-header d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-between gap-2">
        <form action="{{ route('categories.index') }}" method="GET" class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 400px;">
            <div class="input-group input-group-sm flex-grow-1">
                <span class="input-group-text bg-light border-end-0"><i class="fa-solid fa-magnifying-glass text-muted"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama atau kode..." value="{{ $search }}">
            </div>
            @if($search)
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>

        <button type="button" class="btn btn-sm btn-primary d-flex align-items-center justify-content-center gap-2 flex-shrink-0" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Kategori</span>
        </button>
    </div>

    <div class="card-body p-0">
        <!-- Desktop Table View (Layar Tablet & Desktop >= 768px) -->
        <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 120px;">Kode</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-center" style="width: 130px;">Jumlah Produk</th>
                        <th class="text-center" style="width: 140px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $index => $cat)
                    <tr>
                        <td class="text-muted">{{ $categories->firstItem() + $index }}</td>
                        <td>
                            <span class="badge bg-light text-dark border font-monospace fw-bold">{{ $cat->code }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $cat->name }}</td>
                        <td class="text-muted small">{{ $cat->description ?: '-' }}</td>
                        <td class="text-center">
                            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1">
                                {{ $cat->products_count }} item
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex align-items-center gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary rounded-2 shadow-sm" title="Edit"
                                    data-bs-toggle="modal"
                                    data-bs-target="#editCategoryModal"
                                    data-id="{{ $cat->id }}"
                                    data-name="{{ $cat->name }}"
                                    data-code="{{ $cat->code }}"
                                    data-description="{{ $cat->description }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </button>
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-2 shadow-sm" title="Hapus" {{ $cat->products_count > 0 ? 'disabled' : '' }}>
                                        <i class="fa-solid fa-trash-can"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fa-solid fa-folder-open fs-3 d-block mb-2 opacity-50"></i>
                            Tidak ada data kategori ditemukan.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Mobile Card List View (Layar Ponsel < 768px: Responsif, Rapi, Bebas Potongan) -->
        <div class="d-block d-md-none p-2 bg-light">
            <div class="d-flex flex-column gap-2">
                @forelse($categories as $index => $cat)
                <div class="card border-0 shadow-sm rounded-3 p-3 bg-white" style="border: 1px solid #e2e8f0 !important;">
                    <!-- Baris Atas: Nomor, Nama Kategori, Kode & Badge Jumlah Produk -->
                    <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                        <div class="d-flex align-items-start gap-2 min-w-0">
                            <span class="badge bg-secondary-subtle text-secondary font-monospace rounded-pill flex-shrink-0" style="font-size: 0.75rem; padding: 4px 8px;">
                                #{{ $categories->firstItem() + $index }}
                            </span>
                            <div class="min-w-0">
                                <h6 class="fw-bold text-dark mb-0 text-break" style="font-size: 0.96rem; line-height: 1.35;">
                                    {{ $cat->name }}
                                </h6>
                                <span class="badge bg-light text-muted border font-monospace mt-1" style="font-size: 0.72rem;">
                                    {{ $cat->code }}
                                </span>
                            </div>
                        </div>
                        <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1 flex-shrink-0 fw-semibold" style="font-size: 0.75rem;">
                            <i class="fa-solid fa-boxes-stacked me-1"></i>{{ $cat->products_count }} item
                        </span>
                    </div>

                    <!-- Deskripsi Kategori (Melebar Penuh Tanpa Memanjang Kolom Sempit) -->
                    <div class="p-2 bg-light rounded-2 border my-2">
                        <span class="text-muted small d-block mb-1" style="font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.5px;">Deskripsi:</span>
                        <p class="text-secondary small mb-0" style="font-size: 0.84rem; line-height: 1.45; word-break: break-word;">
                            {{ $cat->description ?: 'Tidak ada deskripsi untuk kategori ini.' }}
                        </p>
                    </div>

                    <!-- Tombol Aksi: Gap Jelas (gap-2), Area Sentuh Nyaman (min-height: 38px, min-width: 80px), Tidak Menempel -->
                    <div class="d-flex align-items-center justify-content-end gap-2 mt-2 pt-2 border-top">
                        <button type="button" class="btn btn-sm btn-outline-secondary d-flex align-items-center justify-content-center gap-1 py-1 px-3 rounded-2 shadow-sm"
                                style="font-size: 0.82rem; min-height: 38px; min-width: 80px;"
                                title="Edit Kategori"
                                data-bs-toggle="modal"
                                data-bs-target="#editCategoryModal"
                                data-id="{{ $cat->id }}"
                                data-name="{{ $cat->name }}"
                                data-code="{{ $cat->code }}"
                                data-description="{{ $cat->description }}">
                            <i class="fa-solid fa-pen-to-square"></i>
                            <span>Edit</span>
                        </button>
                        <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger d-flex align-items-center justify-content-center gap-1 py-1 px-3 rounded-2 shadow-sm"
                                    style="font-size: 0.82rem; min-height: 38px; min-width: 80px;"
                                    title="Hapus Kategori"
                                    {{ $cat->products_count > 0 ? 'disabled' : '' }}>
                                <i class="fa-solid fa-trash-can"></i>
                                <span>Hapus</span>
                            </button>
                        </form>
                    </div>
                </div>
                @empty
                <div class="text-center py-5 text-muted bg-white rounded-3 p-3">
                    <i class="fa-solid fa-folder-open fs-2 d-block mb-2 opacity-50"></i>
                    Tidak ada data kategori ditemukan.
                </div>
                @endforelse
            </div>
        </div>
    </div>

    @if($categories->hasPages())
    <div class="card-footer bg-white border-top py-3">
        <div class="d-flex justify-content-center align-items-center flex-wrap mobile-pagination">
            {{ $categories->links('pagination::bootstrap-5') }}
        </div>
    </div>
    @endif
</div>

<!-- Modal Tambah Kategori -->
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('categories.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-tags text-primary me-2"></i>Tambah Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" placeholder="Contoh: Alat Tulis" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kode Kategori (Opsional)</label>
                    <input type="text" name="code" class="form-control font-monospace" placeholder="Contoh: ATK (Otomatis jika kosong)">
                    <small class="text-muted">Jika dikosongkan, sistem akan mengenerate kode otomatis.</small>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Keterangan singkat kategori..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Kategori -->
<div class="modal fade" id="editCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form id="editCategoryForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <h5 class="modal-title fw-bold"><i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Kategori</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Nama Kategori <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="editCategoryName" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Kode Kategori</label>
                    <input type="text" name="code" id="editCategoryCode" class="form-control font-monospace" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Deskripsi</label>
                    <textarea name="description" id="editCategoryDescription" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-sm btn-light border" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-sm btn-primary">Perbarui Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const editModal = document.getElementById('editCategoryModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            const button = event.relatedTarget;
            const id = button.getAttribute('data-id');
            const name = button.getAttribute('data-name');
            const code = button.getAttribute('data-code');
            const desc = button.getAttribute('data-description');

            const form = document.getElementById('editCategoryForm');
            form.action = '/categories/' + id;

            document.getElementById('editCategoryName').value = name;
            document.getElementById('editCategoryCode').value = code;
            document.getElementById('editCategoryDescription').value = desc || '';
        });
    });
</script>
@endsection

