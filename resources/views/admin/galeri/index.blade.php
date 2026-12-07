@extends('admin.template')
@section('title', 'Kelola Galeri')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Galeri</h5>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-rose"><i class="bi bi-plus-lg"></i> Tambah Data</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100 datatable">
            <thead><tr><th>No</th><th class="no-sort">Foto</th><th>Judul</th><th>Keterangan</th><th class="no-sort">Aksi</th></tr></thead>
            <tbody>
            @foreach ($galeris as $i => $g)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img src="{{ $g->image_url }}" class="thumb-sm" alt=""></td>
                    <td>{{ $g->judul }}</td>
                    <td>{{ $g->keterangan }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.galeri.edit', $g->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah ingin menghapus data ini?')">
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
