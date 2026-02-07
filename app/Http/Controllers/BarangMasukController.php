<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BarangMasuk;
use App\Models\Produk;

class BarangMasukController extends Controller
{
    public function index()
    {
        $barangMasuks = BarangMasuk::with('produk')->latest()->get();
        return view('barang_masuk.index', compact('barangMasuks'));
    }

    public function create()
    {
        $produks = Produk::all();
        return view('barang_masuk.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $produk = Produk::find($validated['produk_id']);
        $produk->stok += $validated['jumlah'];
        $produk->save();

        BarangMasuk::create($validated);

        return redirect()->route('barang-masuk.index')->with('success', 'Penerimaan barang berhasil disimpan.');
    }

    public function destroy(BarangMasuk $barangMasuk)
    {
        $produk = $barangMasuk->produk;

        if (! $produk) {
            return redirect()->route('barang-masuk.index')->with('error', 'Produk terkait tidak ditemukan.');
        }

        $newStok = $produk->stok - $barangMasuk->jumlah;

        if ($newStok < 0) {
            return redirect()->route('barang-masuk.index')->with('error', 'Tidak bisa menghapus penerimaan: stok akan menjadi kurang dari 0.');
        }

        $produk->stok = $newStok;
        $produk->save();

        $barangMasuk->delete();

        return redirect()->route('barang-masuk.index')->with('success', 'Penerimaan barang berhasil dihapus.');
    }
}
