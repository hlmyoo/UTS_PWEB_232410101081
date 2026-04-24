<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function index()
    {
        return view('login');
    }

    public function login(Request $request)
    {
        $username = $request->input('username');
        $password = $request->input('password');

        return redirect()->route('dashboard', ['username' => $username]);
    }

    public function dashboard(Request $request)
    {
        $username = $request->query('username', 'Guest');

        $stats = [
            ['label' => 'Total Produk',    'value' => 128,   'icon' => '📦'],
            ['label' => 'Kategori',        'value' => 8,     'icon' => '🗂️'],
            ['label' => 'Stok Menipis',    'value' => 5,     'icon' => '⚠️'],
            ['label' => 'Produk Terjual',  'value' => 1420,  'icon' => '🛒'],
        ];

        return view('dashboard', compact('username', 'stats'));
    }

    public function pengelolaan(Request $request)
    {
        $username = $request->query('username', 'Guest');

        $produk = [
            ['id' => 1, 'nama' => 'Sepatu', 'kategori' => 'Fashion', 'harga' => 8500000,  'stok' => 12, 'status' => 'Tersedia'],
            ['id' => 2, 'nama' => 'Baju',   'kategori' => 'Fashion',    'harga' => 150000,   'stok' => 50, 'status' => 'Tersedia'],
            ['id' => 3, 'nama' => 'Celana',     'kategori' => 'Fashion',   'harga' => 950000,   'stok' => 3,  'status' => 'Stok Tipis'],
            ['id' => 4, 'nama' => 'Ikat pinggang','kategori' => 'Fashion',       'harga' => 89000,    'stok' => 30, 'status' => 'Tersedia'],
            ['id' => 5, 'nama' => 'Jaket',  'kategori' => 'Fashion', 'harga' => 3200000,  'stok' => 7,  'status' => 'Tersedia'],
            ['id' => 6, 'nama' => 'Varsity',    'kategori' => 'Fashion',  'harga' => 450000,   'stok' => 0,  'status' => 'Habis'],
            ['id' => 7, 'nama' => 'Cardigan',    'kategori' => 'Fashion',   'harga' => 1750000,  'stok' => 4,  'status' => 'Stok Tipis'],
            ['id' => 8, 'nama' => 'Accesories', 'kategori' => 'Fashion',    'harga' => 48000,    'stok' => 100,'status' => 'Tersedia'],
        ];

        return view('pengelolaan', compact('username', 'produk'));
    }

    public function profile(Request $request)
    {
        $username = $request->query('username', 'Guest');

        $profile = [
            'nama_lengkap' => 'Admin ' . ucfirst($username),
            'username'     => $username,
            'email'        => $username . '@tokoku.com',
            'role'         => 'Administrator',
            'bergabung'    => 'Januari 2024',
            'telepon'      => '+62 812-3456-7890',
        ];

        $aktivitas = [
            ['aksi' => 'Menambah produk baru: Laptop Asus',     'waktu' => '2 jam lalu'],
            ['aksi' => 'Mengubah stok Sepatu Running Nike',     'waktu' => '5 jam lalu'],
            ['aksi' => 'Menghapus produk Tas Kulit Palsu',      'waktu' => '1 hari lalu'],
            ['aksi' => 'Login ke sistem',                       'waktu' => '1 hari lalu'],
            ['aksi' => 'Update harga Headphone Sony',           'waktu' => '3 hari lalu'],
        ];

        return view('profile', compact('username', 'profile', 'aktivitas'));
    }

    public function logout()
    {
        return redirect()->route('login');
    }
}
