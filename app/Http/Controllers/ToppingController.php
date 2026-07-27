<?php

namespace App\Http\Controllers;

use App\Models\Topping;
use Illuminate\Http\Request;

class ToppingController extends Controller
{
    public function index()
    {
        $topping = Topping::orderBy('created_at', 'desc')->get();
        return view('admin.topping.index', compact('topping'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_topping' => 'required|string|max:255|unique:topping,nama_topping',
            'harga_tambahan' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_topping.required' => 'Nama topping wajib diisi.',
            'nama_topping.unique' => 'Nama topping sudah ada.',
            'harga_tambahan.required' => 'Harga tambahan wajib diisi.',
            'harga_tambahan.numeric' => 'Harga tambahan harus berupa angka.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        Topping::create($request->only('nama_topping', 'harga_tambahan', 'status'));

        return redirect()->route('admin.topping.index')
            ->with('success', 'Topping berhasil ditambahkan.');
    }

    public function update(Request $request, Topping $topping)
    {
        $request->validate([
            'nama_topping' => 'required|string|max:255|unique:topping,nama_topping,' . $topping->id,
            'harga_tambahan' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ], [
            'nama_topping.required' => 'Nama topping wajib diisi.',
            'nama_topping.unique' => 'Nama topping sudah ada.',
            'harga_tambahan.required' => 'Harga tambahan wajib diisi.',
            'harga_tambahan.numeric' => 'Harga tambahan harus berupa angka.',
            'status.required' => 'Status wajib dipilih.',
        ]);

        $topping->update($request->only('nama_topping', 'harga_tambahan', 'status'));

        return redirect()->route('admin.topping.index')
            ->with('success', 'Topping berhasil diperbarui.');
    }

    public function destroy(Topping $topping)
    {
        $topping->delete();

        return redirect()->route('admin.topping.index')
            ->with('success', 'Topping berhasil dihapus.');
    }
}
