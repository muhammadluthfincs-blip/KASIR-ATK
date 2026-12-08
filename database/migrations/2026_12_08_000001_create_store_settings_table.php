<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko')->default('ATK POS');
            $table->string('subjudul_toko')->default('Toko Alat Tulis Kantor & Fotocopy');
            $table->string('alamat_toko')->default('Jl. Raya Utama No. 88');
            $table->string('telepon_toko')->default('0812-3456-7890');
            $table->text('footer_struk')->nullable();
            $table->string('ukuran_kertas', 10)->default('58mm'); // 58mm | 80mm
            $table->boolean('auto_print_struk')->default(false);
            $table->string('printer_bluetooth_name')->nullable();
            $table->timestamps();
        });

        DB::table('store_settings')->insert([
            'nama_toko' => 'ATK POS',
            'subjudul_toko' => 'Toko Alat Tulis Kantor & Fotocopy',
            'alamat_toko' => 'Jl. Raya Utama No. 88',
            'telepon_toko' => '0812-3456-7890',
            'footer_struk' => "TERIMA KASIH ATAS KUNJUNGAN ANDA!\nBarang yang sudah dibeli tidak dapat ditukar atau dikembalikan.",
            'ukuran_kertas' => '58mm',
            'auto_print_struk' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('store_settings');
    }
};
