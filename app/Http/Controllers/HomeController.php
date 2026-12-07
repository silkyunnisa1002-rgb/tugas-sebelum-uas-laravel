<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Models\Galeri;
use App\Models\Produk;

class HomeController extends Controller
{
    public function index()
    {
        return view('page.home', [
            'produkUnggulan' => Produk::where('status', 'tersedia')->latest()->take(6)->get(),
            'artikelTerbaru' => Artikel::where('status', 'publish')->latest()->take(3)->get(),
            'galeriPreview' => Galeri::latest()->take(6)->get(),
        ]);
    }
}
