<?php

namespace Database\Seeders;

use App\Models\Pengguna;
use App\Models\Kategori;
use App\Models\Produk;
use App\Models\UkuranProduk;
use App\Models\Topping;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat Admin
        Pengguna::create([
            'nama' => 'Administrator',
            'email' => 'admin@kasir.com',
            'password' => 'password',
            'peran' => 'admin',
            'status' => 'aktif',
        ]);

        // Buat Kasir
        Pengguna::create([
            'nama' => 'Kasir 1',
            'email' => 'kasir@kasir.com',
            'password' => 'password',
            'peran' => 'kasir',
            'status' => 'aktif',
        ]);

        // Kategori
        $minuman = Kategori::create(['nama_kategori' => 'Minuman', 'status' => 'aktif']);
        $makanan = Kategori::create(['nama_kategori' => 'Makanan', 'status' => 'aktif']);
        $snack = Kategori::create(['nama_kategori' => 'Snack', 'status' => 'aktif']);
        $dessert = Kategori::create(['nama_kategori' => 'Dessert', 'status' => 'aktif']);

        // Produk Minuman
        $produkData = [
            ['kategori' => $minuman, 'nama' => 'Americano', 'harga' => 18000],
            ['kategori' => $minuman, 'nama' => 'Caffe Latte', 'harga' => 22000],
            ['kategori' => $minuman, 'nama' => 'Cappuccino', 'harga' => 22000],
            ['kategori' => $minuman, 'nama' => 'Matcha Latte', 'harga' => 25000],
            ['kategori' => $minuman, 'nama' => 'Thai Tea', 'harga' => 18000],
            ['kategori' => $minuman, 'nama' => 'Taro Milk', 'harga' => 20000],
            ['kategori' => $minuman, 'nama' => 'Coklat', 'harga' => 20000],
            ['kategori' => $makanan, 'nama' => 'Nasi Goreng', 'harga' => 25000],
            ['kategori' => $makanan, 'nama' => 'Mie Goreng', 'harga' => 22000],
            ['kategori' => $makanan, 'nama' => 'Roti Bakar', 'harga' => 15000],
            ['kategori' => $snack, 'nama' => 'French Fries', 'harga' => 18000],
            ['kategori' => $snack, 'nama' => 'Cireng', 'harga' => 12000],
            ['kategori' => $dessert, 'nama' => 'Pancake', 'harga' => 20000],
            ['kategori' => $dessert, 'nama' => 'Waffle', 'harga' => 22000],
        ];

        foreach ($produkData as $p) {
            $produk = Produk::create([
                'kategori_id' => $p['kategori']->id,
                'nama_produk' => $p['nama'],
                'harga_dasar' => $p['harga'],
                'status' => 'aktif',
            ]);

            // Setiap produk punya ukuran Kecil dan Besar
            UkuranProduk::create([
                'produk_id' => $produk->id,
                'nama_ukuran' => 'Kecil',
                'tambahan_harga' => 0,
            ]);

            UkuranProduk::create([
                'produk_id' => $produk->id,
                'nama_ukuran' => 'Besar',
                'tambahan_harga' => 5000,
            ]);
        }

        // Topping
        Topping::create(['nama_topping' => 'Boba', 'harga_tambahan' => 5000, 'status' => 'aktif']);
        Topping::create(['nama_topping' => 'Whipped Cream', 'harga_tambahan' => 3000, 'status' => 'aktif']);
        Topping::create(['nama_topping' => 'Keju', 'harga_tambahan' => 4000, 'status' => 'aktif']);
        Topping::create(['nama_topping' => 'Oreo', 'harga_tambahan' => 4000, 'status' => 'aktif']);
    }
}
