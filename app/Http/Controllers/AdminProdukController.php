<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Traits\UploadsImage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminProdukController extends Controller
{
    use UploadsImage;

    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:150',
            'kategori' => 'required|string|in:' . implode(',', Produk::KATEGORI),
            'harga' => 'required|integer|min:0|max:100000000',
            'stok' => 'required|integer|min:0|max:100000',
            'deskripsi' => 'nullable|string|max:2000',
            'status' => 'required|in:tersedia,habis',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $produks = Produk::latest()->get();

        return view('admin.produk.index', compact('produks'));
    }

    public function create()
    {
        return view('admin.produk.create', ['kategoriList' => Produk::KATEGORI]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'produk');
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Produk $produk)
    {
        return view('admin.produk.edit', ['produk' => $produk, 'kategoriList' => Produk::KATEGORI]);
    }

    public function update(Request $request, Produk $produk)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $this->deleteImage($produk->gambar);
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'produk');
        } else {
            unset($data['gambar']);
        }

        $produk->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Produk $produk)
    {
        $this->deleteImage($produk->gambar);
        $produk->delete();

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    /** Laporan PDF data produk */
    public function exportPdf(Request $request)
    {
        $produks = Produk::query()
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori', $request->kategori))
            ->orderBy('kategori')
            ->orderBy('nama')
            ->get();

        $pdf = Pdf::loadView('admin.produk.pdf', [
            'produks' => $produks,
            'kategori' => $request->kategori,
        ])->setPaper('a4', 'landscape');

        return $pdf->stream('laporan-produk.pdf');
    }
}
