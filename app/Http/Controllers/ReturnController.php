<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Purchase;
use App\Models\PurchaseReturn;
use App\Models\PurchaseReturnDetail;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\SaleReturnDetail;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReturnController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tab = $user->role === 'admin' ? $request->query('tab', 'sales') : 'sales';
        $search = $request->query('search');

        $saleReturns = SaleReturn::with(['sale', 'user', 'details.product'])
            ->when($user->role === 'kasir', function ($q) use ($user) {
                $q->whereHas('sale', fn($s) => $s->where('user_id', $user->id));
            })
            ->when($search, function ($q, $search) {
                $q->where('nomor_retur', 'like', "%{$search}%")
                  ->orWhereHas('sale', fn($s) => $s->where('nomor_transaksi', 'like', "%{$search}%"));
            })
            ->orderBy('tanggal_retur', 'desc')
            ->paginate(10, ['*'], 'sale_page')
            ->withQueryString();

        $purchaseReturns = $user->role === 'admin'
            ? PurchaseReturn::with(['purchase', 'supplier', 'user', 'details.product'])
                ->when($search, function ($q, $search) {
                    $q->where('nomor_retur', 'like', "%{$search}%")
                      ->orWhereHas('purchase', fn($p) => $p->where('nomor_pembelian', 'like', "%{$search}%"));
                })
                ->orderBy('tanggal_retur', 'desc')
                ->paginate(10, ['*'], 'purchase_page')
                ->withQueryString()
            : collect();

        // Recent transactions for quick return selection
        $recentSales = Sale::with('customer')
            ->when($user->role === 'kasir', fn($q) => $q->where('user_id', $user->id))
            ->where('status_pembayaran', '!=', 'Dibatalkan')
            ->orderBy('tanggal_transaksi', 'desc')
            ->limit(20)
            ->get();

        $recentPurchases = $user->role === 'admin'
            ? Purchase::with('supplier')->orderBy('tanggal_pembelian', 'desc')->limit(20)->get()
            : collect();

        return view('returns.index', compact('tab', 'search', 'saleReturns', 'purchaseReturns', 'recentSales', 'recentPurchases'));
    }

    public function createSaleReturn(Sale $sale)
    {
        if (Auth::user()->role === 'kasir' && $sale->user_id !== Auth::id()) {
            abort(403, 'Anda hanya dapat memproses retur untuk transaksi Anda sendiri.');
        }
        $sale->load('details.product', 'returns.details', 'customer');

        $returnedQtyMap = [];
        foreach ($sale->returns as $ret) {
            foreach ($ret->details as $d) {
                $returnedQtyMap[$d->product_id] = ($returnedQtyMap[$d->product_id] ?? 0) + $d->jumlah;
            }
        }

        return view('returns.create_sale', compact('sale', 'returnedQtyMap'));
    }

    public function storeSaleReturn(Request $request, Sale $sale)
    {
        if (Auth::user()->role === 'kasir' && $sale->user_id !== Auth::id()) {
            abort(403, 'Anda hanya dapat memproses retur untuk transaksi Anda sendiri.');
        }

        $request->validate([
            'alasan' => 'required|string|max:150',
            'metode_pengembalian' => 'required|in:Tunai,Potong Piutang,Tukar Barang',
            'catatan' => 'nullable|string',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.jumlah' => 'required|integer|min:0',
            'items.*.kembalikan_stok' => 'nullable|boolean',
        ], [
            'alasan.required' => 'Alasan retur wajib diisi.',
        ]);

        $itemsToReturn = collect($request->items)->filter(fn($i) => (int) ($i['jumlah'] ?? 0) > 0);
        if ($itemsToReturn->isEmpty()) {
            return back()->with('error', 'Masukkan minimal 1 jumlah barang yang akan diretur.');
        }

        try {
            DB::transaction(function () use ($request, $sale, $itemsToReturn) {
                $sale->load('details', 'returns.details');

                $alreadyReturned = [];
                foreach ($sale->returns as $r) {
                    foreach ($r->details as $rd) {
                        $alreadyReturned[$rd->product_id] = ($alreadyReturned[$rd->product_id] ?? 0) + $rd->jumlah;
                    }
                }

                $totalRetur = 0;
                $detailPayloads = [];

                foreach ($itemsToReturn as $item) {
                    $pid = (int) $item['product_id'];
                    $qty = (int) $item['jumlah'];
                    $saleDetail = $sale->details->firstWhere('product_id', $pid);

                    if (!$saleDetail) {
                        throw new \Exception('Produk tidak ditemukan dalam transaksi ini.');
                    }

                    $maxQty = $saleDetail->jumlah - ($alreadyReturned[$pid] ?? 0);
                    if ($qty > $maxQty) {
                        throw new \Exception("Jumlah retur melebihi batas sisa item terjual (maksimal {$maxQty}).");
                    }

                    $effectivePrice = $saleDetail->jumlah > 0 ? ($saleDetail->subtotal / $saleDetail->jumlah) : $saleDetail->harga_jual;
                    $lineSub = round($effectivePrice * $qty, 2);
                    $totalRetur += $lineSub;

                    $detailPayloads[] = [
                        'product_id' => $pid,
                        'jumlah' => $qty,
                        'harga_satuan' => $effectivePrice,
                        'subtotal' => $lineSub,
                        'kembalikan_stok' => !empty($item['kembalikan_stok']),
                    ];
                }

                $nomorRetur = 'RTR-J-' . date('YmdHis');

                $saleReturn = SaleReturn::create([
                    'nomor_retur' => $nomorRetur,
                    'sale_id' => $sale->id,
                    'user_id' => Auth::id(),
                    'tanggal_retur' => now(),
                    'total_retur' => $totalRetur,
                    'metode_pengembalian' => $request->metode_pengembalian,
                    'alasan' => $request->alasan,
                    'catatan' => $request->catatan,
                ]);

                foreach ($detailPayloads as $dp) {
                    SaleReturnDetail::create([
                        'sale_return_id' => $saleReturn->id,
                        'product_id' => $dp['product_id'],
                        'jumlah' => $dp['jumlah'],
                        'harga_satuan' => $dp['harga_satuan'],
                        'subtotal' => $dp['subtotal'],
                        'kembalikan_stok' => $dp['kembalikan_stok'],
                    ]);

                    $product = Product::lockForUpdate()->find($dp['product_id']);
                    if ($product && !$product->is_service && $dp['kembalikan_stok']) {
                        $product->stok += $dp['jumlah'];
                        $product->save();

                        StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => Auth::id(),
                            'tanggal' => now(),
                            'tipe' => 'masuk',
                            'referensi' => $nomorRetur,
                            'jumlah_masuk' => $dp['jumlah'],
                            'jumlah_keluar' => 0,
                            'sisa_stok' => $product->stok,
                            'alasan' => 'Retur Penjualan (' . $sale->nomor_transaksi . ')',
                            'keterangan' => $request->alasan,
                        ]);
                    }
                }

                // Potong sisa piutang jika transaksi Tempo & metode Potong Piutang
                if ($request->metode_pengembalian === 'Potong Piutang' && $sale->sisa_piutang > 0) {
                    $sale->sisa_piutang = max(0, $sale->sisa_piutang - $totalRetur);
                    if ($sale->sisa_piutang <= 0) {
                        $sale->status_pembayaran = 'Lunas';
                    }
                    $sale->save();
                }

                // Cek apakah seluruh barang dalam struk sudah diretur -> tandai Dibatalkan jika full retur
                $totalSoldQty = $sale->details->sum('jumlah');
                $totalRetQtyAfter = array_sum($alreadyReturned) + collect($detailPayloads)->sum('jumlah');
                if ($totalRetQtyAfter >= $totalSoldQty) {
                    $sale->status_pembayaran = 'Dibatalkan';
                    $sale->sisa_piutang = 0;
                    $sale->save();
                }
            });

            return redirect()->route('returns.index', ['tab' => 'sales'])->with('success', 'Retur penjualan berhasil dicatat dan stok telah disesuaikan.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function createPurchaseReturn(Purchase $purchase)
    {
        $purchase->load('details.product', 'returns.details', 'supplier');

        $returnedQtyMap = [];
        foreach ($purchase->returns as $ret) {
            foreach ($ret->details as $d) {
                $returnedQtyMap[$d->product_id] = ($returnedQtyMap[$d->product_id] ?? 0) + $d->jumlah;
            }
        }

        return view('returns.create_purchase', compact('purchase', 'returnedQtyMap'));
    }

    public function storePurchaseReturn(Request $request, Purchase $purchase)
    {
        $request->validate([
            'alasan' => 'required|string|max:150',
            'catatan' => 'nullable|string',
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.jumlah' => 'required|integer|min:0',
            'items.*.potong_stok' => 'nullable|boolean',
        ], [
            'alasan.required' => 'Alasan retur ke supplier wajib diisi.',
        ]);

        $itemsToReturn = collect($request->items)->filter(fn($i) => (int) ($i['jumlah'] ?? 0) > 0);
        if ($itemsToReturn->isEmpty()) {
            return back()->with('error', 'Masukkan minimal 1 jumlah barang yang akan diretur ke supplier.');
        }

        try {
            DB::transaction(function () use ($request, $purchase, $itemsToReturn) {
                $purchase->load('details', 'returns.details');

                $alreadyReturned = [];
                foreach ($purchase->returns as $r) {
                    foreach ($r->details as $rd) {
                        $alreadyReturned[$rd->product_id] = ($alreadyReturned[$rd->product_id] ?? 0) + $rd->jumlah;
                    }
                }

                $totalRetur = 0;
                $detailPayloads = [];

                foreach ($itemsToReturn as $item) {
                    $pid = (int) $item['product_id'];
                    $qty = (int) $item['jumlah'];
                    $poDetail = $purchase->details->firstWhere('product_id', $pid);

                    if (!$poDetail) {
                        throw new \Exception('Produk tidak ditemukan dalam PO ini.');
                    }

                    $maxQty = $poDetail->jumlah - ($alreadyReturned[$pid] ?? 0);
                    if ($qty > $maxQty) {
                        throw new \Exception("Jumlah retur melebihi sisa barang pembelian (maksimal {$maxQty}).");
                    }

                    $lineSub = round($poDetail->harga_beli * $qty, 2);
                    $totalRetur += $lineSub;

                    $detailPayloads[] = [
                        'product_id' => $pid,
                        'jumlah' => $qty,
                        'harga_satuan' => $poDetail->harga_beli,
                        'subtotal' => $lineSub,
                        'potong_stok' => !empty($item['potong_stok']),
                    ];
                }

                $nomorRetur = 'RTR-B-' . date('YmdHis');

                $purchaseReturn = PurchaseReturn::create([
                    'nomor_retur' => $nomorRetur,
                    'purchase_id' => $purchase->id,
                    'supplier_id' => $purchase->supplier_id,
                    'user_id' => Auth::id(),
                    'tanggal_retur' => now(),
                    'total_retur' => $totalRetur,
                    'alasan' => $request->alasan,
                    'catatan' => $request->catatan,
                ]);

                foreach ($detailPayloads as $dp) {
                    PurchaseReturnDetail::create([
                        'purchase_return_id' => $purchaseReturn->id,
                        'product_id' => $dp['product_id'],
                        'jumlah' => $dp['jumlah'],
                        'harga_satuan' => $dp['harga_satuan'],
                        'subtotal' => $dp['subtotal'],
                        'potong_stok' => $dp['potong_stok'],
                    ]);

                    $product = Product::lockForUpdate()->find($dp['product_id']);
                    if ($product && !$product->is_service && $dp['potong_stok']) {
                        $product->stok = max(0, $product->stok - $dp['jumlah']);
                        $product->save();

                        StockMovement::create([
                            'product_id' => $product->id,
                            'user_id' => Auth::id(),
                            'tanggal' => now(),
                            'tipe' => 'keluar',
                            'referensi' => $nomorRetur,
                            'jumlah_masuk' => 0,
                            'jumlah_keluar' => $dp['jumlah'],
                            'sisa_stok' => $product->stok,
                            'alasan' => 'Retur Supplier (' . $purchase->nomor_pembelian . ')',
                            'keterangan' => $request->alasan,
                        ]);
                    }
                }

                if ($purchase->status_pembayaran === 'Belum Lunas' && $purchase->sisa_hutang > 0) {
                    $purchase->sisa_hutang = max(0, $purchase->sisa_hutang - $totalRetur);
                    if ($purchase->sisa_hutang <= 0) {
                        $purchase->status_pembayaran = 'Lunas';
                    }
                    $purchase->save();
                }
            });

            return redirect()->route('returns.index', ['tab' => 'purchases'])->with('success', 'Retur pembelian ke supplier berhasil dicatat.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
