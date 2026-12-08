<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_toko',
        'subjudul_toko',
        'alamat_toko',
        'telepon_toko',
        'footer_struk',
        'ukuran_kertas',
        'auto_print_struk',
        'printer_bluetooth_name',
    ];

    protected function casts(): array
    {
        return [
            'auto_print_struk' => 'boolean',
        ];
    }

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'nama_toko' => 'ATK POS',
            'subjudul_toko' => 'Toko Alat Tulis Kantor & Fotocopy',
            'alamat_toko' => 'Jl. Raya Utama No. 88',
            'telepon_toko' => '0812-3456-7890',
            'footer_struk' => "TERIMA KASIH ATAS KUNJUNGAN ANDA!\nBarang yang sudah dibeli tidak dapat ditukar atau dikembalikan.",
            'ukuran_kertas' => '58mm',
            'auto_print_struk' => false,
        ]);
    }
}
