<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeldOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_hold',
        'user_id',
        'customer_id',
        'nama_referensi',
        'items_json',
        'diskon',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'items_json' => 'array',
            'diskon' => 'decimal:2',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }
}
