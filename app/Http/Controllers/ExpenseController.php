<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategori = $request->query('kategori');
        $startDate = $request->query('start_date', Carbon::today()->startOfMonth()->toDateString());
        $endDate = $request->query('end_date', Carbon::today()->toDateString());

        $categories = [
            'Listrik, Air & Internet',
            'Gaji & Bonus Karyawan',
            'Sewa Tempat / Ruko',
            'Perlengkapan Fotokopi & Packing',
            'Transportasi & Ongkos Kirim',
            'Perawatan Alat / Mesin',
            'Lainnya',
        ];

        $query = Expense::with('user')
            ->when($search, fn($q, $s) => $q->where('keterangan', 'like', "%{$s}%")->orWhere('kode_biaya', 'like', "%{$s}%"))
            ->when($kategori, fn($q, $k) => $q->where('kategori', $k))
            ->when($startDate, fn($q, $d) => $q->whereDate('tanggal', '>=', $d))
            ->when($endDate, fn($q, $d) => $q->whereDate('tanggal', '<=', $d));

        $totalNominal = (clone $query)->sum('nominal');

        $expenses = $query->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(12)
            ->withQueryString();

        return view('expenses.index', compact('expenses', 'categories', 'search', 'kategori', 'startDate', 'endDate', 'totalNominal'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|string|max:60',
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:Tunai,Transfer Bank,QRIS,Debit',
            'catatan' => 'nullable|string|max:500',
        ], [
            'tanggal.required' => 'Tanggal pengeluaran wajib diisi.',
            'kategori.required' => 'Kategori biaya wajib dipilih.',
            'keterangan.required' => 'Keterangan pengeluaran wajib diisi.',
            'nominal.required' => 'Nominal biaya wajib diisi.',
        ]);

        $validated['kode_biaya'] = 'BYA-' . date('YmdHis');
        $validated['user_id'] = Auth::id();

        Expense::create($validated);

        return redirect()->route('expenses.index')->with('success', 'Biaya operasional toko berhasil dicatat.');
    }

    public function update(Request $request, Expense $expense)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'kategori' => 'required|string|max:60',
            'keterangan' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:1',
            'metode_pembayaran' => 'required|in:Tunai,Transfer Bank,QRIS,Debit',
            'catatan' => 'nullable|string|max:500',
        ]);

        $expense->update($validated);

        return redirect()->route('expenses.index')->with('success', 'Catatan biaya operasional berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Catatan biaya operasional berhasil dihapus.');
    }
}
