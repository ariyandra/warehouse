<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
    protected $table = 'barang_keluars';
    protected $fillable = [
        'produk_id',
        'jumlah',
        'tanggal_keluar',
        'keterangan',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }   
}
