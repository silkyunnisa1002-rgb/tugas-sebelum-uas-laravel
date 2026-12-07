<?php

namespace App\Http\Controllers;

use App\Models\Artikel;
use App\Traits\UploadsImage;
use Illuminate\Http\Request;

class AdminArtikelController extends Controller
{
    use UploadsImage;

    private function rules(): array
    {
        return [
            'judul' => 'required|string|max:200',
            'penulis' => 'required|string|max:100',
            'isi' => 'required|string|min:20',
            'status' => 'required|in:publish,draft',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $artikels = Artikel::latest()->get();

        return view('admin.artikel.index', compact('artikels'));
    }

    public function create()
    {
        return view('admin.artikel.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['slug'] = Artikel::buatSlug($data['judul']);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'artikel');
        }

        Artikel::create($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil ditambahkan.');
    }

    public function edit(Artikel $artikel)
    {
        return view('admin.artikel.edit', compact('artikel'));
    }

    public function update(Request $request, Artikel $artikel)
    {
        $data = $request->validate($this->rules());
        $data['slug'] = Artikel::buatSlug($data['judul'], $artikel->id);

        if ($request->hasFile('gambar')) {
            $this->deleteImage($artikel->gambar);
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'artikel');
        } else {
            unset($data['gambar']);
        }

        $artikel->update($data);

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Artikel $artikel)
    {
        $this->deleteImage($artikel->gambar);
        $artikel->delete();

        return redirect()->route('admin.artikel.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
