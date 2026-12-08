<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Master Pelanggan / Instansi
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pelanggan')->unique();
            $table->string('nama');
            $table->string('tipe', 30)->default('Umum'); // Umum, Instansi/Sekolah, Reseller
            $table->string('telepon', 30)->nullable();
            $table->text('alamat')->nullable();
            $table->text('catatan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Extend Products: Jasa/Layanan (non-stok) & Harga Grosir
        Schema::table('products', function (Blueprint $table) {
            $table->boolean('is_service')->default(false)->after('is_active');
            $table->integer('min_grosir')->nullable()->after('harga_jual');
            $table->decimal('harga_grosir', 15, 2)->nullable()->after('min_grosir');
        });

        // 3. Extend Sales: Customer & Pembayaran Tempo/Piutang
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE sales MODIFY metode_pembayaran VARCHAR(30) NOT NULL DEFAULT 'Tunai'");
        }

        Schema::table('sales', function (Blueprint $table) {
            $table->foreignId('customer_id')->nullable()->after('user_id')->constrained('customers')->nullOnDelete();
            $table->string('status_pembayaran', 20)->default('Lunas')->after('metode_pembayaran'); // Lunas, Tempo, Dibatalkan
            $table->date('jatuh_tempo')->nullable()->after('status_pembayaran');
            $table->decimal('sisa_piutang', 15, 2)->default(0)->after('jatuh_tempo');
        });

        // 4. Extend Sale Details: Diskon per item & penanda harga grosir
        Schema::table('sale_details', function (Blueprint $table) {
            $table->decimal('diskon_item', 15, 2)->default(0)->after('harga_jual');
            $table->boolean('is_grosir')->default(false)->after('diskon_item');
        });

        // 5. Pembayaran Piutang Pelanggan
        Schema::create('customer_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_id')->constrained('sales')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal_bayar');
            $table->decimal('jumlah_bayar', 15, 2);
            $table->string('metode_pembayaran', 30)->default('Tunai');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });

        // 6. Tahan Keranjang Sementara (Hold Orders)
        Schema::create('held_orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_hold')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();
            $table->string('nama_referensi');
            $table->longText('items_json');
            $table->decimal('diskon', 15, 2)->default(0);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('held_orders');
        Schema::dropIfExists('customer_payments');

        Schema::table('sale_details', function (Blueprint $table) {
            $table->dropColumn(['diskon_item', 'is_grosir']);
        });

        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['customer_id']);
            $table->dropColumn(['customer_id', 'status_pembayaran', 'jatuh_tempo', 'sisa_piutang']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['is_service', 'min_grosir', 'harga_grosir']);
        });

        Schema::dropIfExists('customers');
    }
};
