@extends('admin.template')
@section('title', 'Tambah Produk')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.produk._form')
        <div class="mt-4">
            <button type="submit" class="btn btn-rose"><i class="bi bi-save"></i> Simpan</button>
            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div></div>
@endsection
