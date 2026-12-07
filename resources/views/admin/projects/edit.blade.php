@extends('admin.template')
@section('title', 'Edit Portofolio')
@section('content')
<div class="card border-0 shadow-sm"><div class="card-body">
    <form action="{{ route('admin.projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.projects._form')
        <div class="mt-4">
            <button type="submit" class="btn btn-rose"><i class="bi bi-save"></i> Simpan Perubahan</button>
            <a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div></div>
@endsection
