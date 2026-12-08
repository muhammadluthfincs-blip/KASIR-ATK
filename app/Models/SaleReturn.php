<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_retur',
        'sale_id',
        'user_id',
        'tanggal_retur',
        'total_retur',
        'metode_pengembalian',
        'alasan',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_retur' => 'datetime',
            'total_retur' => 'decimal:2',
        ];
    }

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(SaleReturnDetail::class);
    }
}
