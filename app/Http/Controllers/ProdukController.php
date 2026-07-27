<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use App\Models\UkuranProduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::with(['kategori', 'ukuran'])->orderBy('created_at', 'desc')->get();
        $kategori = Kategori::aktif()->get();
        return view('admin.produk.index', compact('produk', 'kategori'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|string|max:255',
            'harga_dasar' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:aktif,nonaktif',
            'ukuran' => 'required|array|min:1',
            'ukuran.*.nama_ukuran' => 'required|string|max:255',
            'ukuran.*.tambahan_harga' => 'required|numeric|min:0',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga_dasar.required' => 'Harga dasar wajib diisi.',
            'harga_dasar.numeric' => 'Harga dasar harus berupa angka.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'ukuran.required' => 'Ukuran produk wajib diisi.',
            'ukuran.min' => 'Minimal satu ukuran produk.',
        ]);

        $data = $request->only('kategori_id', 'nama_produk', 'harga_dasar', 'status');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk = Produk::create($data);

        // Simpan ukuran
        foreach ($request->ukuran as $ukuran) {
            $produk->ukuran()->create([
                'nama_ukuran' => $ukuran['nama_ukuran'],
                'tambahan_harga' => $ukuran['tambahan_harga'],
            ]);
        }

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        $produk->load('ukuran');
        $kategori = Kategori::aktif()->get();
        return view('admin.produk.edit', compact('produk', 'kategori'));
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kategori_id' => 'required|exists:kategori,id',
            'nama_produk' => 'required|string|max:255',
            'harga_dasar' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:aktif,nonaktif',
            'ukuran' => 'required|array|min:1',
            'ukuran.*.nama_ukuran' => 'required|string|max:255',
            'ukuran.*.tambahan_harga' => 'required|numeric|min:0',
        ], [
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'harga_dasar.required' => 'Harga dasar wajib diisi.',
            'harga_dasar.numeric' => 'Harga dasar harus berupa angka.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
            'ukuran.required' => 'Ukuran produk wajib diisi.',
            'ukuran.min' => 'Minimal satu ukuran produk.',
        ]);

        $data = $request->only('kategori_id', 'nama_produk', 'harga_dasar', 'status');

        if ($request->hasFile('foto')) {
            // Hapus foto lama
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }
            $data['foto'] = $request->file('foto')->store('produk', 'public');
        }

        $produk->update($data);

        // Update ukuran - hapus semua lalu buat ulang
        $produk->ukuran()->delete();
        foreach ($request->ukuran as $ukuran) {
            $produk->ukuran()->create([
                'nama_ukuran' => $ukuran['nama_ukuran'],
                'tambahan_harga' => $ukuran['tambahan_harga'],
            ]);
        }

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        if ($produk->foto) {
            Storage::disk('public')->delete($produk->foto);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk berhasil dihapus.');
    }
}
