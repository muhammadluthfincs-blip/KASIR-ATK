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
                            <small class="text-muted">Scan barcode kemasan fisik untuk mengisi nama & kode barang secara otomatis.</small>
                            <div id="barcodeDetectionAlert" class="mt-2 d-none"></div>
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

                        <div class="col-md-4 col-12">
                            <label class="form-label fw-semibold small">Satuan Barang <span class="text-danger">*</span></label>
                            <select name="satuan" class="form-select @error('satuan') is-invalid @enderror" required>
                                @php
                                    $satuanList = ['Pcs', 'Rim', 'Box', 'Lusin', 'Pak', 'Botol', 'Buah', 'Set', 'Roll', 'Lembar', 'Buku', 'Jasa'];
                                @endphp
                                @foreach($satuanList as $sat)
                                    <option value="{{ $sat }}" {{ old('satuan', 'Pcs') == $sat ? 'selected' : '' }}>{{ $sat }}</option>
                                @endforeach
                            </select>
                            @error('satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 col-12">
                            <label class="form-label fw-semibold small">Harga Beli / Modal (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="harga_beli" id="inputHargaBeli" class="form-control @error('harga_beli') is-invalid @enderror" min="0" step="100" placeholder="0" value="{{ old('harga_beli', 0) }}" required>
                            </div>
                            @error('harga_beli') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-4 col-12">
                            <label class="form-label fw-semibold small">Harga Jual Konsumen (Rp) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">Rp</span>
                                <input type="number" name="harga_jual" id="inputHargaJual" class="form-control @error('harga_jual') is-invalid @enderror" min="0" step="100" placeholder="0" value="{{ old('harga_jual', 0) }}" required>
                            </div>
                            @error('harga_jual') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Opsi Produk Jasa & Harga Grosir -->
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-6 col-12">
                                        <div class="form-check form-switch d-flex align-items-start gap-2 m-0">
                                            <input class="form-check-input mt-1 ms-0 flex-shrink-0" type="checkbox" role="switch" id="isServiceSwitch" name="is_service" value="1" {{ old('is_service') ? 'checked' : '' }} style="width: 2.5em; height: 1.3em; cursor: pointer;">
                                            <div>
                                                <label class="form-check-label fw-semibold text-dark d-block" for="isServiceSwitch" style="cursor: pointer;">
                                                    Produk Jasa / Layanan (Non-Stok)
                                                </label>
                                                <small class="text-muted">Aktifkan untuk Fotokopi, Print, Jilid, atau Laminating agar tidak memotong stok fisik.</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label class="form-label fw-semibold small mb-1">Min. Qty Grosir (Opsional)</label>
                                        <input type="number" name="min_grosir" class="form-control form-control-sm @error('min_grosir') is-invalid @enderror" min="2" placeholder="Contoh: 10" value="{{ old('min_grosir') }}">
                                        @error('min_grosir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                    <div class="col-md-3 col-6">
                                        <label class="form-label fw-semibold small mb-1">Harga Grosir / Unit (Rp)</label>
                                        <input type="number" name="harga_grosir" class="form-control form-control-sm @error('harga_grosir') is-invalid @enderror" min="0" step="100" placeholder="Lebih murah" value="{{ old('harga_grosir') }}">
                                        @error('harga_grosir') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            </div>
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

                        <div class="col-md-6" id="stokAwalWrapper">
                            <label class="form-label fw-semibold small">Stok Awal <span class="text-danger">*</span></label>
                            <input type="number" name="stok" id="inputStokAwal" class="form-control @error('stok') is-invalid @enderror" min="0" placeholder="0" value="{{ old('stok', 0) }}" required>
                            <small class="text-muted">Akan dicatat otomatis sebagai saldo stok awal pada kartu stok.</small>
                            @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6" id="stokMinWrapper">
                            <label class="form-label fw-semibold small">Batas Stok Minimum <span class="text-danger">*</span></label>
                            <input type="number" name="stok_minimum" id="inputStokMinimum" class="form-control @error('stok_minimum') is-invalid @enderror" min="0" placeholder="5" value="{{ old('stok_minimum', 5) }}" required>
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

        // Toggle Jasa / Layanan (Non-Stok)
        const serviceSwitch = document.getElementById('isServiceSwitch');
        const stokAwalInput = document.getElementById('inputStokAwal');
        const stokMinInput = document.getElementById('inputStokMinimum');
        const stokAwalWrap = document.getElementById('stokAwalWrapper');
        const stokMinWrap = document.getElementById('stokMinWrapper');

        function toggleServiceMode() {
            if (!serviceSwitch) return;
            const isService = serviceSwitch.checked;
            if (stokAwalInput) {
                stokAwalInput.readOnly = isService;
                stokAwalInput.required = !isService;
                if (isService) stokAwalInput.value = 0;
            }
            if (stokMinInput) {
                stokMinInput.readOnly = isService;
                stokMinInput.required = !isService;
                if (isService) stokMinInput.value = 0;
            }
            if (stokAwalWrap) stokAwalWrap.style.opacity = isService ? '0.55' : '1';
            if (stokMinWrap) stokMinWrap.style.opacity = isService ? '0.55' : '1';
        }
        if (serviceSwitch) {
            serviceSwitch.addEventListener('change', toggleServiceMode);
            toggleServiceMode();
        }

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

            // Jalankan lookup barcode otomatis (force = true)
            triggerBarcodeLookup(cleanCode, true);
        }

        // Helper escape HTML
        function escapeHtml(text) {
            if (!text) return '';
            return text.toString()
                .replace(/&/g, "&amp;")
                .replace(/</g, "&lt;")
                .replace(/>/g, "&gt;")
                .replace(/"/g, "&quot;")
                .replace(/'/g, "&#039;");
        }

        let lookupAbortController = null;
        let lastLookedBarcode = '';

        function triggerBarcodeLookup(barcodeVal, force = false) {
            const barcode = (barcodeVal || '').trim();
            const alertBox = document.getElementById('barcodeDetectionAlert');

            if (!barcode || barcode.length < 3) {
                if (alertBox) alertBox.classList.add('d-none');
                return;
            }

            if (!force && barcode === lastLookedBarcode) return;
            lastLookedBarcode = barcode;

            if (alertBox) {
                alertBox.classList.remove('d-none');
                alertBox.className = 'alert alert-info py-2 px-3 small mt-2 d-flex align-items-center gap-2 mb-0 shadow-sm';
                alertBox.innerHTML = `
                    <span class="spinner-border spinner-border-sm text-primary" role="status"></span>
                    <span>Mencari data barcode <strong>${escapeHtml(barcode)}</strong> di katalog master...</span>
                `;
            }

            if (lookupAbortController) {
                lookupAbortController.abort();
            }
            lookupAbortController = new AbortController();

            const lookupUrl = '{{ route("products.lookup-barcode", [], false) }}?barcode=' + encodeURIComponent(barcode);

            fetch(lookupUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: lookupAbortController.signal
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(data => {
                if (!alertBox) return;

                const nameInput = document.querySelector('input[name="nama_barang"]');
                const codeInput = document.querySelector('input[name="kode_barang"]');
                const catSelect = document.querySelector('select[name="category_id"]');

                if (data.success && data.found && data.data) {
                    playBeep();

                    // OTOMATIS: Hanya Nama Barang & Kode Barang yang diisi
                    if (nameInput && data.data.nama_barang) {
                        nameInput.value = data.data.nama_barang;
                        nameInput.classList.add('is-valid');
                        setTimeout(() => nameInput.classList.remove('is-valid'), 2500);
                    }

                    if (codeInput && data.data.kode_barang) {
                        codeInput.value = data.data.kode_barang;
                        codeInput.classList.add('is-valid');
                        setTimeout(() => codeInput.classList.remove('is-valid'), 2500);
                    }

                    if (catSelect && data.data.category_id && !catSelect.value) {
                        catSelect.value = data.data.category_id;
                    }

                    // Sesuai permintaan pengguna: Stok, satuan, harga, dan deskripsi diisi mandiri
                    if (data.is_existing) {
                        alertBox.className = 'alert alert-warning py-2 px-3 small mt-2 d-flex align-items-start gap-2 mb-0 shadow-sm';
                        alertBox.innerHTML = `
                            <i class="fa-solid fa-triangle-exclamation text-warning fs-6 mt-1"></i>
                            <div>
                                <strong>Barcode Sudah Terdaftar di Toko:</strong> ${escapeHtml(data.data.nama_barang)} (${escapeHtml(data.data.kode_barang)}).<br>
                                <span class="text-muted">Nama dan kode telah disesuaikan. Silakan isi stok, satuan, dan harga secara mandiri jika ingin menambah varian.</span>
                            </div>
                        `;
                    } else {
                        alertBox.className = 'alert alert-success py-2 px-3 small mt-2 d-flex align-items-start gap-2 mb-0 shadow-sm';
                        alertBox.innerHTML = `
                            <i class="fa-solid fa-circle-check text-success fs-6 mt-1"></i>
                            <div>
                                <strong>✓ Produk Terdeteksi Otomatis:</strong> ${escapeHtml(data.data.nama_barang)}.<br>
                                <span class="text-success-emphasis fw-semibold">Nama barang & kode barang telah otomatis terisi.</span><br>
                                <span class="text-muted"><i class="fa-solid fa-pen-to-square me-1"></i>Silakan isi <strong>stok awal</strong>, <strong>satuan</strong>, <strong>harga</strong>, dan <strong>deskripsi</strong> secara mandiri.</span>
                            </div>
                        `;
                    }

                    // Arahkan kursor langsung ke Satuan atau Stok agar proses input cepat
                    const satuanSelect = document.querySelector('select[name="satuan"]');
                    if (satuanSelect) {
                        satuanSelect.focus();
                    }
                } else {
                    // Barcode fisik baru terbaca
                    if (codeInput && data.data && data.data.kode_barang) {
                        if (!codeInput.value) codeInput.value = data.data.kode_barang;
                    }

                    alertBox.className = 'alert alert-warning py-2 px-3 small mt-2 d-flex align-items-start gap-2 mb-0 shadow-sm';
                    alertBox.innerHTML = `
                        <i class="fa-solid fa-barcode text-warning fs-5 mt-1"></i>
                        <div>
                            <strong>Barcode Fisik Terbaca: <span class="badge bg-dark font-monospace">${escapeHtml(barcode)}</span></strong><br>
                            <span class="text-dark">Produk ini belum ada di data master. Silakan <strong>ketik Nama Barang</strong> sekali ini saja, lalu isi stok & harga.</span><br>
                            <small class="text-muted"><i class="fa-solid fa-circle-info me-1"></i>Setelah disimpan, sistem toko akan otomatis mengingat barcode ini di kasir selamanya!</small>
                        </div>
                    `;

                    if (nameInput) {
                        nameInput.focus();
                        nameInput.select();
                    }
                }
            })
            .catch(err => {
                if (err.name === 'AbortError') return;
                console.warn('Barcode lookup error:', err);
                if (alertBox) {
                    alertBox.className = 'alert alert-secondary py-2 px-3 small mt-2 d-flex align-items-center gap-2 mb-0 shadow-sm';
                    alertBox.innerHTML = `
                        <i class="fa-solid fa-barcode text-primary fs-6"></i>
                        <span>Barcode <strong>${escapeHtml(barcode)}</strong> berhasil discan. Silakan lengkapi nama barang & data lainnya.</span>
                    `;
                }
            });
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

        // Physical Barcode Scanner Gun & Typing support
        if (barcodeInput) {
            let debounceTimer = null;

            barcodeInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    const val = this.value.trim();
                    if (val) {
                        clearTimeout(debounceTimer);
                        triggerBarcodeLookup(val, true);
                    }
                }
            });

            barcodeInput.addEventListener('input', function () {
                const val = this.value.trim();
                clearTimeout(debounceTimer);
                if (val.length >= 8) {
                    debounceTimer = setTimeout(() => {
                        triggerBarcodeLookup(val, false);
                    }, 500);
                } else if (val.length === 0) {
                    lastLookedBarcode = '';
                    const alertBox = document.getElementById('barcodeDetectionAlert');
                    if (alertBox) alertBox.classList.add('d-none');
                }
            });

            barcodeInput.addEventListener('change', function () {
                const val = this.value.trim();
                if (val) {
                    clearTimeout(debounceTimer);
                    triggerBarcodeLookup(val, true);
                }
            });
        }
    });
</script>
@endsection

