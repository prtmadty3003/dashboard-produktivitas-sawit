<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produksi extends Model
{
    protected $fillable = [
    'nama_blok', 'tanggal_panen', 'berat_tonase', 
    'jumlah_janjang', 'jenis_produk', 'status_verifikasi', 'catatan_manager'
];
}
