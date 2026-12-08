<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class StockController extends Controller
{
    /**
     * Stock overview list.
     */
    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->query('category_id');
        $status = $request->query('status'); // 'aman', 'menipis', 'habis'
        $color = $request->query('color');

        $categories = Category::orderBy('name')->get();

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

        // Stats (barang fisik non-jasa)
        $totalProducts = Product::where('is_service', false)->count();
        $safeCount = Product::where('is_service', false)->whereColumn('stok', '>', 'stok_minimum')->count();
        $lowCount = Product::where('is_service', false)->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum')->count();
        $outOfStockCount = Product::where('is_service', false)->where('stok', '<=', 0)->count();

        $query = Product::with('category')
            ->where('is_service', false)
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('nama_barang', 'like', "%{$search}%")
                        ->orWhere('kode_barang', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($q, $categoryId) {
                return $q->where('category_id', $categoryId);
            })
            ->when($status, function ($q, $status) {
                if ($status === 'habis') {
                    return $q->where('stok', '<=', 0);
                } elseif ($status === 'menipis') {
                    return $q->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum');
                } elseif ($status === 'aman') {
                    return $q->whereColumn('stok', '>', 'stok_minimum');
                }
            })
            ->when($color, function ($q, $color) {
                return $q->color($color);
            });

        $products = $query->orderBy('stok', 'asc')
            ->paginate(15)
            ->withQueryString();

        return view('stocks.index', compact(
            'products',
            'categories',
            'search',
            'categoryId',
            'status',
            'color',
            'colorOptions',
            'totalProducts',
            'safeCount',
            'lowCount',
            'outOfStockCount'
        ));
    }

    /**
     * Kartu Stok (Stock Card) per product.
     */
    public function card(Request $request, Product $product)
    {
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $type = $request->query('type');

        $product->load('category');

        $movementsQuery = StockMovement::with('user')
            ->where('product_id', $product->id)
            ->when($startDate, function ($q, $startDate) {
                return $q->whereDate('tanggal', '>=', $startDate);
            })
            ->when($endDate, function ($q, $endDate) {
                return $q->whereDate('tanggal', '<=', $endDate);
            })
            ->when($type, function ($q, $type) {
                return $q->where('tipe', $type);
            })
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc');

        $totalIn = (clone $movementsQuery)->sum('jumlah_masuk');
        $totalOut = (clone $movementsQuery)->sum('jumlah_keluar');

        $movements = $movementsQuery->paginate(20)->withQueryString();

        return view('stocks.card', compact('product', 'movements', 'startDate', 'endDate', 'type', 'totalIn', 'totalOut'));
    }
}

