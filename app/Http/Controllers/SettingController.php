<?php

namespace App\Http\Controllers;

use App\Models\StoreSetting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $setting = StoreSetting::current();
        return view('settings.index', compact('setting'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'nama_toko' => 'required|string|max:100',
            'subjudul_toko' => 'nullable|string|max:150',
            'alamat_toko' => 'nullable|string|max:255',
            'telepon_toko' => 'nullable|string|max:50',
            'footer_struk' => 'nullable|string|max:500',
            'ukuran_kertas' => 'required|in:58mm,80mm',
            'auto_print_struk' => 'nullable|boolean',
            'printer_bluetooth_name' => 'nullable|string|max:100',
        ], [
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'ukuran_kertas.required' => 'Ukuran kertas struk wajib dipilih.',
        ]);

        $setting = StoreSetting::current();
        $setting->update([
            'nama_toko' => $validated['nama_toko'],
            'subjudul_toko' => $validated['subjudul_toko'] ?? '',
            'alamat_toko' => $validated['alamat_toko'] ?? '',
            'telepon_toko' => $validated['telepon_toko'] ?? '',
            'footer_struk' => $validated['footer_struk'] ?? '',
            'ukuran_kertas' => $validated['ukuran_kertas'],
            'auto_print_struk' => $request->boolean('auto_print_struk'),
            'printer_bluetooth_name' => $validated['printer_bluetooth_name'] ?? null,
        ]);

        return redirect()->route('settings.index')->with('success', 'Pengaturan toko dan printer thermal berhasil disimpan.');
    }
}
