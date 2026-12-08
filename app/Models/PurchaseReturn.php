<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseReturn extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_retur',
        'purchase_id',
        'supplier_id',
        'user_id',
        'tanggal_retur',
        'total_retur',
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

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function details()
    {
        return $this->hasMany(PurchaseReturnDetail::class);
    }
}
