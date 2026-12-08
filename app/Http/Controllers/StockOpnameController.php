<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockOpname;
use App\Models\StockOpnameDetail;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StockOpnameController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        $opnames = StockOpname::with(['user', 'details.product'])
            ->when($search, fn($q, $s) => $q->where('nomor_opname', 'like', "%{$s}%"))
            ->when($startDate, fn($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($endDate, fn($q, $d) => $q->whereDate('tanggal', '<=', $d))
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('stock_opnames.index', compact('opnames', 'search', 'startDate', 'endDate'));
    }

    public function create(Request $request)
    {
        $categoryId = $request->query('category_id');
        $categories = Category::orderBy('name')->get();

        $products = Product::with('category')
            ->where('is_active', true)
            ->where('is_service', false)
            ->when($categoryId, fn($q, $c) => $q->where('category_id', $c))
            ->orderBy('nama_barang')
            ->get();

        $nextNumber = 'OPN-' . date('Ymd') . '-' . str_pad(StockOpname::whereDate('created_at', Carbon::today())->count() + 1, 3, '0', STR_PAD_LEFT);

        return view('stock_opnames.create', compact('products', 'categories', 'categoryId', 'nextNumber'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'catatan' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.stok_fisik' => 'required|integer|min:0',
            'items.*.keterangan' => 'nullable|string|max:200',
        ], [
            'tanggal.required' => 'Tanggal stock opname wajib diisi.',
            'items.required' => 'Minimal pilih 1 barang untuk dilakukan opname.',
        ]);

        $opname = DB::transaction(function () use ($request) {
            $nomorOpname = 'OPN-' . date('YmdHis');

            $opname = StockOpname::create([
                'nomor_opname' => $nomorOpname,
                'user_id' => Auth::id(),
                'tanggal' => $request->tanggal,
                'status' => 'Selesai',
                'catatan' => $request->catatan,
            ]);

            foreach ($request->items as $item) {
                $product = Product::lockForUpdate()->find($item['product_id']);
                if (!$product || $product->is_service) {
                    continue;
                }

                $stokSistem = (int) $product->stok;
                $stokFisik = (int) $item['stok_fisik'];
                $selisih = $stokFisik - $stokSistem;

                StockOpnameDetail::create([
                    'stock_opname_id' => $opname->id,
                    'product_id' => $product->id,
                    'stok_sistem' => $stokSistem,
                    'stok_fisik' => $stokFisik,
                    'selisih' => $selisih,
                    'keterangan' => $item['keterangan'] ?? null,
                ]);

                if ($selisih !== 0) {
                    $product->stok = $stokFisik;
                    $product->save();

                    StockMovement::create([
                        'product_id' => $product->id,
                        'user_id' => Auth::id(),
                        'tanggal' => Carbon::parse($request->tanggal)->setTimeFrom(now()),
                        'tipe' => 'penyesuaian',
                        'referensi' => $nomorOpname,
                        'jumlah_masuk' => $selisih > 0 ? $selisih : 0,
                        'jumlah_keluar' => $selisih < 0 ? abs($selisih) : 0,
                        'sisa_stok' => $stokFisik,
                        'alasan' => 'Stock Opname Fisik',
                        'keterangan' => ($item['keterangan'] ?? '') ?: ("Selisih opname: " . ($selisih > 0 ? "+{$selisih}" : $selisih)),
                    ]);
                }
            }

            return $opname;
        });

        return redirect()->route('stock-opnames.show', $opname->id)
            ->with('success', "Stock Opname {$opname->nomor_opname} berhasil disimpan dan stok telah disesuaikan.");
    }

    public function show(StockOpname $stockOpname)
    {
        $stockOpname->load(['user', 'details.product.category']);
        return view('stock_opnames.show', compact('stockOpname'));
    }
}
