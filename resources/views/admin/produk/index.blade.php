@extends('admin.template')
@section('title', 'Kelola Produk')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Data Produk</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-rose"><i class="bi bi-plus-lg"></i> Tambah Data</a>
            <a href="{{ route('admin.produk.pdf') }}" class="btn btn-danger" target="_blank"><i class="bi bi-file-earmark-pdf"></i> Export PDF</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle w-100 datatable">
            <thead>
                <tr>
                    <th>No</th><th class="no-sort">Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th class="no-sort">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @foreach ($produks as $i => $p)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><img src="{{ $p->image_url }}" class="thumb-sm" alt=""></td>
                    <td>{{ $p->nama }}</td>
                    <td>{{ $p->kategori }}</td>
                    <td data-order="{{ $p->harga }}">{{ $p->harga_rupiah }}</td>
                    <td>{{ $p->stok }}</td>
                    <td><span class="badge {{ $p->status === 'tersedia' ? 'bg-success' : 'bg-secondary' }}">{{ ucfirst($p->status) }}</span></td>
                    <td class="text-nowrap">
                        <a href="{{ route('admin.produk.edit', $p->id) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.produk.destroy', $p->id) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Apakah ingin menghapus data ini?')">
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
