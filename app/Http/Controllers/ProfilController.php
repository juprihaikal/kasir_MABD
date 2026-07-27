<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfilController extends Controller
{
    public function index()
    {
        return view('profil.index');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email,' . $user->id,
            'password_lama' => 'nullable|string',
            'password_baru' => 'nullable|string|min:6',
        ]);

        $user->nama = $request->nama;
        $user->email = $request->email;

        if ($request->filled('password_baru')) {
            if (!Hash::check($request->password_lama, $user->password)) {
                return back()->with('error', 'Password lama tidak cocok.');
            }
            $user->password = $request->password_baru;
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
