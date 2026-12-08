<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Retur Penjualan
        Schema::create('sale_returns', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_retur')->unique();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_retur');
            $table->decimal('total_retur', 15, 2)->default(0);
            $table->string('metode_pengembalian', 30)->default('Tunai'); // Tunai, Potong Piutang, Tukar Barang
            $table->string('alasan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('sale_return_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_return_id')->constrained('sale_returns')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->boolean('kembalikan_stok')->default(true);
            $table->timestamps();
        });

        // 2. Retur Pembelian Supplier
        Schema::create('purchase_returns', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_retur')->unique();
            $table->foreignId('purchase_id')->constrained('purchases')->cascadeOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_retur');
            $table->decimal('total_retur', 15, 2)->default(0);
            $table->string('alasan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('purchase_return_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_return_id')->constrained('purchase_returns')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('jumlah');
            $table->decimal('harga_satuan', 15, 2);
            $table->decimal('subtotal', 15, 2);
            $table->boolean('potong_stok')->default(true);
            $table->timestamps();
        });

        // 3. Extend Purchases: Jatuh Tempo Hutang Supplier
        Schema::table('purchases', function (Blueprint $table) {
            $table->date('jatuh_tempo')->nullable()->after('status_pembayaran');
            $table->decimal('sisa_hutang', 15, 2)->default(0)->after('jatuh_tempo');
        });

        // 4. Buka/Tutup Shift Kasir (Modal Awal & Hitung Fisik Laci)
        Schema::create('cashier_shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal');
            $table->dateTime('waktu_buka');
            $table->dateTime('waktu_tutup')->nullable();
            $table->decimal('modal_awal', 15, 2)->default(0);
            $table->decimal('total_tunai_sistem', 15, 2)->default(0);
            $table->decimal('total_nontunai_sistem', 15, 2)->default(0);
            $table->decimal('uang_fisik_aktual', 15, 2)->nullable();
            $table->decimal('selisih', 15, 2)->default(0);
            $table->string('status', 20)->default('Buka'); // Buka, Tutup
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 5. Stock Opname (Penghitungan Stok Fisik)
        Schema::create('stock_opnames', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_opname')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->string('status', 20)->default('Selesai');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        Schema::create('stock_opname_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_opname_id')->constrained('stock_opnames')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->integer('stok_sistem');
            $table->integer('stok_fisik');
            $table->integer('selisih'); // stok_fisik - stok_sistem
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });

        // 6. Biaya Operasional Toko (Untuk Laba Bersih)
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string('kode_biaya')->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal');
            $table->string('kategori', 60);
            $table->string('keterangan');
            $table->decimal('nominal', 15, 2);
            $table->string('metode_pembayaran', 30)->default('Tunai');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('stock_opname_details');
        Schema::dropIfExists('stock_opnames');
        Schema::dropIfExists('cashier_shifts');

        Schema::table('purchases', function (Blueprint $table) {
            $table->dropColumn(['jatuh_tempo', 'sisa_hutang']);
        });

        Schema::dropIfExists('purchase_return_details');
        Schema::dropIfExists('purchase_returns');
        Schema::dropIfExists('sale_return_details');
        Schema::dropIfExists('sale_returns');
    }
};
