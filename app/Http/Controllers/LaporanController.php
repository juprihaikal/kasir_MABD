<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $tipe = $request->get('tipe', 'harian');
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $dari = $request->get('dari', Carbon::today()->subDays(7)->format('Y-m-d'));
        $sampai = $request->get('sampai', Carbon::today()->format('Y-m-d'));

        $query = Transaksi::with('detailTransaksi.toppings');

        if ($tipe === 'harian') {
            $query->whereDate('tanggal_transaksi', $tanggal);
            $judul = 'Laporan Harian - ' . Carbon::parse($tanggal)->format('d M Y');
        } elseif ($tipe === 'bulanan') {
            $tahun = substr($bulan, 0, 4);
            $bln = substr($bulan, 5, 2);
            $query->whereYear('tanggal_transaksi', $tahun)->whereMonth('tanggal_transaksi', $bln);
            $judul = 'Laporan Bulanan - ' . Carbon::parse($bulan . '-01')->format('F Y');
        } else {
            $query->whereDate('tanggal_transaksi', '>=', $dari)->whereDate('tanggal_transaksi', '<=', $sampai);
            $judul = 'Laporan ' . Carbon::parse($dari)->format('d M Y') . ' - ' . Carbon::parse($sampai)->format('d M Y');
        }

        $transaksi = $query->orderBy('tanggal_transaksi', 'desc')->get();
        $jumlahTransaksi = $transaksi->count();
        $totalPendapatan = $transaksi->sum('total_bayar');

        // Produk terlaris
        $detailIds = $transaksi->pluck('id');
        $produkTerlaris = DetailTransaksi::whereIn('transaksi_id', $detailIds)
            ->select('nama_produk', DB::raw('SUM(jumlah) as total_terjual'))
            ->groupBy('nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        // Metode pembayaran
        $metodePembayaran = $transaksi->groupBy('metode_pembayaran')->map->count();

        return view('admin.laporan.index', compact(
            'tipe', 'tanggal', 'bulan', 'dari', 'sampai',
            'transaksi', 'jumlahTransaksi', 'totalPendapatan',
            'produkTerlaris', 'metodePembayaran', 'judul'
        ));
    }

    public function cetak(Request $request)
    {
        $tipe = $request->get('tipe', 'harian');
        $tanggal = $request->get('tanggal', Carbon::today()->format('Y-m-d'));
        $bulan = $request->get('bulan', Carbon::now()->format('Y-m'));
        $dari = $request->get('dari', Carbon::today()->subDays(7)->format('Y-m-d'));
        $sampai = $request->get('sampai', Carbon::today()->format('Y-m-d'));

        $query = Transaksi::with('detailTransaksi.toppings', 'pengguna');

        if ($tipe === 'harian') {
            $query->whereDate('tanggal_transaksi', $tanggal);
            $judul = 'Laporan Harian - ' . Carbon::parse($tanggal)->format('d M Y');
        } elseif ($tipe === 'bulanan') {
            $tahun = substr($bulan, 0, 4);
            $bln = substr($bulan, 5, 2);
            $query->whereYear('tanggal_transaksi', $tahun)->whereMonth('tanggal_transaksi', $bln);
            $judul = 'Laporan Bulanan - ' . Carbon::parse($bulan . '-01')->format('F Y');
        } else {
            $query->whereDate('tanggal_transaksi', '>=', $dari)->whereDate('tanggal_transaksi', '<=', $sampai);
            $judul = 'Laporan ' . Carbon::parse($dari)->format('d M Y') . ' - ' . Carbon::parse($sampai)->format('d M Y');
        }

        $transaksi = $query->orderBy('tanggal_transaksi', 'desc')->get();
        $jumlahTransaksi = $transaksi->count();
        $totalPendapatan = $transaksi->sum('total_bayar');

        $detailIds = $transaksi->pluck('id');
        $produkTerlaris = DetailTransaksi::whereIn('transaksi_id', $detailIds)
            ->select('nama_produk', DB::raw('SUM(jumlah) as total_terjual'))
            ->groupBy('nama_produk')
            ->orderByDesc('total_terjual')
            ->limit(5)
            ->get();

        $metodePembayaran = $transaksi->groupBy('metode_pembayaran')->map->count();

        return view('admin.laporan.cetak', compact(
            'transaksi', 'jumlahTransaksi', 'totalPendapatan',
            'produkTerlaris', 'metodePembayaran', 'judul'
        ));
    }
}
