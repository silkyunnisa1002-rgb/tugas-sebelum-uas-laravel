<?php

namespace App\Http\Controllers;

use App\Models\ProfilPerusahaan;
use App\Traits\UploadsImage;
use Illuminate\Http\Request;

class AdminProfilController extends Controller
{
    use UploadsImage;

    private function rules(): array
    {
        return [
            'nama_usaha' => 'required|string|max:150',
            'tagline' => 'nullable|string|max:200',
            'tentang' => 'required|string|max:3000',
            'visi' => 'nullable|string|max:1000',
            'misi' => 'nullable|string|max:2000',
            'alamat' => 'required|string|max:255',
            'telepon' => 'required|string|max:30',
            'whatsapp' => 'nullable|string|max:20',
            'email' => 'required|email|max:150',
            'instagram' => 'nullable|string|max:100',
            'jam_operasional' => 'nullable|string|max:150',
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $profils = ProfilPerusahaan::latest()->get();

        return view('admin.profil.index', compact('profils'));
    }

    public function create()
    {
        return view('admin.profil.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'profil');
        }

        ProfilPerusahaan::create($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil disimpan.');
    }

    public function edit(ProfilPerusahaan $profil)
    {
        // catatan: jangan pakai nama variabel $profil di view (dipakai global untuk navbar/footer)
        return view('admin.profil.edit', ['dataProfil' => $profil]);
    }

    public function update(Request $request, ProfilPerusahaan $profil)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('gambar')) {
            $this->deleteImage($profil->gambar);
            $data['gambar'] = $this->uploadImage($request->file('gambar'), 'profil');
        } else {
            unset($data['gambar']);
        }

        $profil->update($data);

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy(ProfilPerusahaan $profil)
    {
        $this->deleteImage($profil->gambar);
        $profil->delete();

        return redirect()->route('admin.profil.index')->with('success', 'Profil perusahaan berhasil dihapus.');
    }
}
