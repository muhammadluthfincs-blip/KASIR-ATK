@php
    $setting = \App\Models\StoreSetting::current();
    $paperWidth = $setting->ukuran_kertas === '80mm' ? '80mm' : '58mm';
    $containerMax = $setting->ukuran_kertas === '80mm' ? '360px' : '270px';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk - {{ $sale->nomor_transaksi }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=1.1">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}?v=1.1">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v=1.1">
    <style>
        @page {
            size: {{ $paperWidth }} auto;
            margin: 0;
        }
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background: #f1f5f9;
            padding: 16px;
        }
        .receipt-container {
            width: 100%;
            max-width: {{ $containerMax }};
            margin: 0 auto;
            background: #fff;
            padding: 14px;
            border: 1px dashed #94a3b8;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .header {
            text-align: center;
            margin-bottom: 10px;
        }
        .header h3 {
            font-size: 15px;
            font-weight: bold;
            margin-bottom: 2px;
            word-break: break-word;
        }
        .header p {
            font-size: 10px;
            line-height: 1.35;
            word-break: break-word;
        }
        .dashed-line {
            border-top: 1px dashed #000;
            margin: 8px 0;
        }
        .meta-table {
            width: 100%;
            font-size: 11px;
            margin-bottom: 6px;
        }
        .meta-table td {
            padding: 1px 0;
            vertical-align: top;
        }
        .item-table {
            width: 100%;
            font-size: 11px;
            border-collapse: collapse;
        }
        .item-table td {
            padding: 2px 0;
            vertical-align: top;
        }
        .summary-table {
            width: 100%;
            font-size: 11px;
            margin-top: 6px;
        }
        .summary-table td {
            padding: 2px 0;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .bold {
            font-weight: bold;
        }
        .footer {
            text-align: center;
            font-size: 10px;
            margin-top: 10px;
            line-height: 1.4;
            white-space: pre-line;
            word-break: break-word;
        }
        .no-print {
            text-align: center;
            margin: 0 auto 14px;
            max-width: {{ $containerMax }};
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            justify-content: center;
        }
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 5px;
            padding: 8px 12px;
            font-size: 12px;
            font-family: Arial, sans-serif;
            border-radius: 6px;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid #cbd5e1;
            background: #fff;
            color: #1e293b;
            flex: 1 1 auto;
        }
        .btn-primary {
            background: #2563eb;
            color: #fff;
            border-color: #2563eb;
        }
        .btn-bluetooth {
            background: #0f172a;
            color: #fff;
            border-color: #0f172a;
        }
        @media print {
            body {
                background: #fff;
                padding: 0;
                width: {{ $paperWidth }};
            }
            .receipt-container {
                max-width: 100%;
                width: 100%;
                border: none;
                box-shadow: none;
                padding: 3mm 2mm;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <button class="btn btn-primary" onclick="window.print()">Cetak Struk ({{ $setting->ukuran_kertas }})</button>
        <button class="btn btn-bluetooth" onclick="printViaBluetooth()">Cetak Bluetooth</button>
        <button class="btn" onclick="window.close()">Tutup</button>
    </div>

    <div class="receipt-container">
        <div class="header">
            <h3>{{ $setting->nama_toko }}</h3>
            @if($setting->subjudul_toko)
                <p>{{ $setting->subjudul_toko }}</p>
            @endif
            @if($setting->alamat_toko || $setting->telepon_toko)
                <p>{{ $setting->alamat_toko }}{{ ($setting->alamat_toko && $setting->telepon_toko) ? ', ' : '' }}{{ $setting->telepon_toko ? 'Telp: ' . $setting->telepon_toko : '' }}</p>
            @endif
        </div>

        <div class="dashed-line"></div>

        <table class="meta-table">
            <tr>
                <td>No. Transaksi</td>
                <td>: <span class="bold">{{ $sale->nomor_transaksi }}</span></td>
            </tr>
            <tr>
                <td>Tanggal</td>
                <td>: {{ $sale->tanggal_transaksi->format('d/m/Y H:i') }}</td>
            </tr>
            <tr>
                <td>Kasir</td>
                <td>: {{ $sale->user->name ?? 'Kasir' }}</td>
            </tr>
            @if($sale->customer)
            <tr>
                <td>Pelanggan</td>
                <td>: {{ $sale->customer->nama }}</td>
            </tr>
            @endif
            <tr>
                <td>Metode</td>
                <td>: {{ $sale->metode_pembayaran }} ({{ $sale->status_pembayaran ?? 'Lunas' }})</td>
            </tr>
        </table>

        <div class="dashed-line"></div>

        <table class="item-table">
            @foreach($sale->details as $item)
            <tr>
                <td colspan="3" class="bold">
                    {{ $item->product->nama_barang ?? 'Barang' }}
                    @if($item->is_grosir)
                        <span>[Grosir]</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td style="width: 55%;">{{ $item->jumlah }} x Rp {{ number_format($item->harga_jual, 0, ',', '.') }}</td>
                <td style="width: 5%;"></td>
                <td class="text-right bold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($item->diskon_item > 0)
            <tr>
                <td colspan="2" style="padding-left: 8px;">Diskon Item</td>
                <td class="text-right">- Rp {{ number_format($item->diskon_item, 0, ',', '.') }}</td>
            </tr>
            @endif
            @endforeach
        </table>

        <div class="dashed-line"></div>

        <table class="summary-table">
            <tr>
                <td>Subtotal</td>
                <td class="text-right">Rp {{ number_format($sale->subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($sale->diskon > 0)
            <tr>
                <td>Diskon Transaksi</td>
                <td class="text-right">- Rp {{ number_format($sale->diskon, 0, ',', '.') }}</td>
            </tr>
            @endif
            <tr class="bold" style="font-size: 13px;">
                <td>TOTAL</td>
                <td class="text-right">Rp {{ number_format($sale->total_bayar, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Bayar ({{ $sale->metode_pembayaran }})</td>
                <td class="text-right">Rp {{ number_format($sale->nominal_bayar, 0, ',', '.') }}</td>
            </tr>
            @if(($sale->sisa_piutang ?? 0) > 0)
            <tr class="bold">
                <td>Sisa Piutang / Tempo</td>
                <td class="text-right">Rp {{ number_format($sale->sisa_piutang, 0, ',', '.') }}</td>
            </tr>
            @if($sale->jatuh_tempo)
            <tr>
                <td>Jatuh Tempo</td>
                <td class="text-right">{{ $sale->jatuh_tempo->format('d/m/Y') }}</td>
            </tr>
            @endif
            @else
            <tr class="bold">
                <td>Kembalian</td>
                <td class="text-right">Rp {{ number_format($sale->kembalian, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>

        <div class="dashed-line"></div>

        <div class="footer">{{ $setting->footer_struk ?: "TERIMA KASIH ATAS KUNJUNGAN ANDA\nSimpan struk ini sebagai bukti pembayaran yang sah" }}</div>
    </div>

    <script src="{{ asset('js/thermal-bluetooth.js') }}"></script>
    <script>
        async function printViaBluetooth() {
            try {
                const payload = {
                    store: {
                        nama_toko: @json($setting->nama_toko),
                        subjudul_toko: @json($setting->subjudul_toko),
                        alamat_toko: @json($setting->alamat_toko),
                        telepon_toko: @json($setting->telepon_toko),
                        footer_struk: @json($setting->footer_struk),
                    },
                    nomor_transaksi: @json($sale->nomor_transaksi),
                    tanggal_label: @json($sale->tanggal_transaksi->format('d/m/Y H:i')),
                    kasir: @json($sale->user->name ?? 'Kasir'),
                    pelanggan: @json($sale->customer?->nama),
                    metode_pembayaran: @json($sale->metode_pembayaran . ' (' . ($sale->status_pembayaran ?? 'Lunas') . ')'),
                    items: @json($sale->details->map(fn($d) => [
                        'nama' => $d->product->nama_barang ?? 'Barang',
                        'jumlah' => $d->jumlah,
                        'harga_satuan' => (float) $d->harga_jual,
                        'diskon_item' => (float) ($d->diskon_item ?? 0),
                        'subtotal' => (float) $d->subtotal,
                        'is_grosir' => (bool) ($d->is_grosir ?? false),
                    ])),
                    subtotal: {{ (float) $sale->subtotal }},
                    diskon: {{ (float) $sale->diskon }},
                    total_bayar: {{ (float) $sale->total_bayar }},
                    nominal_bayar: {{ (float) $sale->nominal_bayar }},
                    kembalian: {{ (float) $sale->kembalian }},
                    sisa_piutang: {{ (float) ($sale->sisa_piutang ?? 0) }},
                };
                await window.ThermalBluetoothPrinter.printReceipt(payload, @json($setting->ukuran_kertas));
            } catch (e) {
                alert('Info Printer Bluetooth:\n' + (e.message || e));
            }
        }
    </script>
</body>
</html>
