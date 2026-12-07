@extends('admin.template')
@section('title', 'Kelola Portofolio')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Portofolio</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.projects.create') }}" class="btn btn-rose"><i class="bi bi-plus-lg"></i> Tambah Data</a>
            <a href="{{ route('admin.project.pdf') }}" class="btn btn-danger" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100 datatable" id="tb-project">
            <thead><tr><th>No</th><th class="no-sort">Gambar</th><th>Judul</th><th>Deskripsi</th><th>Bunga / Tema</th><th>Status</th><th class="no-sort">Aksi</th></tr></thead>
            <tbody>
            @foreach ($projects as $index => $project)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td><img src="{{ $project->image_url }}" class="thumb-sm" alt=""></td>
                    <td>{{ $project->title }}</td>
                    <td>{{ \Illuminate\Support\Str::limit($project->description, 70) }}</td>
                    <td>{{ $project->teknologi }}</td>
                    <td><span class="badge {{ $project->status == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $project->status }}</span></td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.projects.edit', $project->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.projects.destroy', $project->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div></div>
@endsection
