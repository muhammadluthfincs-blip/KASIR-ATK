<?php

namespace App\Services;

class AtkCatalogMaster
{
    /**
     * Master Referensi Katalog ATK Populer di Indonesia
     */
    protected static array $catalog = [
        // --- Sinar Dunia (SiDU) & Buku (Kode Resmi Pabrik EAN-13 & Seeder) ---
        '8991389220030' => [
            'nama_barang' => 'Buku Tulis Sidu 38 Lembar',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Pak',
            'deskripsi_saran' => '1 Pak isi 10 buku tulis ukuran kwarto 38 lembar garis.',
        ],
        '8991389220023' => [
            'nama_barang' => 'Buku Tulis Sidu 38 Lembar Petak / Kotak',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Pak',
            'deskripsi_saran' => '1 Pak isi 10 buku tulis petak matematika 38 lembar.',
        ],
        '8991389220054' => [
            'nama_barang' => 'Buku Tulis Sidu 58 Lembar',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Pak',
            'deskripsi_saran' => '1 Pak isi 10 buku tulis ukuran kwarto 58 lembar.',
        ],
        '8992345000012' => [
            'nama_barang' => 'Buku Tulis Sidu 38 Lembar',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Pak',
            'deskripsi_saran' => '1 Pak isi 10 buku tulis ukuran kwarto 38 lembar.',
        ],
        '8992345000029' => [
            'nama_barang' => 'Buku Tulis Sidu 58 Lembar',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Pak',
            'deskripsi_saran' => '1 Pak isi 10 buku tulis ukuran kwarto 58 lembar.',
        ],
        '8992345000203' => [
            'nama_barang' => 'Buku Gambar Sidu A4',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Buku',
            'deskripsi_saran' => 'Buku gambar ukuran A4 kertas tebal untuk sketsa dan mewarnai.',
        ],
        '8992345000210' => [
            'nama_barang' => 'Buku Kwitansi Sidu Kecil',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Buku',
            'deskripsi_saran' => 'Buku bukti pembayaran kwitansi berulang standar kantor.',
        ],
        '8992345000227' => [
            'nama_barang' => 'Buku Kas Kwarto Sidu 100 Lembar',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Buku',
            'deskripsi_saran' => 'Buku kas bergaris hardcover isi 100 lembar.',
        ],

        // --- Standard & Ballpoint (Resmi Pabrik PT Standardpen & Seeder) ---
        '8992742010019' => [
            'nama_barang' => 'Pulpen Standard AE7 0.5 Black',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Pulpen ballpoint tinta hitam 0.5mm tip lancar dan pekat original Standard AE7.',
        ],
        '8992742010026' => [
            'nama_barang' => 'Pulpen Standard AE7 0.5 Blue',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Pulpen ballpoint tinta biru 0.5mm tip lancar.',
        ],
        '8992742010033' => [
            'nama_barang' => 'Pulpen Standard AE7 0.5 Red',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Pulpen ballpoint tinta merah 0.5mm untuk koreksi.',
        ],
        '8992345000302' => [
            'nama_barang' => 'Pulpen Standard AE7 0.5 Black',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Pulpen tinta hitam ballpoint 0.5mm tip lancar dan pekat.',
        ],
        '8992345000319' => [
            'nama_barang' => 'Pulpen Standard AE7 0.5 Blue',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Pulpen tinta biru ballpoint 0.5mm tip lancar dan pekat.',
        ],
        '8992345000326' => [
            'nama_barang' => 'Pulpen Standard AE7 0.5 Red',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Pulpen tinta merah ballpoint 0.5mm untuk koreksi.',
        ],
        '8992345000333' => [
            'nama_barang' => 'Pulpen Standard Tecno 0.5 Hitam',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pulpen gel hitam lancar anti bocor tip jarum 0.5mm.',
        ],

        // --- Faber-Castell (Resmi PT Faber-Castell & Seeder) ---
        '8991761210208' => [
            'nama_barang' => 'Pensil 2B Faber-Castell Motif Fun School',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pensil grafit 2B Faber-Castell nyaman untuk ujian dan menulis.',
        ],
        '8992345000036' => [
            'nama_barang' => 'Pensil 2B Faber-Castell',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pensil standar ujian komputer 2B original Faber-Castell.',
        ],
        '4005401170002' => [
            'nama_barang' => 'Pensil 2B Castell 9000 Faber-Castell',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pensil grafit kualitas tertinggi untuk gambar dan menulis.',
        ],
        '4005401272201' => [
            'nama_barang' => 'Penghapus Faber-Castell Dust-Free Hitam',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Penghapus pensil hitam bebas debu tidak meninggalkan noda.',
        ],
        '4005401870001' => [
            'nama_barang' => 'Rautan Pensil Faber-Castell 100-LV',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Rautan pensil bermata pisau baja tajam presisi.',
        ],
        '8992741981014' => [
            'nama_barang' => 'Crayon Faber-Castell 12 Warna',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Set',
            'deskripsi_saran' => 'Oil pastel krayon 12 warna cerah tidak mudah patah.',
        ],
        '8992741981021' => [
            'nama_barang' => 'Pensil Warna Faber-Castell Classic 12 Warna',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Set',
            'deskripsi_saran' => 'Pensil warna teknologi SV bonding tidak mudah patah isi 12 warna.',
        ],
        '8992741981038' => [
            'nama_barang' => 'Pensil Warna Faber-Castell Classic 24 Warna',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Set',
            'deskripsi_saran' => 'Pensil warna kualitas tinggi 24 warna cerah dan halus.',
        ],

        // --- Joyko ---
        '8992345000043' => [
            'nama_barang' => 'Penghapus Joyko Hitam 526-B40',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Penghapus pensil debu minimal tidak merusak kertas.',
        ],
        '8992345000050' => [
            'nama_barang' => 'Penggaris Besi 30cm Joyko',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Penggaris baja stainless steel 30 cm anti karat.',
        ],
        '8993988000015' => [
            'nama_barang' => 'Gunting Joyko SC-838',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Gunting serbaguna ukuran sedang mata pisau stainless.',
        ],
        '8993988000022' => [
            'nama_barang' => 'Cutter Joyko L-500 Besar',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Pisau cutter besar 18mm dengan auto lock pengunci kuat.',
        ],
        '8993988000039' => [
            'nama_barang' => 'Isi Cutter Joyko L-150',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Tube',
            'deskripsi_saran' => 'Refill isi pisau cutter besar ukuran 18mm isi 5 bilah.',
        ],
        '8993988000046' => [
            'nama_barang' => 'Cutter Joyko A-300 Kecil',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Pisau cutter kecil 9mm praktis untuk kerajinan tangan.',
        ],
        '8993988000053' => [
            'nama_barang' => 'Highlighter Joyko HL-55 Kuning / Yellow',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Stabilo penanda teks warna kuning terang cepat kering.',
        ],
        '8993988000060' => [
            'nama_barang' => 'Highlighter Joyko HL-55 Hijau / Green',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Stabilo penanda teks warna hijau stabil terang.',
        ],
        '8993988000077' => [
            'nama_barang' => 'Highlighter Joyko HL-55 Merah / Pink',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Stabilo penanda teks warna pink terang.',
        ],
        '8993988000084' => [
            'nama_barang' => 'Highlighter Joyko HL-55 Biru / Blue',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Stabilo penanda teks warna biru muda cerah.',
        ],
        '8993988000107' => [
            'nama_barang' => 'Correction Tape Joyko CT-522',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pita koreksi tipe-x kertas panjang 12 meter lebar 5mm.',
        ],
        '8993988000114' => [
            'nama_barang' => 'Correction Pen Joyko CF-S208 Cair',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Tipe-x cair jarum metal tip cepat kering dan rapat.',
        ],
        '8993988000121' => [
            'nama_barang' => 'Stapler Joyko HD-10',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Alat hekter jilid kertas ukuran No. 10.',
        ],
        '8993988000138' => [
            'nama_barang' => 'Isi Staples Joyko No. 10',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Box',
            'deskripsi_saran' => 'Anak hekter isi staples No. 10 isi 1000 staples.',
        ],
        '8993988000145' => [
            'nama_barang' => 'Paper Clip Joyko No. 3 Trigonal',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Box',
            'deskripsi_saran' => 'Klip penjepit kertas ukuran No. 3 isi 60 pcs.',
        ],
        '8993988000152' => [
            'nama_barang' => 'Binder Clip Joyko No. 107 (19mm)',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Box',
            'deskripsi_saran' => 'Klip jepit dokumen ukuran 19mm isi 12 pcs.',
        ],
        '8993988000169' => [
            'nama_barang' => 'Binder Clip Joyko No. 111 (25mm)',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Box',
            'deskripsi_saran' => 'Klip jepit dokumen ukuran 25mm isi 12 pcs.',
        ],
        '8993988000176' => [
            'nama_barang' => 'Binder Clip Joyko No. 155 (32mm)',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Box',
            'deskripsi_saran' => 'Klip jepit dokumen ukuran 32mm isi 12 pcs.',
        ],
        '8993988000206' => [
            'nama_barang' => 'Lem Kertas Joyko GL-R35 Glue Stick',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Lem stik padat bebas racun untuk kertas dan foto.',
        ],
        '8993988000213' => [
            'nama_barang' => 'Lem Cair Joyko GL-C15',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Lem cair botol 50ml bening daya rekat kuat.',
        ],
        '8993988000220' => [
            'nama_barang' => 'Double Tape Joyko 12mm x 10y',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Roll',
            'deskripsi_saran' => 'Lakban perekat bolak balik lebar 12mm panjang 10 yard.',
        ],
        '8993988000237' => [
            'nama_barang' => 'Double Tape Joyko 24mm x 10y',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Roll',
            'deskripsi_saran' => 'Lakban perekat bolak balik lebar 24mm panjang 10 yard.',
        ],
        '8993988000244' => [
            'nama_barang' => 'Isolasi Bening Joyko 1/2 Inch x 10y',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Roll',
            'deskripsi_saran' => 'Selotip bening kecil serbaguna untuk kantor dan toko.',
        ],

        // --- Snowman ---
        '8992345000074' => [
            'nama_barang' => 'Spidol Boardmarker Snowman BG-12 Hitam',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Spidol whiteboard tinta hitam mudah dihapus tanpa residu.',
        ],
        '8992345000081' => [
            'nama_barang' => 'Spidol Boardmarker Snowman BG-12 Biru',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Spidol whiteboard tinta biru mudah dihapus.',
        ],
        '8992345000098' => [
            'nama_barang' => 'Spidol Boardmarker Snowman BG-12 Merah',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Spidol whiteboard tinta merah terang.',
        ],
        '8992762000018' => [
            'nama_barang' => 'Spidol Permanen Snowman G-12 Hitam',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Spidol marker permanen tahan air pada plastik, kardus, kayu.',
        ],
        '8992762000025' => [
            'nama_barang' => 'Spidol Permanen Snowman G-12 Biru',
            'kategori_keyword' => 'tulis',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Spidol marker permanen biru tahan air.',
        ],
        '8992762000056' => [
            'nama_barang' => 'Drawing Pen Snowman 0.1 Hitam',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pena gambar teknik arsitektur dan sketsa tip 0.1mm tinta pekat.',
        ],
        '8992762000063' => [
            'nama_barang' => 'Drawing Pen Snowman 0.2 Hitam',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pena gambar teknik sketsa tip 0.2mm.',
        ],
        '8992762000070' => [
            'nama_barang' => 'Drawing Pen Snowman 0.3 Hitam',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pena gambar teknik sketsa tip 0.3mm.',
        ],
        '8992762000087' => [
            'nama_barang' => 'Drawing Pen Snowman 0.5 Hitam',
            'kategori_keyword' => 'gambar',
            'satuan_saran' => 'Pcs',
            'deskripsi_saran' => 'Pena gambar teknik sketsa tip 0.5mm.',
        ],

        // --- Max (Stapler) ---
        '4902870000014' => [
            'nama_barang' => 'Stapler Max HD-10 Original',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Stapler Jepang Max HD-10 awet tahan banting kapasitas 20 lembar.',
        ],
        '4902870000021' => [
            'nama_barang' => 'Isi Staples Max No. 10-1M',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Box',
            'deskripsi_saran' => 'Isi staples Max No. 10 baja kuat isi 1000 staples.',
        ],

        // --- Kertas HVS & PaperOne ---
        '8992345000067' => [
            'nama_barang' => 'Kertas HVS PaperOne A4 75gsm',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Rim',
            'deskripsi_saran' => '1 Rim isi 500 lembar kertas HVS putih bersih teknologi ProDigi.',
        ],
        '8993077000010' => [
            'nama_barang' => 'Kertas HVS PaperOne A4 80gsm',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Rim',
            'deskripsi_saran' => '1 Rim isi 500 lembar kertas premium 80gsm anti tembus.',
        ],
        '8993077000027' => [
            'nama_barang' => 'Kertas HVS PaperOne F4 75gsm',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Rim',
            'deskripsi_saran' => 'Kertas HVS ukuran Folio / F4 75gsm 1 rim 500 lembar.',
        ],
        '8993077000034' => [
            'nama_barang' => 'Kertas HVS PaperOne F4 80gsm',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Rim',
            'deskripsi_saran' => 'Kertas HVS ukuran Folio / F4 80gsm 1 rim 500 lembar.',
        ],
        '8993077000041' => [
            'nama_barang' => 'Kertas HVS Sinar Dunia (SiDU) A4 75gsm',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Rim',
            'deskripsi_saran' => 'Kertas HVS A4 75 gram isi 500 lembar kualitas terpercaya.',
        ],
        '8993077000058' => [
            'nama_barang' => 'Kertas HVS Sinar Dunia (SiDU) F4 75gsm',
            'kategori_keyword' => 'kertas',
            'satuan_saran' => 'Rim',
            'deskripsi_saran' => 'Kertas HVS F4 75 gram isi 500 lembar.',
        ],

        // --- Lakban Nachi & Daimaru ---
        '8992345000166' => [
            'nama_barang' => 'Lakban Bening Nachi Tape 2 Inch x 72 Yard',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Roll',
            'deskripsi_saran' => 'Lakban packing bening tebal 45 micron daya rekat ekstra.',
        ],
        '8992345000173' => [
            'nama_barang' => 'Lakban Coklat Nachi Tape 2 Inch x 72 Yard',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Roll',
            'deskripsi_saran' => 'Lakban packing coklat untuk kemasan kardus.',
        ],
        '8992345000180' => [
            'nama_barang' => 'Lakban Hitam Kain Daimaru 1.5 Inch x 12m',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Roll',
            'deskripsi_saran' => 'Cloth tape lakban kain hitam kuat untuk jilid buku dan kabel.',
        ],
        '8992345000197' => [
            'nama_barang' => 'Lakban Hitam Kain Daimaru 2 Inch x 12m',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Roll',
            'deskripsi_saran' => 'Cloth tape lakban kain hitam lebar 2 inch.',
        ],

        // --- Tinta Printer ---
        '8992345000135' => [
            'nama_barang' => 'Tinta Printer Canon GI-790 Black',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol hitam original untuk Canon G1000 G2000 G3000 G4000.',
        ],
        '8992345000142' => [
            'nama_barang' => 'Tinta Printer Canon GI-790 Cyan',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol biru original Canon GI-790.',
        ],
        '8992345000159' => [
            'nama_barang' => 'Tinta Printer Canon GI-790 Magenta',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol merah original Canon GI-790.',
        ],
        '8992345000160' => [
            'nama_barang' => 'Tinta Printer Canon GI-790 Yellow',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol kuning original Canon GI-790.',
        ],
        '4960999000018' => [
            'nama_barang' => 'Tinta Printer Epson 003 Black Original',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol hitam untuk Epson L3110 L3150 L1110 L5190 L3210.',
        ],
        '4960999000025' => [
            'nama_barang' => 'Tinta Printer Epson 003 Cyan Original',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol biru untuk Epson seri L.',
        ],
        '4960999000032' => [
            'nama_barang' => 'Tinta Printer Epson 003 Magenta Original',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol merah untuk Epson seri L.',
        ],
        '4960999000049' => [
            'nama_barang' => 'Tinta Printer Epson 003 Yellow Original',
            'kategori_keyword' => 'kantor',
            'satuan_saran' => 'Botol',
            'deskripsi_saran' => 'Tinta botol kuning untuk Epson seri L.',
        ],

        // --- Map & Arsip ---
        '8998888000012' => [
            'nama_barang' => 'Map Snelhefter Kertas Biola Folio',
            'kategori_keyword' => 'arsip',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Stopmap kertas dengan acco penjepit dokumen ukuran folio.',
        ],
        '8998888000029' => [
            'nama_barang' => 'Map Plastik L Folder A4 Bening',
            'kategori_keyword' => 'arsip',
            'satuan_saran' => 'Lusin',
            'deskripsi_saran' => 'Map plastik transparan bening bentuk L ukuran A4.',
        ],
        '8998888000036' => [
            'nama_barang' => 'Map Dokumen Zipper Bag Folio Resleting',
            'kategori_keyword' => 'arsip',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Tas map plastik tebal jaring dengan resleting kuat.',
        ],
        '8998888000043' => [
            'nama_barang' => 'Ordner Bantex Folio 7cm 1450 Hitam',
            'kategori_keyword' => 'arsip',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Ordner map arsip karton tebal punggung 7cm ukuran folio.',
        ],
        '8998888000050' => [
            'nama_barang' => 'Ordner Bantex Folio 7cm 1450 Biru',
            'kategori_keyword' => 'arsip',
            'satuan_saran' => 'Buah',
            'deskripsi_saran' => 'Ordner map arsip warna biru punggung 7cm.',
        ],
    ];

    /**
     * Cari produk master berdasarkan barcode.
     */
    public static function findByBarcode(string $barcode): ?array
    {
        $clean = trim($barcode);
        return self::$catalog[$clean] ?? null;
    }

    /**
     * Dapatkan semua item master katalog.
     */
    public static function all(): array
    {
        return self::$catalog;
    }
}
