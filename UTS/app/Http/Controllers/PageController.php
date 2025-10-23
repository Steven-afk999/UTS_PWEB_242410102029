<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    // Halaman Login
    public function login()
    {
        return view('login');
    }

    // Proses Login
    public function doLogin(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        if ($username && $password) {
            return redirect()->route('dashboard', ['username' => $username]);
        }

        return redirect()->back()->with('error', 'Username atau password tidak boleh kosong!');
    }

    // Dashboard
    public function dashboard(Request $request)
    {
        $username = $request->query('username');
        return view('dashboard', compact('username'));
    }

    // Pengelolaan Produk
    public function pengelolaan()
    {
        $produk = [
            ['id' => 1, 'nama' => 'Genshin Impact Crystals', 'harga' => 150000, 'stok' => 10],
            ['id' => 2, 'nama' => 'Valorant Points', 'harga' => 100000, 'stok' => 20],
            ['id' => 3, 'nama' => 'Mobile Legends Diamonds', 'harga' => 75000, 'stok' => 15],
            ['id' => 4, 'nama' => 'PUBG UC', 'harga' => 120000, 'stok' => 8],
        ];
        return view('pengelolaan', compact('produk'));
    }

    // Profile Admin
    public function profile(Request $request)
    {
        $username = $request->query('username');
        return view('profile', compact('username'));
    }
}
