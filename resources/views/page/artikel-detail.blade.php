@extends('layouts.app')

@section('title', $artikel->judul)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <a href="{{ route('artikel.index') }}" class="btn btn-outline-secondary btn-sm mb-4">&larr; Kembali ke Artikel</a>
            <h1 class="mb-2">{{ $artikel->judul }}</h1>
            <p class="text-muted"><i class="bi bi-calendar3"></i> {{ $artikel->created_at->translatedFormat('d F Y') }} &middot; <i class="bi bi-person"></i> {{ $artikel->penulis }}</p>
            <img src="{{ $artikel->image_url }}" alt="{{ $artikel->judul }}" class="img-fluid rounded-4 shadow-sm w-100 mb-4" style="max-height:420px;object-fit:cover">
            <div class="artikel-body">{!! nl2br(e($artikel->isi)) !!}</div>
        </div>
    </div>

    @if ($lainnya->count())
        <h3 class="section-title mt-5 mb-4 text-center">Baca Juga</h3>
        <div class="row g-4">
            @foreach ($lainnya as $a)
                <div class="col-md-4">@include('page.partials.kartu-artikel', ['a' => $a])</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
