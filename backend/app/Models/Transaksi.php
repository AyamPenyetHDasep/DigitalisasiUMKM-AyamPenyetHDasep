<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $fillable = [
    'kode_pesanan',
    'nama_menu',
    'jumlah',
    'harga_satuan',
    'total_harga',
    'tanggal_transaksi',
    'waktu_transaksi',
    'metode_pembayaran',
 ];
}
