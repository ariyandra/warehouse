<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangKeluar;
use App\Models\Produk;

class BarangKeluarController extends Controller
{
    public function index()
    {
        $barangKeluars = BarangKeluar::with('produk')->latest()->get();
        return view('barang_keluar.index', compact('barangKeluars'));
    }

    public function create()
    {
        $produks = Produk::all();
        return view('barang_keluar.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $produk = Produk::find($validated['produk_id']);

        if ($produk->stok < $validated['jumlah']) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi. Stok tersedia: ' . $produk->stok . ' unit.']);
        }

        $produk->stok -= $validated['jumlah'];
        $produk->save();

        BarangKeluar::create($validated);

        return redirect()->route('barang-keluar.index')->with('success', 'Pengeluaran barang berhasil disimpan.');
    }

    public function destroy(BarangKeluar $barangKeluar)
    {
        $produk = $barangKeluar->produk;
        $produk->stok += $barangKeluar->jumlah;
        $produk->save();

        $barangKeluar->delete();

        return redirect()->route('barang-keluar.index')->with('success', 'Pengeluaran barang berhasil dihapus.');
    }
}