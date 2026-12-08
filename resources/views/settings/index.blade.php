@extends('layouts.app')

@section('title', 'Pengaturan Toko & Printer')
@section('page_title', 'Pengaturan Toko & Printer Thermal')
@section('page_subtitle', 'Sesuaikan identitas toko pada struk serta konfigurasi kertas printer 58mm / 80mm')

@section('content')
<div class="row g-3">
    <!-- Form Pengaturan -->
    <div class="col-lg-7 col-12">
        <div class="card border-0 shadow-sm" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
            <div class="card-header bg-white py-3">
                <span class="fw-bold text-dark"><i class="fa-solid fa-store text-primary me-2"></i>Identitas Toko & Konfigurasi Cetak</span>
            </div>
            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-3 p-sm-4">
                    <div class="row g-3">
                        <div class="col-md-6 col-12">
                            <label for="nama_toko" class="form-label fw-semibold small">Nama Toko <span class="text-danger">*</span></label>
                            <input type="text" id="nama_toko" name="nama_toko" class="form-control @error('nama_toko') is-invalid @enderror" value="{{ old('nama_toko', $setting->nama_toko) }}" required oninput="updateLiveReceiptPreview()">
                            @error('nama_toko') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="telepon_toko" class="form-label fw-semibold small">Nomor Telepon / WhatsApp</label>
                            <input type="text" id="telepon_toko" name="telepon_toko" class="form-control @error('telepon_toko') is-invalid @enderror" value="{{ old('telepon_toko', $setting->telepon_toko) }}" placeholder="Contoh: 0812-3456-7890" oninput="updateLiveReceiptPreview()">
                        </div>

                        <div class="col-12">
                            <label for="subjudul_toko" class="form-label fw-semibold small">Subjudul / Slogan Toko</label>
                            <input type="text" id="subjudul_toko" name="subjudul_toko" class="form-control @error('subjudul_toko') is-invalid @enderror" value="{{ old('subjudul_toko', $setting->subjudul_toko) }}" placeholder="Contoh: Toko Alat Tulis Kantor & Fotocopy" oninput="updateLiveReceiptPreview()">
                        </div>

                        <div class="col-12">
                            <label for="alamat_toko" class="form-label fw-semibold small">Alamat Lengkap Toko</label>
                            <input type="text" id="alamat_toko" name="alamat_toko" class="form-control @error('alamat_toko') is-invalid @enderror" value="{{ old('alamat_toko', $setting->alamat_toko) }}" oninput="updateLiveReceiptPreview()">
                        </div>

                        <div class="col-12">
                            <label for="footer_struk" class="form-label fw-semibold small">Catatan Kaki Struk (Footer)</label>
                            <textarea id="footer_struk" name="footer_struk" class="form-control" rows="3" oninput="updateLiveReceiptPreview()" placeholder="Pesan penutup pada bagian bawah struk...">{{ old('footer_struk', $setting->footer_struk) }}</textarea>
                            <small class="text-muted">Gunakan baris baru (Enter) untuk memisahkan kalimat pada struk.</small>
                        </div>

                        <hr class="my-2 text-muted opacity-25">

                        <div class="col-md-6 col-12">
                            <label for="ukuran_kertas" class="form-label fw-semibold small">Ukuran Kertas Printer Thermal <span class="text-danger">*</span></label>
                            <select id="ukuran_kertas" name="ukuran_kertas" class="form-select" onchange="updateLiveReceiptPreview()">
                                <option value="58mm" {{ old('ukuran_kertas', $setting->ukuran_kertas) === '58mm' ? 'selected' : '' }}>Thermal 58mm (Printer Kasir Mini / Bluetooth)</option>
                                <option value="80mm" {{ old('ukuran_kertas', $setting->ukuran_kertas) === '80mm' ? 'selected' : '' }}>Thermal 80mm (Printer Kasir Standar Lebar)</option>
                            </select>
                        </div>

                        <div class="col-md-6 col-12">
                            <label for="printer_bluetooth_name" class="form-label fw-semibold small">Nama Printer Bluetooth (Catatan)</label>
                            <input type="text" id="printer_bluetooth_name" name="printer_bluetooth_name" class="form-control" value="{{ old('printer_bluetooth_name', $setting->printer_bluetooth_name) }}" placeholder="Contoh: RPP02N / EPPOS-58">
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch p-3 bg-light rounded-3 border d-flex align-items-center justify-content-between gap-3">
                                <div class="pe-2">
                                    <label class="form-check-label fw-semibold text-dark d-block" for="auto_print_struk">
                                        Buka Dialog Cetak Otomatis Setelah Checkout
                                    </label>
                                    <small class="text-muted">Jika diaktifkan, halaman cetak struk akan langsung terbuka begitu pembayaran berhasil.</small>
                                </div>
                                <input class="form-check-input ms-0 flex-shrink-0" type="checkbox" role="switch" id="auto_print_struk" name="auto_print_struk" value="1" {{ old('auto_print_struk', $setting->auto_print_struk) ? 'checked' : '' }} style="width: 2.6em; height: 1.35em; cursor: pointer;">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light p-3 d-flex flex-wrap justify-content-between gap-2">
                    <button type="button" class="btn btn-sm btn-outline-primary d-flex align-items-center gap-2" onclick="runBluetoothTestPrint()">
                        <i class="fa-brands fa-bluetooth-b"></i>
                        <span>Uji Cetak Printer Bluetooth</span>
                    </button>
                    <button type="submit" class="btn btn-sm btn-primary px-4 d-flex align-items-center gap-2 ms-auto">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Simpan Pengaturan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Preview Struk Langsung -->
    <div class="col-lg-5 col-12">
        <div class="card border-0 shadow-sm h-100" style="border: 1px solid #e2e8f0 !important; border-radius: 12px;">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                <span class="fw-bold text-dark"><i class="fa-solid fa-receipt text-primary me-2"></i>Pratinjau Tampilan Struk</span>
                <span class="badge bg-primary bg-opacity-10 text-primary" id="previewPaperBadge">{{ $setting->ukuran_kertas }}</span>
            </div>
            <div class="card-body bg-light p-3 d-flex flex-column align-items-center justify-content-center">
                <div id="liveReceiptPreview" class="bg-white p-3 shadow-sm w-100" style="max-width: {{ $setting->ukuran_kertas === '80mm' ? '340px' : '265px' }}; font-family: 'Courier New', Courier, monospace; font-size: 12px; border: 1px dashed #94a3b8;">
                    <div class="text-center mb-2">
                        <div class="fw-bold fs-6" id="prevNama">{{ $setting->nama_toko }}</div>
                        <div class="small" id="prevSub">{{ $setting->subjudul_toko }}</div>
                        <div class="small" id="prevAlamat">{{ $setting->alamat_toko }}</div>
                        <div class="small" id="prevTelp">{{ $setting->telepon_toko ? 'Telp: ' . $setting->telepon_toko : '' }}</div>
                    </div>
                    <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>
                    <div class="d-flex justify-content-between small"><span>No:</span><span>TRX-20261208-0001</span></div>
                    <div class="d-flex justify-content-between small"><span>Kasir:</span><span>{{ auth()->user()->name }}</span></div>
                    <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>
                    <div class="fw-bold small">Buku Tulis Sidu 38 Lbr</div>
                    <div class="d-flex justify-content-between small mb-1"><span>2 x Rp 35.000</span><span>Rp 70.000</span></div>
                    <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>
                    <div class="d-flex justify-content-between fw-bold"><span>TOTAL</span><span>Rp 70.000</span></div>
                    <div class="d-flex justify-content-between small"><span>Bayar (Tunai)</span><span>Rp 100.000</span></div>
                    <div class="d-flex justify-content-between small"><span>Kembalian</span><span>Rp 30.000</span></div>
                    <div style="border-top: 1px dashed #000; margin: 6px 0;"></div>
                    <div class="text-center small" id="prevFooter" style="white-space: pre-line;">{{ $setting->footer_struk }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="{{ asset('js/thermal-bluetooth.js') }}"></script>
<script>
    function updateLiveReceiptPreview() {
        const nama = document.getElementById('nama_toko').value || 'ATK POS';
        const sub = document.getElementById('subjudul_toko').value || '';
        const alamat = document.getElementById('alamat_toko').value || '';
        const telp = document.getElementById('telepon_toko').value || '';
        const footer = document.getElementById('footer_struk').value || '';
        const kertas = document.getElementById('ukuran_kertas').value || '58mm';

        document.getElementById('prevNama').textContent = nama;
        document.getElementById('prevSub').textContent = sub;
        document.getElementById('prevAlamat').textContent = alamat;
        document.getElementById('prevTelp').textContent = telp ? ('Telp: ' + telp) : '';
        document.getElementById('prevFooter').textContent = footer;
        document.getElementById('previewPaperBadge').textContent = kertas;
        document.getElementById('liveReceiptPreview').style.maxWidth = kertas === '80mm' ? '340px' : '265px';
    }

    async function runBluetoothTestPrint() {
        try {
            await window.ThermalBluetoothPrinter.testPrint({
                nama_toko: document.getElementById('nama_toko').value || 'ATK POS',
                subjudul_toko: document.getElementById('subjudul_toko').value || '',
                alamat_toko: document.getElementById('alamat_toko').value || '',
                telepon_toko: document.getElementById('telepon_toko').value || '',
                footer_struk: document.getElementById('footer_struk').value || '',
                ukuran_kertas: document.getElementById('ukuran_kertas').value || '58mm'
            });
            alert('Berhasil mengirim tes cetak ke printer Bluetooth!');
        } catch (err) {
            alert('Info Printer Bluetooth:\n' + (err.message || err));
        }
    }
</script>
@endsection
