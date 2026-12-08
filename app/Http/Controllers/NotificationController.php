<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Display System Notification Center with color variant and type filters.
     */
    public function index(Request $request)
    {
        $isMarkedRead = $request->session()->get('notifications_marked_read', false);
        $filterType = $request->query('type'); // 'all', 'danger', 'warning', 'info', 'variant'
        $filterColor = $request->query('color'); // 'hitam', 'biru', 'merah', 'kuning', 'hijau', 'bening', 'coklat', etc.

        $notifications = [];

        if (!$isMarkedRead) {
            // 1. Out of stock products (exclude services)
            $outOfStock = Product::with('category')
                ->where('is_service', false)
                ->where('stok', '<=', 0)
                ->when($filterColor, function ($q, $c) {
                    return $q->color($c);
                })
                ->get();

            foreach ($outOfStock as $p) {
                $v = $p->variant_badge;
                $title = $v ? "Stok Varian {$v['label']} Habis" : 'Stok Barang Habis';
                $msg = $v
                    ? "Stok produk '{$p->nama_barang}' (Varian: {$v['label']}) telah habis (0 {$p->satuan}). Varian warna lain mungkin masih tersedia, segera restock varian {$v['label']} ke supplier."
                    : "Stok produk '{$p->nama_barang}' ({$p->kode_barang}) telah habis (0 {$p->satuan}). Segera lakukan pemesanan ke supplier.";

                $notifications[] = [
                    'id' => 'oos_' . $p->id,
                    'type' => 'danger',
                    'icon' => 'fa-circle-xmark',
                    'title' => $title,
                    'message' => $msg,
                    'variant' => $v,
                    'time' => $p->updated_at ? $p->updated_at->diffForHumans() : 'Hari ini',
                    'url' => route('stocks.card', $p->id),
                    'action_label' => 'Lihat Kartu Stok',
                ];
            }

            // 2. Low stock products (exclude services)
            $lowStock = Product::with('category')
                ->where('is_service', false)
                ->where('stok', '>', 0)
                ->whereColumn('stok', '<=', 'stok_minimum')
                ->when($filterColor, function ($q, $c) {
                    return $q->color($c);
                })
                ->get();

            foreach ($lowStock as $p) {
                $v = $p->variant_badge;
                $title = $v ? "Peringatan Stok Varian {$v['label']} Menipis" : 'Peringatan Stok Menipis';
                $msg = $v
                    ? "Stok produk '{$p->nama_barang}' (Varian: {$v['label']}) tersisa {$p->stok} {$p->satuan} (Batas minimum: {$p->stok_minimum} {$p->satuan}). Segera persiapkan restock varian warna ini."
                    : "Stok produk '{$p->nama_barang}' tersisa {$p->stok} {$p->satuan} (Batas minimum: {$p->stok_minimum}).";

                $notifications[] = [
                    'id' => 'low_' . $p->id,
                    'type' => 'warning',
                    'icon' => 'fa-triangle-exclamation',
                    'title' => $title,
                    'message' => $msg,
                    'variant' => $v,
                    'time' => $p->updated_at ? $p->updated_at->diffForHumans() : 'Hari ini',
                    'url' => route('stocks.card', $p->id),
                    'action_label' => 'Cek Stok',
                ];
            }

            // 3. Recent Sales Today (only if no color filter or explicitly requested)
            if (!$filterColor) {
                $recentSales = Sale::whereDate('tanggal_transaksi', Carbon::today())
                    ->orderBy('tanggal_transaksi', 'desc')
                    ->take(5)
                    ->get();
                foreach ($recentSales as $s) {
                    $notifications[] = [
                        'id' => 'sale_' . $s->id,
                        'type' => 'info',
                        'icon' => 'fa-receipt',
                        'title' => 'Transaksi Penjualan Berhasil',
                        'message' => "Struk {$s->nomor_transaksi} berhasil dibayar senilai Rp " . number_format($s->total_bayar, 0, ',', '.') . " via {$s->metode_pembayaran}.",
                        'variant' => null,
                        'time' => $s->tanggal_transaksi ? $s->tanggal_transaksi->diffForHumans() : 'Baru saja',
                        'url' => route('sales.show', $s->id),
                        'action_label' => 'Lihat Struk',
                    ];
                }
            }
        }

        // Apply type filter if requested
        if ($filterType && $filterType !== 'all') {
            if ($filterType === 'variant') {
                $notifications = array_values(array_filter($notifications, fn($n) => !empty($n['variant'])));
            } else {
                $notifications = array_values(array_filter($notifications, fn($n) => $n['type'] === $filterType));
            }
        }

        $colorOptions = [
            'hitam' => 'Hitam / Black',
            'biru'  => 'Biru / Blue',
            'merah' => 'Merah / Red',
            'kuning' => 'Kuning / Yellow',
            'hijau' => 'Hijau / Green',
            'bening' => 'Bening / Transparan',
            'coklat' => 'Coklat / Brown',
            'putih' => 'Putih / White',
            'ungu'  => 'Ungu / Purple',
            'oranye' => 'Oranye / Orange',
        ];

        return view('notifications.index', compact('notifications', 'isMarkedRead', 'filterType', 'filterColor', 'colorOptions'));
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllRead(Request $request)
    {
        $request->session()->put('notifications_marked_read', true);

        return redirect()->route('notifications.index')->with('success', 'Semua pemberitahuan sistem telah ditandai sebagai sudah dibaca.');
    }
}
