<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksiTopping extends Model
{
    use HasFactory;

    protected $table = 'detail_transaksi_topping';

    protected $fillable = [
        'detail_transaksi_id',
        'topping_id',
        'nama_topping',
        'harga_topping',
    ];

    public function detailTransaksi()
    {
        return $this->belongsTo(DetailTransaksi::class, 'detail_transaksi_id');
    }

    public function topping()
    {
        return $this->belongsTo(Topping::class, 'topping_id');
    }
}
