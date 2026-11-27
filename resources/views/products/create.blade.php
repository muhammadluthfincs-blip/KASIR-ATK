@extends('layouts.app')

@section('title', 'Tambah Produk')
@section('page_title', 'Tambah Produk Baru')
@section('page_subtitle', 'Tambahkan data barang ATK ke dalam katalog toko')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card">
            <div class="card-header bg-light">
                <span class="fw-bold"><i class="fa-solid fa-box-open text-primary me-2"></i>Formulir Data Produk ATK</span>
            </div>
            <form action="{{ route('products.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Kode Barang <span class="text-danger">*</span></label>
                            <input type="text" name="kode_barang" class="form-control font-monospace @error('kode_barang') is-invalid @enderror" value="{{ old('kode_barang', $nextCode) }}" required>
                            <small class="text-muted">Kode unik identifikasi barang.</small>
                            @error('kode_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Barcode EAN / UPC (Opsional)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-muted"><i class="fa-solid fa-barcode"></i></span>
                                <input type="text" name="barcode" id="productBarcodeInput" class="form-control font-monospace @error('barcode') is-invalid @enderror" placeholder="Contoh: 8992345000012" value="{{ old('barcode') }}" autocomplete="off">
                                <button class="btn btn-primary d-flex align-items-center gap-1 shadow-sm px-3" type="button" id="btnScanProductBarcode" title="Scan Barcode via Kamera HP/Webcam">
                                    <i class="fa-solid fa-camera"></i>
                                    <span class="d-none d-sm-inline fw-semibold">Scan Barcode</span>
                                </button>
                            </div>
                            <small class="text-muted">Dapat diketik manual, menggunakan scanner barcode USB/Bluetooth, atau dipindai langsung via kamera.</small>
                            @error('barcode') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-8">
                            <label class="form-label fw-semibold small">Nama Barang ATK <span class="text-danger">*</span></label>
                            <input type="text" name="nama_barang" class="form-control @error('nama_barang') is-invalid @enderror" placeholder="Contoh: Buku Tulis Sidu 38 Lembar" value="{{ old('nama_barang') }}" required>
                            @error('nama_barang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Kategori <span class="text-danger">*</span></label>
                            <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->name }} ({{ $cat->code }})
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Satuan Barang <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
                                @php
                                    $satuanList = ['Pcs', 'Rim', 'Box', 'Lusin', 'Pak', 'Botol', 'Buah', 'Set', 'Roll', 'Lembar', 'Buku'];
                                @endphp
                                @foreach($satuanList as $sat)
                                    <option value="{{ $sat }}" {{ old('satuan', 'Pcs') == $sat ? 'selected' : '' }}>{{ $sat }}</option>
                                @endforeach
                            </select>
                            @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Harga Beli / Modal (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="harga_beli" id="inputHargaBeli" class="form-control @error('harga_beli') is-invalid @enderror" min="0" step="100" placeholder="0" value="{{ old('harga_beli', 0) }}" required>
                            </div>
                            @error('harga_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4">
                            <label class="form-label fw-semibold small">Harga Jual Konsumen (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="harga_jual" id="inputHargaJual" class="form-control @error('harga_jual') is-invalid @enderror" min="0" step="100" placeholder="0" value="{{ old('harga_jual', 0) }}" required>
                            </div>
                            @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Live Margin Indicator -->
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3 d-flex flex-wrap align-items-center justify-content-between gap-3 border">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fa-solid fa-chart-line text-success fs-5"></i>
                                    <div>
                                        <div class="fw-semibold small">Kalkulasi Laba Per Unit:</div>
                                        <small class="text-muted">Selisih antara harga jual dan harga beli</small>
                                    </div>
                                </div>
                                <div class="d-flex align-items-center gap-4">
                                    <div>
                                        <span class="small text-muted d-block">Laba Kotor Unit:</span>
                                        <strong id="profitPreview" class="text-success fs-6">Rp 0</strong>
                                    </div>
                                    <div>
                                        <span class="small text-muted d-block">Margin:</span>
                                        <strong id="marginPreview" class="text-primary fs-6">0%</strong>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stok" class="form-control @error('stok') is-invalid @enderror" min="0" placeholder="0" value="{{ old('stok', 0) }}" required>
                            <small class="text-muted">Akan dicatat otomatis sebagai saldo stok awal pada kartu stok.</small>
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold small">Batas Stok Minimum <span class="text-danger">*</span></label>
                            <input type="number" name="stok_minimum" class="form-control @error('stok_minimum') is-invalid @enderror" min="1" placeholder="5" value="{{ old('stok_minimum', 5) }}" required>
                            <small class="text-muted">Sistem akan memberi peringatan jika stok mencapai nilai ini.</small>
                            @error('stok_minimum') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold small">Deskripsi / Spesifikasi Produk</label>
                            <textarea name="deskripsi" class="form-control" rows="3" placeholder="Informasi ukuran, isi per pak, warna, merk, dll...">{{ old('deskripsi') }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light p-3 d-flex justify-content-between">
                    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i> Kembali ke Daftar
                    </a>
                    <button type="submit" class="btn btn-sm btn-primary px-4">
                        <i class="fa-solid fa-floppy-disk me-1"></i> Simpan Produk
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Pemindai Kamera Barcode Produk Baru -->
<div class="modal fade" id="productBarcodeScannerModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header bg-dark text-white py-3">
                <h6 class="modal-title fw-bold d-flex align-items-center gap-2">
                    <i class="fa-solid fa-barcode text-primary"></i>
                    <span>Scan Barcode Produk Baru</span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 text-center bg-black">
                <div id="productBarcodeCameraViewport" style="width: 100%; min-height: 250px; border-radius: 12px; overflow: hidden; background: #111;"></div>
                <div class="text-white-50 small mt-2">
                    <i class="fa-solid fa-circle-info me-1 text-info"></i>
                    Arahkan kamera ponsel/webcam ke barcode fisik kemasan barang ATK.
                </div>
            </div>
            <div class="modal-footer bg-light py-2">
                <button type="button" class="btn btn-sm btn-secondary w-100" data-bs-dismiss="modal">
                    <i class="fa-solid fa-xmark me-1"></i> Tutup Pemindai
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const beliInput = document.getElementById('inputHargaBeli');
        const jualInput = document.getElementById('inputHargaJual');
        const profitPreview = document.getElementById('profitPreview');
        const marginPreview = document.getElementById('marginPreview');
        const barcodeInput = document.getElementById('productBarcodeInput');
        const btnScan = document.getElementById('btnScanProductBarcode');

        function updateMargin() {
            const beli = parseFloat(beliInput.value) || 0;
            const jual = parseFloat(jualInput.value) || 0;
            const profit = jual - beli;
            const margin = jual > 0 ? (profit / jual) * 100 : 0;

            profitPreview.innerText = 'Rp ' + Number(profit).toLocaleString('id-ID');
            profitPreview.className = profit >= 0 ? 'text-success fs-6' : 'text-danger fs-6';
            marginPreview.innerText = margin.toFixed(1) + '%';
        }

        beliInput.addEventListener('input', updateMargin);
        jualInput.addEventListener('input', updateMargin);
        updateMargin();

        // Audio Beep Synthesizer
        function playBeep() {
            try {
                const AudioCtx = window.AudioContext || window.webkitAudioContext;
                if (!AudioCtx) return;
                const ctx = new AudioCtx();
                const osc = ctx.createOscillator();
                const gain = ctx.createGain();
                osc.type = 'sine';
                osc.frequency.setValueAtTime(1760, ctx.currentTime);
                gain.gain.setValueAtTime(0.25, ctx.currentTime);
                gain.gain.exponentialRampToValueAtTime(0.01, ctx.currentTime + 0.12);
                osc.connect(gain);
                gain.connect(ctx.destination);
                osc.start();
                osc.stop(ctx.currentTime + 0.12);
            } catch (e) {}
        }

        // Camera Scanner Logic for Products Create
        let productQrScanner = null;
        let productModalInstance = null;

        function initScannerModal() {
            if (!productModalInstance) {
                const modalEl = document.getElementById('productBarcodeScannerModal');
                productModalInstance = new bootstrap.Modal(modalEl);
                modalEl.addEventListener('hidden.bs.modal', function () {
                    stopCamera();
                });
            }
        }

        function stopCamera() {
            if (productQrScanner) {
                try {
                    productQrScanner.stop().catch(() => {}).finally(() => {
                        productQrScanner.clear();
                        productQrScanner = null;
                    });
                } catch (e) {
                    productQrScanner = null;
                }
            }
        }

        function handleBarcodeResult(scannedText) {
            const cleanCode = scannedText.trim();
            if (!cleanCode) return;

            playBeep();
            stopCamera();
            if (productModalInstance) productModalInstance.hide();

            barcodeInput.value = cleanCode;
            barcodeInput.classList.add('is-valid');
            setTimeout(() => barcodeInput.classList.remove('is-valid'), 2000);

            // Focus next field (Nama Barang)
            const nameInput = document.querySelector('input[name="nama_barang"]');
            if (nameInput) nameInput.focus();
        }

        if (btnScan) {
            btnScan.addEventListener('click', function () {
                initScannerModal();
                productModalInstance.show();

                if (typeof Html5Qrcode === 'undefined') {
                    alert("Library pemindai kamera belum selesai dimuat. Harap periksa koneksi internet Anda.");
                    return;
                }

                if (!productQrScanner) {
                    productQrScanner = new Html5Qrcode("productBarcodeCameraViewport");
                }

                const config = {
                    fps: 15,
                    qrbox: { width: 250, height: 140 },
                    aspectRatio: 1.333334
                };

                productQrScanner.start(
                    { facingMode: "environment" },
                    config,
                    (decodedText) => handleBarcodeResult(decodedText),
                    () => {}
                ).catch(err => {
                    console.error("Camera error:", err);
                    productQrScanner.start(
                        {},
                        config,
                        (decodedText) => handleBarcodeResult(decodedText),
                        () => {}
                    ).catch(e => {
                        alert("Tidak dapat mengakses kamera. Pastikan izin kamera aktif pada browser.");
                    });
                });
            });
        }

        // Physical Barcode Scanner Gun support: on Enter in barcode input, beep & jump to nama_barang
        if (barcodeInput) {
            barcodeInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    if (this.value.trim()) {
                        playBeep();
                        const nameInput = document.querySelector('input[name="nama_barang"]');
                        if (nameInput) nameInput.focus();
                    }
                }
            });
        }
    });
</script>
@endsection

