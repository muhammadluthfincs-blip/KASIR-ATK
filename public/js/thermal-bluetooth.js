/**
 * Helper Cetak Struk ESC/POS via Web Bluetooth API (58mm / 80mm)
 * Kompatibel dengan printer thermal standar (RPP02, EPPOS, Panda, Zjiang, Gprinter, dll.)
 */
window.ThermalBluetoothPrinter = (function () {
    let cachedDevice = null;
    let cachedCharacteristic = null;

    const COMMON_SERVICES = [
        '000018f0-0000-1000-8000-00805f9b34fb',
        '0000ff00-0000-1000-8000-00805f9b34fb',
        'e7810a71-73ae-499d-8c15-faa9aef0c3f2',
        '49535343-fe7d-4ae5-8fa9-9fafd205e455',
        '0000fee7-0000-1000-8000-00805f9b34fb',
    ];

    function isSupported() {
        return typeof navigator !== 'undefined' && !!navigator.bluetooth;
    }

    async function connectAndGetCharacteristic() {
        if (!isSupported()) {
            throw new Error(
                'Browser ini belum mendukung cetak langsung Web Bluetooth. Gunakan Google Chrome / Edge di Android atau Desktop melalui HTTPS, atau klik "Cetak Struk (Browser)" untuk mencetak lewat driver / aplikasi RawBT.'
            );
        }

        if (cachedDevice && cachedDevice.gatt && cachedDevice.gatt.connected && cachedCharacteristic) {
            return cachedCharacteristic;
        }

        const device = await navigator.bluetooth.requestDevice({
            acceptAllDevices: true,
            optionalServices: COMMON_SERVICES
        });

        cachedDevice = device;
        device.addEventListener('gattserverdisconnected', function () {
            cachedCharacteristic = null;
        });

        const server = await device.gatt.connect();
        const services = await server.getPrimaryServices();

        for (const service of services) {
            try {
                const chars = await service.getCharacteristics();
                for (const char of chars) {
                    if (char.properties.write || char.properties.writeWithoutResponse) {
                        cachedCharacteristic = char;
                        return char;
                    }
                }
            } catch (e) {
                // Coba layanan berikutnya
            }
        }

        throw new Error('Printer Bluetooth terhubung, namun jalur tulis cetak (characteristic) tidak ditemukan.');
    }

    function encodeText(str) {
        // Konversi karakter aman ASCII untuk printer thermal ESC/POS
        const normalized = (str || '').toString()
            .replace(/[“”]/g, '"')
            .replace(/[‘’]/g, "'")
            .replace(/[^\x20-\x7E\n\r]/g, ' ');
        return new TextEncoder().encode(normalized);
    }

    function padLine(left, right, width) {
        const l = (left || '').toString();
        const r = (right || '').toString();
        const space = width - l.length - r.length;
        if (space >= 1) {
            return l + ' '.repeat(space) + r;
        }
        return l.slice(0, Math.max(1, width - r.length - 1)) + ' ' + r;
    }

    function formatRp(num) {
        return 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    }

    function buildReceiptEscPos(payload, paperSize) {
        const width = paperSize === '80mm' ? 48 : 32;
        const dash = '-'.repeat(width) + '\n';
        const chunks = [];

        const pushBytes = (...bytes) => chunks.push(new Uint8Array(bytes));
        const pushText = (text) => chunks.push(encodeText(text));

        // Reset printer
        pushBytes(0x1B, 0x40);
        // Align center + Bold header
        pushBytes(0x1B, 0x61, 0x01);
        pushBytes(0x1B, 0x45, 0x01);
        pushText((payload.store?.nama_toko || 'ATK POS') + '\n');
        pushBytes(0x1B, 0x45, 0x00);
        if (payload.store?.subjudul_toko) pushText(payload.store.subjudul_toko + '\n');
        if (payload.store?.alamat_toko) pushText(payload.store.alamat_toko + '\n');
        if (payload.store?.telepon_toko) pushText('Telp: ' + payload.store.telepon_toko + '\n');

        // Left align meta
        pushBytes(0x1B, 0x61, 0x00);
        pushText(dash);
        pushText(padLine('No:', payload.nomor_transaksi || '-', width) + '\n');
        pushText(padLine('Tgl:', payload.tanggal_label || '-', width) + '\n');
        pushText(padLine('Kasir:', payload.kasir || '-', width) + '\n');
        pushText(padLine('Bayar:', payload.metode_pembayaran || '-', width) + '\n');
        if (payload.pelanggan) {
            pushText(padLine('Plg:', payload.pelanggan, width) + '\n');
        }
        pushText(dash);

        // Items
        (payload.items || []).forEach(item => {
            pushText(item.nama + (item.is_grosir ? ' [Grosir]' : '') + '\n');
            const qtyLine = `${item.jumlah} x ${formatRp(item.harga_satuan)}`;
            pushText(padLine(qtyLine, formatRp(item.subtotal), width) + '\n');
            if (Number(item.diskon_item || 0) > 0) {
                pushText(padLine('  Diskon Item', '-' + formatRp(item.diskon_item), width) + '\n');
            }
        });

        pushText(dash);
        pushText(padLine('Subtotal', formatRp(payload.subtotal), width) + '\n');
        if (Number(payload.diskon || 0) > 0) {
            pushText(padLine('Diskon', '-' + formatRp(payload.diskon), width) + '\n');
        }
        pushBytes(0x1B, 0x45, 0x01);
        pushText(padLine('TOTAL', formatRp(payload.total_bayar), width) + '\n');
        pushBytes(0x1B, 0x45, 0x00);
        pushText(padLine('Bayar', formatRp(payload.nominal_bayar), width) + '\n');
        if (Number(payload.sisa_piutang || 0) > 0) {
            pushText(padLine('Sisa Tempo', formatRp(payload.sisa_piutang), width) + '\n');
        } else {
            pushText(padLine('Kembalian', formatRp(payload.kembalian), width) + '\n');
        }

        // Footer
        pushText(dash);
        pushBytes(0x1B, 0x61, 0x01);
        const footerLines = (payload.store?.footer_struk || 'Terima Kasih Atas Kunjungan Anda').split('\n');
        footerLines.forEach(line => {
            if (line.trim()) pushText(line.trim() + '\n');
        });
        pushText('\n\n\n');
        // Partial cut command (ignored safely if printer has no autocutter)
        pushBytes(0x1D, 0x56, 0x42, 0x00);

        const totalLength = chunks.reduce((sum, arr) => sum + arr.length, 0);
        const combined = new Uint8Array(totalLength);
        let offset = 0;
        for (const chunk of chunks) {
            combined.set(chunk, offset);
            offset += chunk.length;
        }
        return combined;
    }

    async function printBytes(bytes) {
        const char = await connectAndGetCharacteristic();
        const MTU = 100;
        for (let i = 0; i < bytes.length; i += MTU) {
            const slice = bytes.slice(i, i + MTU);
            if (char.properties.writeWithoutResponse) {
                await char.writeValueWithoutResponse(slice);
            } else {
                await char.writeValue(slice);
            }
            await new Promise(resolve => setTimeout(resolve, 25));
        }
    }

    return {
        isSupported,
        async printReceipt(payload, paperSize = '58mm') {
            const data = buildReceiptEscPos(payload, paperSize);
            await printBytes(data);
        },
        async testPrint(storeSetting) {
            await this.printReceipt({
                store: storeSetting,
                nomor_transaksi: 'TEST-PRINT-001',
                tanggal_label: new Date().toLocaleString('id-ID'),
                kasir: 'Uji Printer',
                metode_pembayaran: 'Tunai',
                items: [
                    { nama: 'Buku Tulis SiDU 38 Lbr', jumlah: 2, harga_satuan: 35000, subtotal: 70000, is_grosir: false }
                ],
                subtotal: 70000,
                diskon: 0,
                total_bayar: 70000,
                nominal_bayar: 100000,
                kembalian: 30000,
                sisa_piutang: 0
            }, storeSetting?.ukuran_kertas || '58mm');
        }
    };
})();
