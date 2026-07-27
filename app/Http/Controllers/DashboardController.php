<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Produk;
use App\Models\Topping;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function admin()
    {
        $totalProduk = Produk::count();
        $totalKategori = Kategori::count();
        $totalTopping = Topping::count();

        $hariIni = Carbon::today();
        $bulanIni = Carbon::now()->startOfMonth();

        $totalTransaksiHariIni = Transaksi::whereDate('tanggal_transaksi', $hariIni)->count();
        $pendapatanHariIni = Transaksi::whereDate('tanggal_transaksi', $hariIni)->sum('total_bayar');
        $pendapatanBulanIni = Transaksi::where('tanggal_transaksi', '>=', $bulanIni)->sum('total_bayar');

        $transaksiTerbaru = Transaksi::with('pengguna')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Data grafik penjualan 7 hari terakhir
        $grafikPenjualan = [];
        for ($i = 6; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $grafikPenjualan[] = [
                'tanggal' => $tanggal->format('d M'),
                'total' => Transaksi::whereDate('tanggal_transaksi', $tanggal)->sum('total_bayar'),
                'jumlah' => Transaksi::whereDate('tanggal_transaksi', $tanggal)->count(),
            ];
        }

        return view('admin.dashboard', compact(
            'totalProduk',
            'totalKategori',
            'totalTopping',
            'totalTransaksiHariIni',
            'pendapatanHariIni',
            'pendapatanBulanIni',
            'transaksiTerbaru',
            'grafikPenjualan'
        ));
    }

    public function kasir()
    {
        return redirect()->route('kasir.transaksi');
    }
}
