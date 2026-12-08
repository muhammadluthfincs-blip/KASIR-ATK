<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\AtkCatalogMaster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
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

        $products = Product::with('category')
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('nama_barang', 'like', "%{$search}%")
                      ->orWhere('kode_barang', 'like', "%{$search}%")
                      ->orWhere('barcode', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->when($status, function ($query, $status) {
                if ($status === 'jasa') {
                    return $query->where('is_service', true);
                } elseif ($status === 'habis') {
                    return $query->where('is_service', false)->where('stok', '<=', 0);
                } elseif ($status === 'menipis') {
                    return $query->where('is_service', false)->where('stok', '>', 0)->whereColumn('stok', '<=', 'stok_minimum');
                } elseif ($status === 'aman') {
                    return $query->where('is_service', false)->whereColumn('stok', '>', 'stok_minimum');
                }
            })
            ->when($color, function ($query, $color) {
                return $query->color($color);
            })
            ->orderBy('nama_barang', 'asc')
            ->paginate(10)
            ->withQueryString();

        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'status', 'color', 'colorOptions'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $nextCode = $this->generateProductCode();

        return view('products.create', compact('categories', 'nextCode'));
    }

    public function store(Request $request)
    {
        $isService = $request->boolean('is_service');

        $validated = $request->validate([
            'kode_barang' => 'nullable|string|max:50|unique:products,kode_barang',
            'barcode' => 'nullable|string|max:50|unique:products,barcode',
            'nama_barang' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'satuan' => 'required|string|max:30',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0|gte:harga_beli',
            'min_grosir' => 'nullable|integer|min:2',
            'harga_grosir' => 'nullable|numeric|min:0',
            'stok' => $isService ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'stok_minimum' => $isService ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'satuan.required' => 'Satuan barang wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.gte' => 'Harga jual harus lebih besar atau sama dengan harga beli.',
            'min_grosir.min' => 'Minimal jumlah grosir minimal 2 unit.',
            'stok.required' => 'Stok awal wajib diisi.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
            'kode_barang.unique' => 'Kode barang sudah digunakan.',
            'barcode.unique' => 'Barcode sudah digunakan.',
        ]);

        $validated['is_service'] = $isService;
        if ($isService) {
            $validated['stok'] = 0;
            $validated['stok_minimum'] = 0;
        }
        if (empty($validated['min_grosir']) || empty($validated['harga_grosir'])) {
            $validated['min_grosir'] = null;
            $validated['harga_grosir'] = null;
        }

        if (empty($validated['kode_barang'])) {
            $validated['kode_barang'] = $this->generateProductCode();
        }

        DB::transaction(function () use ($validated) {
            $product = Product::create($validated);

            if (!$product->is_service && $product->stok > 0) {
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => Auth::id(),
                    'tanggal' => now(),
                    'tipe' => 'penyesuaian',
                    'referensi' => 'STOK-AWAL',
                    'jumlah_masuk' => $product->stok,
                    'jumlah_keluar' => 0,
                    'sisa_stok' => $product->stok,
                    'alasan' => 'Penyesuaian Stok',
                    'keterangan' => 'Saldo awal penambahan produk baru',
                ]);
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load('category', 'stockMovements.user');
        return view('products.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $isService = $request->boolean('is_service');

        $validated = $request->validate([
            'kode_barang' => ['required', 'string', 'max:50', Rule::unique('products', 'kode_barang')->ignore($product->id)],
            'barcode' => ['nullable', 'string', 'max:50', Rule::unique('products', 'barcode')->ignore($product->id)],
            'nama_barang' => 'required|string|max:200',
            'category_id' => 'required|exists:categories,id',
            'satuan' => 'required|string|max:30',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0|gte:harga_beli',
            'min_grosir' => 'nullable|integer|min:2',
            'harga_grosir' => 'nullable|numeric|min:0',
            'stok_minimum' => $isService ? 'nullable|integer|min:0' : 'required|integer|min:0',
            'deskripsi' => 'nullable|string',
        ], [
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'satuan.required' => 'Satuan barang wajib diisi.',
            'harga_beli.required' => 'Harga beli wajib diisi.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'harga_jual.gte' => 'Harga jual harus lebih besar atau sama dengan harga beli.',
            'min_grosir.min' => 'Minimal jumlah grosir minimal 2 unit.',
            'stok_minimum.required' => 'Stok minimum wajib diisi.',
        ]);

        $validated['is_service'] = $isService;
        if ($isService) {
            $validated['stok_minimum'] = 0;
        }
        if (empty($validated['min_grosir']) || empty($validated['harga_grosir'])) {
            $validated['min_grosir'] = null;
            $validated['harga_grosir'] = null;
        }

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Data produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        if ($product->saleDetails()->count() > 0 || $product->purchaseDetails()->count() > 0) {
            return back()->with('error', 'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }

        $product->stockMovements()->delete();
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function searchJson(Request $request)
    {
        $q = $request->query('q');

        $products = Product::where('is_active', true)
            ->where(function ($query) use ($q) {
                $query->where('nama_barang', 'like', "%{$q}%")
                      ->orWhere('kode_barang', 'like', "%{$q}%")
                      ->orWhere('barcode', 'like', "%{$q}%");
            })
            ->limit(20)
            ->get();

        return response()->json($products);
    }

    /**
     * Auto lookup product info by barcode for automatic filling in create/edit form.
     */
    public function lookupBarcode(Request $request)
    {
        $barcode = trim((string) $request->query('barcode', ''));

        if (empty($barcode)) {
            return response()->json([
                'success' => false,
                'found' => false,
                'message' => 'Barcode belum diisi.',
            ]);
        }

        // 1. Check existing products in this store
        $existing = Product::with('category')->where('barcode', $barcode)->first();
        if ($existing) {
            return response()->json([
                'success' => true,
                'found' => true,
                'source' => 'existing',
                'is_existing' => true,
                'message' => "Barcode ini sudah terdaftar di toko: {$existing->nama_barang}",
                'data' => [
                    'nama_barang' => $existing->nama_barang,
                    'kode_barang' => $existing->kode_barang,
                    'category_id' => $existing->category_id,
                    'satuan' => $existing->satuan,
                    'deskripsi' => $existing->deskripsi,
                ]
            ]);
        }

        // 2. Check master ATK reference database
        $master = AtkCatalogMaster::findByBarcode($barcode);
        if ($master) {
            $catId = null;
            if (!empty($master['kategori_keyword'])) {
                $matchedCat = Category::where('name', 'like', "%{$master['kategori_keyword']}%")->first();
                $catId = $matchedCat?->id;
            }

            return response()->json([
                'success' => true,
                'found' => true,
                'source' => 'master',
                'is_existing' => false,
                'message' => "Produk ATK terdeteksi otomatis: {$master['nama_barang']}",
                'data' => [
                    'nama_barang' => $master['nama_barang'],
                    'kode_barang' => $this->generateProductCode(),
                    'category_id' => $catId,
                    'satuan' => $master['satuan_saran'] ?? null,
                    'deskripsi' => $master['deskripsi_saran'] ?? null,
                ]
            ]);
        }

        // 3. Check online open barcode database (fallback for real barcodes)
        try {
            $onlineRes = Http::timeout(2)->get("https://world.openproducts.org/api/v0/product/{$barcode}.json");
            if ($onlineRes->successful()) {
                $pData = $onlineRes->json();
                $onlineName = $pData['product']['product_name'] ?? $pData['product']['product_name_id'] ?? null;
                if (!empty($onlineName)) {
                    return response()->json([
                        'success' => true,
                        'found' => true,
                        'source' => 'online',
                        'is_existing' => false,
                        'message' => "Produk terdeteksi: {$onlineName}",
                        'data' => [
                            'nama_barang' => $onlineName,
                            'kode_barang' => $this->generateProductCode(),
                            'category_id' => null,
                            'satuan' => null,
                            'deskripsi' => null,
                        ]
                    ]);
                }
            }

            $foodRes = Http::timeout(2)->get("https://world.openfoodfacts.org/api/v0/product/{$barcode}.json");
            if ($foodRes->successful()) {
                $fData = $foodRes->json();
                $foodName = $fData['product']['product_name'] ?? $fData['product']['product_name_id'] ?? null;
                if (!empty($foodName)) {
                    return response()->json([
                        'success' => true,
                        'found' => true,
                        'source' => 'online',
                        'is_existing' => false,
                        'message' => "Produk terdeteksi: {$foodName}",
                        'data' => [
                            'nama_barang' => $foodName,
                            'kode_barang' => $this->generateProductCode(),
                            'category_id' => null,
                            'satuan' => null,
                            'deskripsi' => null,
                        ]
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Silently fall through
        }

        return response()->json([
            'success' => true,
            'found' => false,
            'message' => 'Barcode baru terdeteksi. Silakan ketik nama barang dan lengkapi data secara mandiri.',
            'data' => [
                'kode_barang' => $this->generateProductCode(),
            ]
        ]);
    }

    private function generateProductCode(): string
    {
        $lastProduct = Product::orderBy('id', 'desc')->first();
        $nextId = $lastProduct ? $lastProduct->id + 1 : 1;
        return 'BRG-' . str_pad($nextId, 4, '0', STR_PAD_LEFT);
    }
}

