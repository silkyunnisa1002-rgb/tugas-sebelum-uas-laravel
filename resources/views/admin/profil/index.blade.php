@extends('admin.template')
@section('title', 'Profil Perusahaan')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Profil Perusahaan</h5>
        <a href="{{ route('admin.profil.create') }}" class="btn btn-rose"><i class="bi bi-plus-lg"></i> Tambah Data</a>
    </div>
    <p class="text-muted small">Website menampilkan profil yang paling pertama dibuat.</p>
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100">
            <thead><tr><th>No</th><th>Foto</th><th>Nama Usaha</th><th>Tagline</th><th>Telepon</th><th>Email</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse ($profils as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img src="{{ $p->image_url }}" class="thumb-sm" alt=""></td>
                    <td>{{ $p->nama_usaha }}</td>
                    <td>{{ $p->tagline }}</td>
                    <td>{{ $p->telepon }}</td>
                    <td>{{ $p->email }}</td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.profil.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.profil.destroy', $p->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah ingin menghapus data ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Belum ada profil. Klik "Tambah Data".</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div></div>
@endsection
