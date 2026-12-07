<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Traits\UploadsImage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/** Kelola PORTOFOLIO (tabel projects). */
class AdminProjectController extends Controller
{
    use UploadsImage;

    private function rules(): array
    {
        return [
            'title' => 'required|string|max:150',
            'description' => 'required|string|max:1000',
            'teknologi' => 'required|string|max:150',
            'status' => 'required|string|max:50',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ];
    }

    public function index()
    {
        $projects = Project::latest()->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $data['image'] = $this->uploadImage($request->file('image'), 'portofolio');
        }

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.projects.edit', $id);
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);

        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, string $id)
    {
        $project = Project::findOrFail($id);
        $data = $request->validate($this->rules());

        if ($request->hasFile('image')) {
            $this->deleteImage($project->image);
            $data['image'] = $this->uploadImage($request->file('image'), 'portofolio');
        } else {
            unset($data['image']);
        }

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);

        $this->deleteImage($project->image);
        $project->delete();

        return redirect()
            ->route('admin.projects.index')
            ->with('success', 'Portofolio berhasil dihapus');
    }

    public function exportPDF()
    {
        $projects = Project::all();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'))
            ->setPaper('a4', 'landscape');

        return $pdf->stream('portofolio.pdf');
    }
}
