<?php

namespace App\Http\Controllers;

use App\Models\CashierShift;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CashierReportController extends Controller
{
    /**
     * Display the Daily Cashier Shift Closing Report.
     */
    public function closing(Request $request)
    {
        $user = Auth::user();
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));

        $cashierId = $user->role === 'kasir' ? $user->id : $request->query('cashier_id', $user->id);
        $cashier = User::find($cashierId) ?: $user;
        $cashiersList = $user->role === 'admin' ? User::whereIn('role', ['kasir', 'admin'])->get() : collect([$user]);

        $query = Sale::with(['details.product', 'user', 'customer'])
            ->where('status_pembayaran', '!=', 'Dibatalkan')
            ->whereDate('tanggal_transaksi', $date);

        if ($user->role === 'kasir' || ($request->has('cashier_id') && $cashierId) || $cashierId) {
            $query->where('user_id', $cashier->id);
        }

        $sales = $query->orderBy('tanggal_transaksi', 'desc')->get();

        // Calculations for Shift Report
        $totalSalesCount = $sales->count();
        $totalRevenue = $sales->sum('total_bayar');
        $cashInDrawer = $sales->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
        $nonCash = $sales->whereIn('metode_pembayaran', ['QRIS', 'Transfer Bank', 'Debit'])->sum('total_bayar');
        $tempoTotal = $sales->where('metode_pembayaran', 'Tempo')->sum('sisa_piutang');
        $totalItemsSold = $sales->sum('total_item');
        $totalDiscount = $sales->sum('diskon');

        // Active / Latest shift record for selected cashier & date
        $shift = CashierShift::where('user_id', $cashier->id)
            ->whereDate('tanggal', $date)
            ->latest('id')
            ->first();

        // Payment Methods Breakdown
        $methods = ['Tunai', 'QRIS', 'Transfer Bank', 'Debit', 'Tempo'];
        $paymentBreakdown = [];
        foreach ($methods as $m) {
            $group = $sales->where('metode_pembayaran', $m);
            $paymentBreakdown[$m] = [
                'name' => $m === 'Tunai' ? 'Tunai (Cash)' : ($m === 'Tempo' ? 'Tempo / Piutang' : $m),
                'count' => $group->count(),
                'total' => $group->sum('total_bayar'),
                'icon' => match ($m) {
                    'Tunai' => 'fa-money-bill-wave text-success',
                    'QRIS' => 'fa-qrcode text-primary',
                    'Transfer Bank' => 'fa-building-columns text-info',
                    'Debit' => 'fa-credit-card text-warning',
                    'Tempo' => 'fa-clock text-danger',
                    default => 'fa-wallet text-secondary',
                },
            ];
        }

        return view('cashier.closing', compact(
            'date',
            'cashier',
            'cashiersList',
            'sales',
            'shift',
            'totalSalesCount',
            'totalRevenue',
            'cashInDrawer',
            'nonCash',
            'tempoTotal',
            'totalItemsSold',
            'totalDiscount',
            'paymentBreakdown'
        ));
    }

    /**
     * Open Cashier Shift with Initial Drawer Modal.
     */
    public function openShift(Request $request)
    {
        $request->validate([
            'modal_awal' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:300',
        ], [
            'modal_awal.required' => 'Nominal modal awal laci kasir wajib diisi.',
        ]);

        $existingOpen = CashierShift::where('user_id', Auth::id())
            ->where('status', 'Buka')
            ->first();

        if ($existingOpen) {
            return back()->with('error', 'Anda masih memiliki shift kasir yang berstatus Buka. Tutup shift sebelumnya terlebih dahulu.');
        }

        CashierShift::create([
            'user_id' => Auth::id(),
            'tanggal' => Carbon::today(),
            'waktu_buka' => now(),
            'modal_awal' => $request->modal_awal,
            'status' => 'Buka',
            'catatan' => $request->catatan,
        ]);

        return back()->with('success', 'Shift kasir berhasil dibuka dengan modal awal Rp ' . number_format($request->modal_awal, 0, ',', '.'));
    }

    /**
     * Close Cashier Shift & Reconcile Drawer Cash.
     */
    public function closeShift(Request $request, CashierShift $shift)
    {
        if ($shift->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403);
        }

        $request->validate([
            'uang_fisik_aktual' => 'required|numeric|min:0',
            'catatan' => 'nullable|string|max:400',
        ], [
            'uang_fisik_aktual.required' => 'Jumlah uang fisik di laci wajib diisi.',
        ]);

        $sales = Sale::where('status_pembayaran', '!=', 'Dibatalkan')
            ->whereDate('tanggal_transaksi', $shift->tanggal)
            ->where('user_id', $shift->user_id)
            ->get();

        $totalTunai = $sales->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
        $totalNonTunai = $sales->whereIn('metode_pembayaran', ['QRIS', 'Transfer Bank', 'Debit'])->sum('total_bayar');
        $expectedCash = (float) $shift->modal_awal + (float) $totalTunai;
        $actualCash = (float) $request->uang_fisik_aktual;
        $selisih = $actualCash - $expectedCash;

        $shift->update([
            'waktu_tutup' => now(),
            'total_tunai_sistem' => $totalTunai,
            'total_nontunai_sistem' => $totalNonTunai,
            'uang_fisik_aktual' => $actualCash,
            'selisih' => $selisih,
            'status' => 'Tutup',
            'catatan' => $request->catatan ?: $shift->catatan,
        ]);

        return back()->with('success', 'Shift kasir berhasil ditutup dan direkonsiliasi.');
    }

    /**
     * Thermal Receipt Format for Closing Shift.
     */
    public function printThermal(Request $request)
    {
        $user = Auth::user();
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));
        $cashierId = $user->role === 'kasir' ? $user->id : $request->query('cashier_id', $user->id);
        $cashier = User::find($cashierId) ?: $user;

        $sales = Sale::with(['details.product'])
            ->where('status_pembayaran', '!=', 'Dibatalkan')
            ->whereDate('tanggal_transaksi', $date)
            ->where('user_id', $cashier->id)
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        $shift = CashierShift::where('user_id', $cashier->id)
            ->whereDate('tanggal', $date)
            ->latest('id')
            ->first();

        $totalRevenue = $sales->sum('total_bayar');
        $cashInDrawer = $sales->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
        $nonCash = $sales->whereIn('metode_pembayaran', ['QRIS', 'Transfer Bank', 'Debit'])->sum('total_bayar');
        $totalItemsSold = $sales->sum('total_item');
        $totalDiscount = $sales->sum('diskon');

        return view('cashier.print_thermal', compact(
            'date',
            'cashier',
            'sales',
            'shift',
            'totalRevenue',
            'cashInDrawer',
            'nonCash',
            'totalItemsSold',
            'totalDiscount'
        ));
    }

    /**
     * A4 Printable Format for Closing Shift.
     */
    public function printA4(Request $request)
    {
        $user = Auth::user();
        $date = $request->query('date', Carbon::today()->format('Y-m-d'));
        $cashierId = $user->role === 'kasir' ? $user->id : $request->query('cashier_id', $user->id);
        $cashier = User::find($cashierId) ?: $user;

        $sales = Sale::with(['details.product'])
            ->where('status_pembayaran', '!=', 'Dibatalkan')
            ->whereDate('tanggal_transaksi', $date)
            ->where('user_id', $cashier->id)
            ->orderBy('tanggal_transaksi', 'asc')
            ->get();

        $shift = CashierShift::where('user_id', $cashier->id)
            ->whereDate('tanggal', $date)
            ->latest('id')
            ->first();

        $totalRevenue = $sales->sum('total_bayar');
        $cashInDrawer = $sales->where('metode_pembayaran', 'Tunai')->sum('total_bayar');
        $nonCash = $sales->whereIn('metode_pembayaran', ['QRIS', 'Transfer Bank', 'Debit'])->sum('total_bayar');
        $totalItemsSold = $sales->sum('total_item');
        $totalDiscount = $sales->sum('diskon');

        return view('cashier.print_a4', compact(
            'date',
            'cashier',
            'sales',
            'shift',
            'totalRevenue',
            'cashInDrawer',
            'nonCash',
            'totalItemsSold',
            'totalDiscount'
        ));
    }
}
