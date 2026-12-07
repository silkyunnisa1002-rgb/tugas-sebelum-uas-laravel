<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\ProfilPerusahaan;
use App\Models\Produk;
use App\Models\Project;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $total = [
            'produk' => Produk::count(),
            'artikel' => Artikel::count(),
            'galeri' => Galeri::count(),
            'portofolio' => Project::count(),
            'profil' => ProfilPerusahaan::count(),
        ];

        $produkTerbaru = Produk::latest()->take(5)->get();
        $stokMenipis = Produk::where('stok', '<=', 5)->orderBy('stok')->take(5)->get();
        $nilaiStok = Produk::selectRaw('COALESCE(SUM(harga * stok), 0) as total')->value('total');
        $perKategori = Produk::selectRaw('kategori, COUNT(*) as jumlah')->groupBy('kategori')->pluck('jumlah', 'kategori');

        return view('admin.home', compact('total', 'produkTerbaru', 'stokMenipis', 'nilaiStok', 'perKategori'));
    }
}
