<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\BarangMasuk;
use App\Models\BarangKeluar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        if (! auth()->check()) {
            $totalProduk = Produk::count();
            $totalStok = Produk::sum('stok');

            return view('dashboard_guest', compact(
                'totalProduk',
                'totalStok'
            ));
        }

        $totalProduk = Produk::count();
        $totalStok = Produk::sum('stok');
        $barangMasukBulanIni = BarangMasuk::whereMonth('created_at', now()->month)->sum('jumlah');
        $barangKeluarBulanIni = BarangKeluar::whereMonth('created_at', now()->month)->sum('jumlah');

        return view('dashboard', compact(
            'totalProduk',
            'totalStok',
            'barangMasukBulanIni',
            'barangKeluarBulanIni'
        ));
    }
}
