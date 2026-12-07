@extends('admin.template')
@section('title', 'Tambah Foto Galeri')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.galeri.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @include('admin.galeri._form')
        <div class="mt-4">
            <button type="submit" class="btn btn-rose"><i class="bi bi-save"></i> Simpan</button>
            <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div></div>
@endsection
