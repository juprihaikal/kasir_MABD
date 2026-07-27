<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\Topping;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\DetailTransaksiTopping;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['kategori', 'ukuran'])->aktif()
            ->whereHas('kategori', fn($q) => $q->aktif())
            ->get();
        $kategori = Kategori::aktif()->get();
        $topping = Topping::aktif()->get();

        return view('kasir.transaksi', compact('produk', 'kategori', 'topping'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'items' => 'required|array|min:1',
            'items.*.produk_id' => 'required|exists:produk,id',
            'items.*.ukuran_produk_id' => 'required|exists:ukuran_produk,id',
            'items.*.nama_ukuran' => 'nullable|string',
            'items.*.jumlah' => 'required|integer|min:1',
            'items.*.topping_ids' => 'nullable|array',
            'metode_pembayaran' => 'required|in:cash,qris',
            'nominal_bayar' => 'nullable|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            $totalBayar = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $produk = Produk::findOrFail($item['produk_id']);
                $ukuran = $produk->ukuran()->findOrFail($item['ukuran_produk_id']);
                $jumlah = $item['jumlah'];

                $hargaTopping = 0;
                $toppingData = [];

                if (!empty($item['topping_ids'])) {
                    $toppings = Topping::whereIn('id', $item['topping_ids'])->aktif()->get();
                    foreach ($toppings as $t) {
                        $hargaTopping += $t->harga_tambahan;
                        $toppingData[] = [
                            'topping_id' => $t->id,
                            'nama_topping' => $t->nama_topping,
                            'harga_topping' => $t->harga_tambahan,
                        ];
                    }
                }

                $subtotal = ($produk->harga_dasar + $ukuran->tambahan_harga + $hargaTopping) * $jumlah;
                $totalBayar += $subtotal;

                $itemsData[] = [
                    'produk_id' => $produk->id,
                    'ukuran_produk_id' => $ukuran->id,
                    'nama_produk' => $produk->nama_produk,
                    'nama_ukuran' => $item['nama_ukuran'] ?? $ukuran->nama_ukuran,
                    'harga_produk' => $produk->harga_dasar,
                    'harga_ukuran' => $ukuran->tambahan_harga,
                    'jumlah' => $jumlah,
                    'subtotal' => $subtotal,
                    'toppings' => $toppingData,
                ];
            }

            $nominalBayar = $request->metode_pembayaran === 'cash' ? $request->nominal_bayar : $totalBayar;

            if ($request->metode_pembayaran === 'cash' && $nominalBayar < $totalBayar) {
                return response()->json(['error' => 'Nominal bayar kurang dari total transaksi.'], 422);
            }

            $kembalian = $request->metode_pembayaran === 'cash' ? $nominalBayar - $totalBayar : 0;

            $transaksi = Transaksi::create([
                'nomor_transaksi' => Transaksi::generateNomorTransaksi(),
                'pengguna_id' => auth()->id(),
                'tanggal_transaksi' => Carbon::now(),
                'metode_pembayaran' => $request->metode_pembayaran,
                'total_bayar' => $totalBayar,
                'nominal_bayar' => $nominalBayar,
                'kembalian' => $kembalian,
            ]);

            foreach ($itemsData as $itemData) {
                $toppings = $itemData['toppings'];
                unset($itemData['toppings']);

                $detail = $transaksi->detailTransaksi()->create($itemData);

                foreach ($toppings as $topping) {
                    $detail->toppings()->create($topping);
                }
            }

            DB::commit();

            $transaksi->load('detailTransaksi.toppings', 'pengguna');

            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'transaksi' => $transaksi,
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        }
    }

    public function riwayat(Request $request)
    {
        $query = Transaksi::with('pengguna');

        if (auth()->user()->isKasir()) {
            $query->where('pengguna_id', auth()->id());
        }

        if ($request->filled('search')) {
            $query->where('nomor_transaksi', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('tanggal_dari')) {
            $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_sampai);
        }

        $transaksi = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('kasir.riwayat', compact('transaksi'));
    }

    public function detail(Transaksi $transaksi)
    {
        if (auth()->user()->isKasir() && $transaksi->pengguna_id !== auth()->id()) {
            abort(403);
        }

        $transaksi->load('detailTransaksi.toppings', 'pengguna');
        return response()->json($transaksi);
    }

    public function cetakStruk(Transaksi $transaksi)
    {
        $transaksi->load('detailTransaksi.toppings', 'pengguna');
        return view('kasir.struk', compact('transaksi'));
    }
}
