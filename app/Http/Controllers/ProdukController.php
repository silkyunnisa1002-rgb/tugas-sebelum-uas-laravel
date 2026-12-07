<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $produks = Produk::query()
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori', $request->kategori))
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%' . $request->q . '%'))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('page.produk', ['produks' => $produks, 'kategoriList' => Produk::KATEGORI]);
    }

    public function show(string $id)
    {
        $produk = Produk::findOrFail($id);
        $terkait = Produk::where('kategori', $produk->kategori)->where('id', '!=', $produk->id)->take(3)->get();

        return view('page.produk-detail', compact('produk', 'terkait'));
    }
}
