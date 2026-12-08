<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerPayment;
use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $tipe = $request->query('tipe');

        $customers = Customer::withCount('sales')
            ->withSum(['sales as total_piutang' => function ($q) {
                $q->where('status_pembayaran', 'Tempo')->where('sisa_piutang', '>', 0);
            }], 'sisa_piutang')
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('nama', 'like', "%{$search}%")
                        ->orWhere('kode_pelanggan', 'like', "%{$search}%")
                        ->orWhere('telepon', 'like', "%{$search}%");
                });
            })
            ->when($tipe, fn($q, $t) => $q->where('tipe', $t))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        // Daftar tagihan piutang / tempo yang masih berjalan
        $piutangSales = Sale::with(['customer', 'user'])
            ->where('status_pembayaran', 'Tempo')
            ->where('sisa_piutang', '>', 0)
            ->orderBy('jatuh_tempo', 'asc')
            ->get();

        $totalSemuaPiutang = $piutangSales->sum('sisa_piutang');

        return view('customers.index', compact('customers', 'piutangSales', 'totalSemuaPiutang', 'search', 'tipe'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'tipe' => 'required|in:Umum,Instansi/Sekolah,Reseller',
            'telepon' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:300',
            'catatan' => 'nullable|string|max:500',
        ], [
            'nama.required' => 'Nama pelanggan / instansi wajib diisi.',
        ]);

        $last = Customer::orderBy('id', 'desc')->first();
        $nextNum = $last ? ($last->id + 1) : 1;
        $validated['kode_pelanggan'] = 'PLG-' . str_pad($nextNum, 4, '0', STR_PAD_LEFT);
        $validated['is_active'] = true;

        $customer = Customer::create($validated);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'customer' => $customer]);
        }

        return redirect()->route('customers.index')->with('success', "Pelanggan '{$customer->nama}' berhasil ditambahkan.");
    }

    public function update(Request $request, Customer $customer)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'tipe' => 'required|in:Umum,Instansi/Sekolah,Reseller',
            'telepon' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:300',
            'catatan' => 'nullable|string|max:500',
        ]);

        $customer->update($validated);

        return redirect()->route('customers.index')->with('success', "Data pelanggan '{$customer->nama}' berhasil diperbarui.");
    }

    public function destroy(Customer $customer)
    {
        if ($customer->sales()->count() > 0) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi.');
        }
        $customer->delete();
        return redirect()->route('customers.index')->with('success', 'Pelanggan berhasil dihapus.');
    }

    /**
     * Bayar cicilan / pelunasan piutang pelanggan.
     */
    public function payDebt(Request $request, Sale $sale)
    {
        $request->validate([
            'jumlah_bayar' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:Tunai,QRIS,Transfer Bank,Debit',
            'keterangan' => 'nullable|string|max:300',
        ], [
            'jumlah_bayar.required' => 'Nominal pembayaran piutang wajib diisi.',
            'jumlah_bayar.min' => 'Nominal pembayaran minimal Rp 1.',
        ]);

        if ($sale->sisa_piutang <= 0) {
            return back()->with('error', 'Transaksi ini sudah lunas.');
        }

        DB::transaction(function () use ($request, $sale) {
            $bayar = min((float) $sale->sisa_piutang, (float) $request->jumlah_bayar);

            CustomerPayment::create([
                'sale_id' => $sale->id,
                'customer_id' => $sale->customer_id,
                'user_id' => Auth::id(),
                'tanggal_bayar' => now(),
                'jumlah_bayar' => $bayar,
                'metode_pembayaran' => $request->metode_pembayaran,
                'keterangan' => $request->keterangan ?: 'Pembayaran Piutang / Tempo',
            ]);

            $sale->nominal_bayar += $bayar;
            $sale->sisa_piutang = max(0, $sale->sisa_piutang - $bayar);
            if ($sale->sisa_piutang <= 0) {
                $sale->status_pembayaran = 'Lunas';
            }
            $sale->save();
        });

        return back()->with('success', "Pembayaran piutang untuk struk {$sale->nomor_transaksi} berhasil dicatat.");
    }
}
