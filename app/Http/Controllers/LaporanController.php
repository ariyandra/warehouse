<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laporan;
use App\Models\Produk;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
class LaporanController extends Controller
{
    public function stok(){
        return view('laporan.stok', ['produks' => Produk::all()]);
    }

    public function transaksi(){
        return view('laporan.transaksi', [
            'barangMasuks' => BarangMasuk::with('produk')->get(),
            'barangKeluars' => BarangKeluar::with('produk')->get(),
        ]);
    }
}
