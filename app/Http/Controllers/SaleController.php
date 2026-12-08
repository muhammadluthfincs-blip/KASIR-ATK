<?php

namespace App\Http\Controllers;

use App\Models\CashierShift;
use App\Models\Category;
use App\Models\Customer;
use App\Models\HeldOrder;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\StockMovement;
use App\Models\StoreSetting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    /**
     * Display POS screen.
     */
    public function pos()
    {
        $categories = Category::orderBy('name')->get();
        $products = Product::with('category')
            ->where('is_active', true)
            ->orderBy('nama_barang', 'asc')
            ->get();

        if (Auth::user()->role === 'kasir') {
            $products->makeHidden(['harga_beli']);
        }

        $customers = Customer::where('is_active', true)
            ->orderBy('nama', 'asc')
            ->get();

        $heldOrders = HeldOrder::with('customer')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        $activeShift = CashierShift::where('user_id', Auth::id())
            ->where('status', 'Buka')
            ->latest('id')
            ->first();

        $setting = StoreSetting::current();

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

        $nextTrxNumber = $this->generateTrxNumber();

        return view('sales.pos', compact(
            'categories',
            'products',
            'customers',
            'heldOrders',
            'activeShift',
            'setting',
            'nextTrxNumber',
            'colorOptions'
        ));
    }

    /**
     * Store a new sale transaction via AJAX or Form Submit.
     */
    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.diskon_item' => 'nullable|numeric|min:0',
            'customer_id' => 'nullable|exists:customers,id',
            'held_order_id' => 'nullable|integer',
            'diskon' => 'nullable|numeric|min:0',
            'nominal_bayar' => 'required|numeric|min:0',
            'metode_pembayaran' => 'required|in:Tunai,QRIS,Transfer Bank,Debit,Tempo',
            'jatuh_tempo' => 'nullable|date',
            'catatan' => 'nullable|string',
        ], [
            'items.required' => 'Keranjang belanja masih kosong.',
            'items.min' => 'Keranjang belanja minimal harus memiliki 1 barang.',
            'nominal_bayar.required' => 'Nominal uang pembayaran wajib diisi.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
        ]);

        if ($request->metode_pembayaran === 'Tempo' && !$request->customer_id) {
            return response()->json([
                'success' => false,
                'message' => 'Pilih Pelanggan / Instansi terlebih dahulu untuk metode pembayaran Tempo (Piutang).',
            ], 422);
        }

        try {
            $sale = DB::transaction(function () use ($request) {
                $subtotal = 0;
                $totalItems = 0;

                $validatedItems = [];
                foreach ($request->items as $item) {
                    $product = Product::lockForUpdate()->find($item['product_id']);

                    if (!$product) {
                        throw new \Exception("Produk dengan ID {$item['product_id']} tidak ditemukan.");
                    }

                    $jumlah = (int) $item['jumlah'];

                    if (!$product->is_service && $product->stok < $jumlah) {
                        throw new \Exception("Stok tidak mencukupi untuk '{$product->nama_barang}'. Sisa stok: {$product->stok}, diminta: {$jumlah}.");
                    }

                    $pricing = $product->getEffectiveUnitPrice($jumlah);
                    $unitPrice = $pricing['price'];
                    $isGrosir = $pricing['is_grosir'];

                    $lineGross = $unitPrice * $jumlah;
                    $diskonItem = min($lineGross, max(0, floatval($item['diskon_item'] ?? 0)));
                    $itemSubtotal = $lineGross - $diskonItem;

                    $subtotal += $itemSubtotal;
                    $totalItems += $jumlah;

                    $validatedItems[] = [
                        'product' => $product,
                        'jumlah' => $jumlah,
                        'harga_beli' => $product->harga_beli,
                        'harga_jual' => $unitPrice,
                        'diskon_item' => $diskonItem,
                        'is_grosir' => $isGrosir,
                        'subtotal' => $itemSubtotal,
                    ];
                }

                $diskon = floatval($request->diskon ?? 0);
                if ($diskon > $subtotal) {
                    $diskon = $subtotal;
                }
                $totalBayar = $subtotal - $diskon;
                $nominalBayar = floatval($request->nominal_bayar ?? 0);

                if (!in_array($request->metode_pembayaran, ['Tunai', 'Tempo'], true) && $nominalBayar < $totalBayar) {
                    $nominalBayar = $totalBayar;
                }

                if ($request->metode_pembayaran !== 'Tempo' && $nominalBayar < $totalBayar) {
                    throw new \Exception("Uang pembayaran kurang! Total tagihan: Rp " . number_format($totalBayar, 0, ',', '.') . ", dibayar: Rp " . number_format($nominalBayar, 0, ',', '.'));
                }

                $statusPembayaran = 'Lunas';
                $sisaPiutang = 0;
                $kembalian = 0;

                if ($request->metode_pembayaran === 'Tempo') {
                    if ($nominalBayar >= $totalBayar) {
                        $statusPembayaran = 'Lunas';
                        $sisaPiutang = 0;
                        $kembalian = $nominalBayar - $totalBayar;
                    } else {
                        $statusPembayaran = 'Tempo';
                        $sisaPiutang = $totalBayar - $nominalBayar;
                        $kembalian = 0;
                    }
                } else {
                    $kembalian = $nominalBayar - $totalBayar;
                }

                $nomorTransaksi = $this->generateTrxNumber();

                $sale = Sale::create([
                    'nomor_transaksi' => $nomorTransaksi,
                    'tanggal_transaksi' => now(),
                    'user_id' => Auth::id(),
                    'customer_id' => $request->customer_id,
                    'total_item' => $totalItems,
                    'subtotal' => $subtotal,
                    'diskon' => $diskon,
                    'total_bayar' => $totalBayar,
                    'nominal_bayar' => $nominalBayar,
                    'kembalian' => $kembalian,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'status_pembayaran' => $statusPembayaran,
                    'jatuh_tempo' => $request->metode_pembayaran === 'Tempo' ? ($request->jatuh_tempo ?: Carbon::today()->addDays(14)) : null,
                    'sisa_piutang' => $sisaPiutang,
                    'catatan' => $request->catatan,
                ]);

                foreach ($validatedItems as $itemData) {
                    $product = $itemData['product'];
                    $jumlah = $itemData['jumlah'];

                    SaleDetail::create([
                        'sale_id' => $sale->id,
                        'product_id' => $product->id,
                        'jumlah' => $jumlah,
                        'harga_beli' => $itemData['harga_beli'],
                        'harga_jual' => $itemData['harga_jual'],
                        'diskon_item' => $itemData['diskon_item'],
                        'is_grosir' => $itemData['is_grosir'],
                        'subtotal' => $itemData['subtotal'],
                    ]);

                    if (!$product->is_service) {
                        $product->stok -= $jumlah;
                        $product->save();

                        StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => Auth::id(),
                            'tanggal' => now(),
                            'tipe' => 'penjualan',
                            'referensi' => $sale->nomor_transaksi,
                            'jumlah_masuk' => 0,
                            'jumlah_keluar' => $jumlah,
                            'sisa_stok' => $product->stok,
                            'alasan' => 'Penjualan Kasir POS',
                            'keterangan' => 'Penjualan ke pelanggan (' . $sale->nomor_transaksi . ')',
                        ]);
                    }
                }

                // Hapus held order jika transaksi berasal dari keranjang tertahan
                if ($request->filled('held_order_id')) {
                    HeldOrder::where('id', $request->held_order_id)
                        ->where('user_id', Auth::id())
                        ->delete();
                }

                return $sale;
            });

            if ($request->ajax() || $request->wantsJson()) {
                $sale->load('user', 'customer', 'details.product');
                return response()->json([
                    'success' => true,
                    'message' => 'Transaksi berhasil disimpan!',
                    'sale' => $sale,
                    'receipt_url' => route('sales.receipt', $sale->id, false),
                ]);
            }

            return redirect()->route('sales.receipt', $sale->id)->with('success', 'Transaksi berhasil disimpan!');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Save current cart as Hold Order (Pending).
     */
    public function holdOrder(Request $request)
    {
        $validated = $request->validate([
            'nama_referensi' => 'required|string|max:100',
            'customer_id' => 'nullable|exists:customers,id',
            'items' => 'required|array|min:1',
            'diskon' => 'nullable|numeric|min:0',
            'catatan' => 'nullable|string|max:500',
        ], [
            'nama_referensi.required' => 'Nama penanda/antrean pelanggan wajib diisi.',
            'items.required' => 'Keranjang tidak boleh kosong saat ditahan.',
        ]);

        $hold = HeldOrder::create([
            'kode_hold' => 'HOLD-' . date('His') . '-' . rand(10, 99),
            'user_id' => Auth::id(),
            'customer_id' => $validated['customer_id'] ?? null,
            'nama_referensi' => $validated['nama_referensi'],
            'items_json' => $validated['items'],
            'diskon' => floatval($validated['diskon'] ?? 0),
            'catatan' => $validated['catatan'] ?? null,
        ]);

        $hold->load('customer');

        return response()->json([
            'success' => true,
            'message' => "Transaksi '{$hold->nama_referensi}' berhasil disimpan sementara.",
            'hold' => $hold,
        ]);
    }

    /**
     * Delete held order.
     */
    public function destroyHeldOrder(HeldOrder $heldOrder)
    {
        if ($heldOrder->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }
        $heldOrder->delete();

        return response()->json([
            'success' => true,
            'message' => 'Transaksi tertahan dihapus.',
        ]);
    }

    /**
     * Display Sales History.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->query('search');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $paymentMethod = $request->query('payment_method');
        $statusFilter = $request->query('status_pembayaran');
        $cashierId = $user->role === 'kasir' ? $user->id : $request->query('cashier_id');

        $cashiers = $user->role === 'admin'
            ? User::where('role', 'kasir')->orWhere('role', 'admin')->orderBy('name')->get()
            : collect([$user]);

        $query = Sale::with('user', 'customer', 'details.product')
            ->when($user->role === 'kasir', fn($q) => $q->where('user_id', $user->id))
            ->when($search, function ($q, $search) {
                return $q->where(function ($sub) use ($search) {
                    $sub->where('nomor_transaksi', 'like', "%{$search}%")
                        ->orWhereHas('customer', fn($c) => $c->where('nama', 'like', "%{$search}%"));
                });
            })
            ->when($startDate, function ($q, $startDate) {
                return $q->whereDate('tanggal_transaksi', '>=', $startDate);
            })
            ->when($endDate, function ($q, $endDate) {
                return $q->whereDate('tanggal_transaksi', '<=', $endDate);
            })
            ->when($paymentMethod, function ($q, $paymentMethod) {
                return $q->where('metode_pembayaran', $paymentMethod);
            })
            ->when($statusFilter, function ($q, $statusFilter) {
                return $q->where('status_pembayaran', $statusFilter);
            })
            ->when($cashierId, function ($q, $cashierId) {
                return $q->where('user_id', $cashierId);
            });

        $activeSalesQuery = (clone $query)->where('status_pembayaran', '!=', 'Dibatalkan');

        $summary = [
            'total_transactions' => (clone $query)->count(),
            'total_sales' => (clone $activeSalesQuery)->sum('total_bayar'),
            'total_discount' => (clone $activeSalesQuery)->sum('diskon'),
            'total_piutang' => (clone $activeSalesQuery)->sum('sisa_piutang'),
        ];

        $sales = $query->orderBy('tanggal_transaksi', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(15)
            ->withQueryString();

        return view('sales.index', compact(
            'sales',
            'cashiers',
            'search',
            'startDate',
            'endDate',
            'paymentMethod',
            'statusFilter',
            'cashierId',
            'summary'
        ));
    }

    /**
     * Display Sale details.
     */
    public function show(Sale $sale)
    {
        if (Auth::user()->role === 'kasir' && $sale->user_id !== Auth::id()) {
            abort(403, 'Anda hanya dapat melihat riwayat transaksi Anda sendiri.');
        }
        $sale->load('user', 'customer', 'details.product.category', 'returns.details.product', 'payments.user');
        return view('sales.show', compact('sale'));
    }

    /**
     * Thermal Receipt View.
     */
    public function receipt(Sale $sale)
    {
        if (Auth::user()->role === 'kasir' && $sale->user_id !== Auth::id()) {
            abort(403, 'Anda hanya dapat mencetak struk transaksi Anda sendiri.');
        }
        $sale->load('user', 'customer', 'details.product');
        return view('sales.receipt', compact('sale'));
    }

    private function generateTrxNumber(): string
    {
        $datePrefix = 'TRX-' . date('Ymd') . '-';
        $lastSale = Sale::where('nomor_transaksi', 'like', $datePrefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($lastSale) {
            $lastSeq = (int) substr($lastSale->nomor_transaksi, -4);
            $seq = $lastSeq + 1;
        } else {
            $seq = 1;
        }

        return $datePrefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
