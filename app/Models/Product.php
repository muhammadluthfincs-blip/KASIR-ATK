<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'kode_barang',
        'barcode',
        'nama_barang',
        'satuan',
        'harga_beli',
        'harga_jual',
        'min_grosir',
        'harga_grosir',
        'stok',
        'stok_minimum',
        'deskripsi',
        'image',
        'is_active',
        'is_service',
    ];

    protected $appends = ['variant_badge'];

    protected function casts(): array
    {
        return [
            'harga_beli' => 'decimal:2',
            'harga_jual' => 'decimal:2',
            'min_grosir' => 'integer',
            'harga_grosir' => 'decimal:2',
            'stok' => 'integer',
            'stok_minimum' => 'integer',
            'is_active' => 'boolean',
            'is_service' => 'boolean',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleDetails()
    {
        return $this->hasMany(SaleDetail::class);
    }

    public function purchaseDetails()
    {
        return $this->hasMany(PurchaseDetail::class);
    }

    public function stockOutDetails()
    {
        return $this->hasMany(StockOutDetail::class);
    }

    public function getStockStatusAttribute(): string
    {
        if ($this->is_service) {
            return 'jasa';
        }
        if ($this->stok <= 0) {
            return 'habis';
        } elseif ($this->stok <= $this->stok_minimum) {
            return 'menipis';
        }
        return 'aman';
    }

    public function getStockStatusBadgeAttribute(): array
    {
        if ($this->is_service) {
            return [
                'class' => 'bg-info bg-opacity-10 text-info border border-info-subtle',
                'label' => 'Jasa / Layanan',
                'icon' => 'fa-briefcase',
            ];
        }
        if ($this->stok <= 0) {
            return [
                'class' => 'bg-danger text-white',
                'label' => 'Stok Habis',
                'icon' => 'fa-circle-xmark',
            ];
        } elseif ($this->stok <= $this->stok_minimum) {
            return [
                'class' => 'bg-warning text-dark',
                'label' => 'Stok Menipis',
                'icon' => 'fa-triangle-exclamation',
            ];
        }
        return [
            'class' => 'bg-success text-white',
            'label' => 'Stok Aman',
            'icon' => 'fa-circle-check',
        ];
    }

    public function getEffectiveUnitPrice(int $qty): array
    {
        $isGrosir = $this->min_grosir && $this->harga_grosir > 0 && $qty >= $this->min_grosir;
        return [
            'price' => $isGrosir ? (float) $this->harga_grosir : (float) $this->harga_jual,
            'is_grosir' => $isGrosir,
        ];
    }

    public function getVariantBadgeAttribute(): ?array
    {
        $name = strtolower($this->nama_barang);
        $map = [
            'bening' => ['label' => 'Bening', 'color_key' => 'bening', 'bg' => '#eff6ff', 'text' => '#1d4ed8', 'dot' => '#3b82f6'],
            'clear'  => ['label' => 'Bening', 'color_key' => 'bening', 'bg' => '#eff6ff', 'text' => '#1d4ed8', 'dot' => '#3b82f6'],
            'transparan' => ['label' => 'Bening', 'color_key' => 'bening', 'bg' => '#eff6ff', 'text' => '#1d4ed8', 'dot' => '#3b82f6'],
            'coklat' => ['label' => 'Coklat', 'color_key' => 'coklat', 'bg' => '#fef3c7', 'text' => '#92400e', 'dot' => '#d97706'],
            'brown'  => ['label' => 'Coklat', 'color_key' => 'coklat', 'bg' => '#fef3c7', 'text' => '#92400e', 'dot' => '#d97706'],
            'cyan'   => ['label' => 'Biru', 'color_key' => 'biru', 'bg' => '#e0f2fe', 'text' => '#0369a1', 'dot' => '#0ea5e9'],
            'biru'   => ['label' => 'Biru', 'color_key' => 'biru', 'bg' => '#e0f2fe', 'text' => '#0369a1', 'dot' => '#0ea5e9'],
            'blue'   => ['label' => 'Biru', 'color_key' => 'biru', 'bg' => '#e0f2fe', 'text' => '#0369a1', 'dot' => '#0ea5e9'],
            'black'  => ['label' => 'Hitam', 'color_key' => 'hitam', 'bg' => '#f1f5f9', 'text' => '#1e293b', 'dot' => '#0f172a'],
            'hitam'  => ['label' => 'Hitam', 'color_key' => 'hitam', 'bg' => '#f1f5f9', 'text' => '#1e293b', 'dot' => '#0f172a'],
            'magenta' => ['label' => 'Merah', 'color_key' => 'merah', 'bg' => '#ffe4e6', 'text' => '#be123c', 'dot' => '#e11d48'],
            'merah'  => ['label' => 'Merah', 'color_key' => 'merah', 'bg' => '#ffe4e6', 'text' => '#be123c', 'dot' => '#e11d48'],
            'red'    => ['label' => 'Merah', 'color_key' => 'merah', 'bg' => '#ffe4e6', 'text' => '#be123c', 'dot' => '#e11d48'],
            'yellow' => ['label' => 'Kuning', 'color_key' => 'kuning', 'bg' => '#fef9c3', 'text' => '#854d0e', 'dot' => '#ca8a04'],
            'kuning' => ['label' => 'Kuning', 'color_key' => 'kuning', 'bg' => '#fef9c3', 'text' => '#854d0e', 'dot' => '#ca8a04'],
            'hijau'  => ['label' => 'Hijau', 'color_key' => 'hijau', 'bg' => '#dcfce7', 'text' => '#15803d', 'dot' => '#16a34a'],
            'green'  => ['label' => 'Hijau', 'color_key' => 'hijau', 'bg' => '#dcfce7', 'text' => '#15803d', 'dot' => '#16a34a'],
            'putih'  => ['label' => 'Putih', 'color_key' => 'putih', 'bg' => '#f8fafc', 'text' => '#475569', 'dot' => '#94a3b8'],
            'white'  => ['label' => 'Putih', 'color_key' => 'putih', 'bg' => '#f8fafc', 'text' => '#475569', 'dot' => '#94a3b8'],
            'ungu'   => ['label' => 'Ungu', 'color_key' => 'ungu', 'bg' => '#f3e8ff', 'text' => '#7e22ce', 'dot' => '#a855f7'],
            'purple' => ['label' => 'Ungu', 'color_key' => 'ungu', 'bg' => '#f3e8ff', 'text' => '#7e22ce', 'dot' => '#a855f7'],
            'orange' => ['label' => 'Oranye', 'color_key' => 'oranye', 'bg' => '#ffedd5', 'text' => '#c2410c', 'dot' => '#f97316'],
            'oranye' => ['label' => 'Oranye', 'color_key' => 'oranye', 'bg' => '#ffedd5', 'text' => '#c2410c', 'dot' => '#f97316'],
        ];

        foreach ($map as $key => $style) {
            if (str_contains($name, $key)) {
                return $style;
            }
        }
        return null;
    }

    /**
     * Scope query to filter products by color variant.
     */
    public function scopeColor($query, ?string $color)
    {
        if (!$color) return $query;

        $colorMap = [
            'hitam' => ['hitam', 'black'],
            'biru'  => ['biru', 'blue', 'cyan'],
            'merah' => ['merah', 'red', 'magenta'],
            'kuning' => ['kuning', 'yellow'],
            'hijau' => ['hijau', 'green'],
            'bening' => ['bening', 'clear', 'transparan'],
            'coklat' => ['coklat', 'brown'],
            'putih' => ['putih', 'white'],
            'ungu'  => ['ungu', 'purple', 'violet'],
            'oranye' => ['orange', 'oranye'],
        ];

        $keywords = $colorMap[strtolower($color)] ?? [strtolower($color)];

        return $query->where(function ($q) use ($keywords) {
            foreach ($keywords as $kw) {
                $q->orWhere('nama_barang', 'like', "%{$kw}%");
            }
        });
    }
}

