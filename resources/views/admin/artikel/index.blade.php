@extends('admin.template')
@section('title', 'Kelola Artikel')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Artikel</h5>
        <a href="{{ route('admin.artikel.create') }}" class="btn btn-rose"><i class="bi bi-plus-lg"></i> Tambah Data</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100 datatable">
            <thead><tr><th>No</th><th class="no-sort">Gambar</th><th>Judul</th><th>Penulis</th><th>Status</th><th>Tanggal</th><th class="no-sort">Aksi</th></tr></thead>
            <tbody>
            @foreach ($artikels as $i => $a)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img src="{{ $a->image_url }}" class="thumb-sm" alt=""></td>
                    <td>{{ $a->judul }}</td>
                    <td>{{ $a->penulis }}</td>
                    <td><span class="badge {{ $a->status === 'publish' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($a->status) }}</span></td>
                    <td data-order="{{ $a->created_at->timestamp }}">{{ $a->created_at->translatedFormat('d M Y') }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.artikel.edit', $a->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.artikel.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah ingin menghapus data ini?')">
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
