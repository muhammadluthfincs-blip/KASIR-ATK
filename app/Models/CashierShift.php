<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashierShift extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tanggal',
        'waktu_buka',
        'waktu_tutup',
        'modal_awal',
        'total_tunai_sistem',
        'total_nontunai_sistem',
        'uang_fisik_aktual',
        'selisih',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'waktu_buka' => 'datetime',
            'waktu_tutup' => 'datetime',
            'modal_awal' => 'decimal:2',
            'total_tunai_sistem' => 'decimal:2',
            'total_nontunai_sistem' => 'decimal:2',
            'uang_fisik_aktual' => 'decimal:2',
            'selisih' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
