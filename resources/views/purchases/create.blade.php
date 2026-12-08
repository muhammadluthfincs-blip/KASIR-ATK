@extends('layouts.app')

@section('title', 'Catat Pembelian Barang')
@section('page_title', 'Catat Pembelian Barang Masuk')
@section('page_subtitle', 'Stok barang akan bertambah secara otomatis setelah transaksi disimpan')

@section('content')
<form action="{{ route('purchases.store') }}" method="POST" id="purchaseForm">
    @csrf
    <div class="row g-4">
        <!-- Informasi Transaksi -->
        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-light">
                    <span class="fw-bold"><i class="fa-solid fa-file-invoice text-primary me-2"></i>Data Transaksi</span>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Nomor Pembelian (PO)</label>
                        <input type="text" class="form-control font-monospace bg-light" value="{{ $nextPoNumber }}" readonly>
                        <small class="text-muted">Nomor PO digenerate otomatis.</small>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Tanggal Pembelian <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal_pembelian" class="form-control @error('tanggal_pembelian') is-invalid @enderror" value="{{ old('tanggal_pembelian', date('Y-m-d')) }}" required>
                        @error('tanggal_pembelian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Supplier Penyedia <span class="text-danger">*</span></label>
                        <select name="supplier_id" class="form-select @error('supplier_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Supplier --</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ old('supplier_id') == $sup->id ? 'selected' : '' }}>
                                    {{ $sup->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('supplier_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Metode Pembayaran <span class="text-danger">*</span></label>
                        <select name="metode_pembayaran" class="form-select" required>
                            <option value="Tunai" {{ old('metode_pembayaran') == 'Tunai' ? 'selected' : '' }}>Tunai (Cash)</option>
                            <option value="Transfer Bank" {{ old('metode_pembayaran') == 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                            <option value="Tempo" {{ old('metode_pembayaran') == 'Tempo' ? 'selected' : '' }}>Tempo (Kredit/Utang)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Status Pembayaran <span class="text-danger">*</span></label>
                        <select name="status_pembayaran" id="poStatusSelect" class="form-select" required>
                            <option value="Lunas" {{ old('status_pembayaran') == 'Lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="Belum Lunas" {{ old('status_pembayaran') == 'Belum Lunas' ? 'selected' : '' }}>Belum Lunas (Hutang Tempo)</option>
                        </select>
                    </div>

                    <div class="mb-3" id="poDueDateGroup" style="display: none;">
                        <label class="form-label fw-semibold small">Jatuh Tempo Pembayaran</label>
                        <input type="date" name="jatuh_tempo" class="form-control" value="{{ old('jatuh_tempo', date('Y-m-d', strtotime('+14 days'))) }}">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Catatan / No. Faktur Supplier</label>
                        <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan atau no invoice asli dari supplier...">{{ old('catatan') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Total Card -->
            <div class="card bg-primary text-white shadow-sm">
                <div class="card-body p-4">
                    <span class="small text-white-50 text-uppercase fw-semibold d-block">Total Pembelian</span>
                    <h2 class="fw-bold mb-0" id="grandTotalDisplay">Rp 0</h2>
                    <small class="text-white-50 mt-1 d-block"><span id="totalItemsCount">0</span> jenis barang dipilih</small>
                </div>
            </div>
        </div>

        <!-- Detail Barang Masuk -->
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2 bg-light">
                    <span class="fw-bold"><i class="fa-solid fa-boxes-packing text-primary me-2"></i>Daftar Barang yang Dibeli</span>
                    <button type="button" class="btn btn-sm btn-success" id="addRowBtn">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Baris Manual
                    </button>
                </div>

                <!-- Input Scan Barcode & Tombol Kamera untuk Restock Cepat -->
                <div class="p-3 bg-white border-bottom">
                    <div class="row g-2 align-items-center">
                        <div class="col-sm-8 col-12">
                            <div class="input-group">
                                <span class="input-group-text bg-light text-primary"><i class="fa-solid fa-barcode fs-5"></i></span>
                                <input type="text" id="barcodeScanInput" class="form-control font-monospace" placeholder="Scan barcode kemasan fisik / alat scanner tembak..." autocomplete="off">
                                <button type="button" class="btn btn-outline-secondary" id="clearScanInputBtn" title="Bersihkan">
                                    <i class="fa-solid fa-xmark"></i>
                                </button>
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                                <i class="fa-solid fa-circle-info text-primary me-1"></i>Arahkan scanner tembak ke sini, atau klik tombol kamera di sebelah kanan.
                            </small>
                        </div>
                        <div class="col-sm-4 col-12">
                            <button type="button" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2 shadow-sm py-2" id="btnOpenPurchaseScanner" title="Scan Barcode via Kamera HP/Webcam">
                                <i class="fa-solid fa-camera fs-5"></i>
                                <span class="fw-semibold">Scan Kamera HP</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-bordered align-middle mb-0" id="itemsTable">
                            <thead class="table-light">
                                <tr>
                                    <th style="min-width: 250px;">Pilih Produk ATK</th>
                                    <th style="width: 120px;" class="text-center">Jumlah (Qty)</th>
                                    <th style="width: 160px;" class="text-end">Harga Beli (Rp)</th>
                                    <th style="width: 160px;" class="text-end">Subtotal (Rp)</th>
                                    <th style="width: 50px;" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="itemsBody">
                                <!-- Dynamic rows inserted by Javascript -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-light p-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <a href="{{ route('purchases.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-arrow-left me-1"></i> Batal
                    </a>
                    <button type="submit" class="btn btn-sm btn-primary px-4 py-2" id="submitBtn">
                        <i class="fa-solid fa-check-circle me-1"></i> Simpan Transaksi Pembelian
                    </button>
                </div>
            </div>
        </div>
    </div>
</form>

<!-- Modal Camera Scanner untuk Barang Masuk -->
<div class="modal fade" id="purchaseScannerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-dark text-white py-2 px-3">
                <h6 class="modal-title fs-6 d-flex align-items-center gap-2">
                    <i class="fa-solid fa-camera text-primary"></i>
                    <span>Scan Barcode Kemasan Barang Masuk</span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="btnClosePurchaseScanner"></button>
            </div>
            <div class="modal-body p-0 text-center bg-black position-relative" style="min-height: 280px;">
                <div id="purchaseCameraViewport" style="width: 100%;"></div>
                <div class="position-absolute top-50 start-50 translate-middle" style="width: 250px; height: 140px; border: 2px dashed #3b82f6; border-radius: 12px; box-shadow: 0 0 0 9999px rgba(0,0,0,0.45); z-index: 10; pointer-events: none;">
                    <div style="position: absolute; top: 50%; left: 0; right: 0; height: 2px; background: rgba(239, 68, 68, 0.9); box-shadow: 0 0 8px #ef4444;"></div>
                </div>
            </div>
            <div class="modal-footer bg-light py-2 px-3 border-top d-flex justify-content-between align-items-center">
                <small class="text-muted"><i class="fa-solid fa-info-circle me-1"></i>Arahkan kamera ke barcode kemasan barang supplier</small>
                <button type="button" class="btn btn-sm btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Products dataset for select options & barcode search
    const availableProducts = {!! json_encode($products) !!};

    let rowIndex = 0;
    let purchaseQrScanner = null;
    let purchaseModalInstance = null;

    // Web Audio Beep Synthesizer
    function playBeepSound() {
        try {
            const AudioContext = window.AudioContext || window.webkitAudioContext;
            if (!AudioContext) return;
            const audioCtx = new AudioContext();
            const osc = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            osc.type = 'sine';
            osc.frequency.setValueAtTime(1760, audioCtx.currentTime);
            gain.gain.setValueAtTime(0.25, audioCtx.currentTime);
            gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.12);
            osc.connect(gain);
            gain.connect(audioCtx.destination);
            osc.start();
            osc.stop(audioCtx.currentTime + 0.12);
        } catch (e) {
            console.log("Audio beep unavailable:", e);
        }
    }

    function showScanFeedback(text, isSuccess = true) {
        const toast = document.createElement('div');
        toast.className = `alert ${isSuccess ? 'alert-success' : 'alert-danger'} position-fixed top-0 start-50 translate-middle-x mt-3 shadow-lg z-3`;
        toast.style.zIndex = '99999';
        toast.innerHTML = `<i class="fa-solid ${isSuccess ? 'fa-circle-check text-success' : 'fa-circle-xmark text-danger'} me-2"></i><strong>${text}</strong>`;
        document.body.appendChild(toast);
        setTimeout(() => toast.remove(), 2500);
    }

    function processBarcodeScan(barcodeStr) {
        if (!barcodeStr) return;
        const query = barcodeStr.trim().toLowerCase();
        const match = availableProducts.find(p =>
            (p.barcode && p.barcode.toLowerCase() === query) ||
            (p.kode_barang && p.kode_barang.toLowerCase() === query)
        );

        if (match) {
            playBeepSound();

            // Check if item is already present in an existing row
            let existingRow = null;
            document.querySelectorAll('#itemsBody tr').forEach(tr => {
                const select = tr.querySelector('.product-select');
                if (select && parseInt(select.value) === match.id) {
                    existingRow = tr;
                }
            });

            if (existingRow) {
                const qtyInput = existingRow.querySelector('.qty-input');
                const currentQty = parseInt(qtyInput.value) || 0;
                qtyInput.value = currentQty + 1;
                const rId = existingRow.id.replace('row-', '');
                calcSubtotal(rId);
            } else {
                // Check if the current first row is empty / unselected
                let emptyRow = null;
                document.querySelectorAll('#itemsBody tr').forEach(tr => {
                    const select = tr.querySelector('.product-select');
                    if (select && (!select.value || select.value === '')) {
                        emptyRow = tr;
                    }
                });

                let targetIndex;
                if (emptyRow) {
                    targetIndex = emptyRow.id.replace('row-', '');
                } else {
                    addRow();
                    targetIndex = rowIndex - 1;
                }

                const targetRow = document.getElementById(`row-${targetIndex}`);
                const select = targetRow.querySelector('.product-select');
                select.value = match.id;
                onProductChange(targetIndex);
            }

            showScanFeedback(`Barang terdeteksi: ${match.nama_barang}`);
        } else {
            showScanFeedback(`Barcode '${barcodeStr}' tidak ditemukan dalam katalog barang!`, false);
        }
    }

    function initPurchaseCameraModal() {
        if (!purchaseModalInstance) {
            const modalEl = document.getElementById('purchaseScannerModal');
            purchaseModalInstance = new bootstrap.Modal(modalEl);
            modalEl.addEventListener('hidden.bs.modal', function () {
                stopPurchaseCamera();
            });
        }
    }

    function startPurchaseCamera() {
        initPurchaseCameraModal();
        purchaseModalInstance.show();

        if (typeof Html5Qrcode === 'undefined') {
            alert("Library pemindai kamera belum selesai dimuat. Harap periksa koneksi internet Anda.");
            return;
        }

        if (!purchaseQrScanner) {
            purchaseQrScanner = new Html5Qrcode("purchaseCameraViewport");
        }

        const config = {
            fps: 15,
            qrbox: { width: 250, height: 140 },
            aspectRatio: 1.333334
        };

        purchaseQrScanner.start(
            { facingMode: "environment" },
            config,
            (decodedText) => {
                stopPurchaseCamera();
                purchaseModalInstance.hide();
                processBarcodeScan(decodedText);
            },
            () => {}
        ).catch(err => {
            console.error("Camera error:", err);
            purchaseQrScanner.start(
                {},
                config,
                (decodedText) => {
                    stopPurchaseCamera();
                    purchaseModalInstance.hide();
                    processBarcodeScan(decodedText);
                },
                () => {}
            ).catch(e => {
                alert("Gagal mengakses kamera perangkat: " + (e.message || e));
            });
        });
    }

    function stopPurchaseCamera() {
        if (purchaseQrScanner && purchaseQrScanner.isScanning) {
            purchaseQrScanner.stop().catch(err => console.log(err));
        }
    }

    function createProductOptions() {
        let options = '<option value="">-- Pilih Barang ATK --</option>';
        availableProducts.forEach(p => {
            options += `<option value="${p.id}" data-harga="${p.harga_beli}" data-stok="${p.stok}" data-satuan="${p.satuan}">
                ${p.nama_barang} (${p.kode_barang}) - Stok: ${p.stok} ${p.satuan}
            </option>`;
        });
        return options;
    }

    function addRow() {
        const tbody = document.getElementById('itemsBody');
        const tr = document.createElement('tr');
        tr.id = `row-${rowIndex}`;
        tr.innerHTML = `
            <td>
                <select name="items[${rowIndex}][product_id]" class="form-select form-select-sm product-select" required onchange="onProductChange(${rowIndex})">
                    ${createProductOptions()}
                </select>
            </td>
            <td>
                <div class="input-group input-group-sm">
                    <input type="number" name="items[${rowIndex}][jumlah]" class="form-control text-center qty-input" value="1" min="1" required oninput="calcSubtotal(${rowIndex})">
                    <span class="input-group-text satuan-badge bg-light" style="font-size: 0.75rem;">Satuan</span>
                </div>
            </td>
            <td>
                <input type="number" name="items[${rowIndex}][harga_beli]" class="form-control form-control-sm text-end price-input" value="0" min="0" step="100" required oninput="calcSubtotal(${rowIndex})">
            </td>
            <td class="text-end fw-bold text-dark subtotal-cell">
                Rp 0
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger border-0" onclick="removeRow(${rowIndex})">
                    <i class="fa-solid fa-trash-can"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
        rowIndex++;
        updateTotals();
    }

    function onProductChange(index) {
        const row = document.getElementById(`row-${index}`);
        const select = row.querySelector('.product-select');
        const selectedOption = select.options[select.selectedIndex];
        const priceInput = row.querySelector('.price-input');
        const satuanBadge = row.querySelector('.satuan-badge');

        if (selectedOption && selectedOption.value) {
            const harga = selectedOption.getAttribute('data-harga');
            const satuan = selectedOption.getAttribute('data-satuan');
            priceInput.value = harga;
            satuanBadge.innerText = satuan;
        } else {
            priceInput.value = 0;
            satuanBadge.innerText = 'Satuan';
        }

        calcSubtotal(index);
    }

    function calcSubtotal(index) {
        const row = document.getElementById(`row-${index}`);
        if (!row) return;

        const qty = parseFloat(row.querySelector('.qty-input').value) || 0;
        const price = parseFloat(row.querySelector('.price-input').value) || 0;
        const subtotal = qty * price;

        row.querySelector('.subtotal-cell').innerText = 'Rp ' + Number(subtotal).toLocaleString('id-ID');
        updateTotals();
    }

    function removeRow(index) {
        const row = document.getElementById(`row-${index}`);
        if (row) {
            row.remove();
            updateTotals();
        }
    }

    function updateTotals() {
        const rows = document.querySelectorAll('#itemsBody tr');
        let grandTotal = 0;
        let count = 0;

        rows.forEach(r => {
            const qty = parseFloat(r.querySelector('.qty-input')?.value) || 0;
            const price = parseFloat(r.querySelector('.price-input')?.value) || 0;
            grandTotal += (qty * price);
            count++;
        });

        document.getElementById('grandTotalDisplay').innerText = 'Rp ' + Number(grandTotal).toLocaleString('id-ID');
        document.getElementById('totalItemsCount').innerText = count;
    }

    document.getElementById('addRowBtn').addEventListener('click', addRow);

    // Barcode scanner input handlers
    const scanInput = document.getElementById('barcodeScanInput');
    if (scanInput) {
        scanInput.addEventListener('keydown', function (e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                const val = this.value.trim();
                if (val) {
                    processBarcodeScan(val);
                    this.value = '';
                }
            }
        });
    }

    const clearBtn = document.getElementById('clearScanInputBtn');
    if (clearBtn && scanInput) {
        clearBtn.addEventListener('click', function () {
            scanInput.value = '';
            scanInput.focus();
        });
    }

    const openScannerBtn = document.getElementById('btnOpenPurchaseScanner');
    if (openScannerBtn) {
        openScannerBtn.addEventListener('click', startPurchaseCamera);
    }

    // Initial first row
    document.addEventListener('DOMContentLoaded', function () {
        addRow();
        const poStatusSelect = document.getElementById('poStatusSelect');
        const poDueDateGroup = document.getElementById('poDueDateGroup');
        if (poStatusSelect && poDueDateGroup) {
            const toggleDue = () => {
                poDueDateGroup.style.display = poStatusSelect.value === 'Belum Lunas' ? 'block' : 'none';
            };
            poStatusSelect.addEventListener('change', toggleDue);
            toggleDue();
        }
    });

    // Form submit validation
    document.getElementById('purchaseForm').addEventListener('submit', function (e) {
        const rows = document.querySelectorAll('#itemsBody tr');
        if (rows.length === 0) {
            e.preventDefault();
            alert('Minimal tambahkan 1 barang pembelian!');
            return false;
        }
    });
</script>
@endsection

