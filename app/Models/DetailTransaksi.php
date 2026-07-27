<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi';

    protected $fillable = [
        'transaksi_id',
        'produk_id',
        'ukuran_produk_id',
        'nama_produk',
        'nama_ukuran',
        'harga_produk',
        'harga_ukuran',
        'jumlah',
        'subtotal',
    ];

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    public function produk()
    {
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function ukuranProduk()
    {
        return $this->belongsTo(UkuranProduk::class, 'ukuran_produk_id');
    }

    public function toppings()
    {
        return $this->hasMany(DetailTransaksiTopping::class, 'detail_transaksi_id');
    }
}
