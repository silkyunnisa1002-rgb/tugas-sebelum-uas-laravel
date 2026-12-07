@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<div class="page-head">
    <div class="container">
        <h1>Galeri</h1>
        <p class="text-muted mb-0">Dokumentasi hasil rangkaian dan dekorasi kami</p>
    </div>
</div>
<div class="container py-5">
    <div class="row g-3">
        @forelse ($galeris as $g)
            <div class="col-6 col-lg-4">
                <div class="galeri-item">
                    <img src="{{ $g->image_url }}" alt="{{ $g->judul }}">
                    <div class="cap">{{ $g->judul }}<br><small class="fw-normal">{{ $g->keterangan }}</small></div>
                </div>
            </div>
        @empty
            <p class="text-center text-muted">Belum ada foto.</p>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-5">{{ $galeris->links() }}</div>
</div>
@endsection
