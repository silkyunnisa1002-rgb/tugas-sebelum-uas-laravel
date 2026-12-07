<?php

namespace App\Http\Controllers;

use App\Models\Artikel;

class ArtikelController extends Controller
{
    public function index()
    {
        $artikels = Artikel::where('status', 'publish')->latest()->paginate(6);

        return view('page.artikel', compact('artikels'));
    }

    public function show(string $slug)
    {
        $artikel = Artikel::where('slug', $slug)->where('status', 'publish')->firstOrFail();
        $lainnya = Artikel::where('status', 'publish')->where('id', '!=', $artikel->id)->latest()->take(3)->get();

        return view('page.artikel-detail', compact('artikel', 'lainnya'));
    }
}
