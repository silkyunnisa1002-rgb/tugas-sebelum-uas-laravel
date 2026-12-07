@extends('layouts.app')

@section('title', $produk->nama)

@section('content')
<div class="container py-5">
    <a href="{{ route('produk.index') }}" class="btn btn-outline-secondary btn-sm mb-4">&larr; Kembali ke Produk</a>

    <div class="row g-5">
        <div class="col-md-6">
            <img src="{{ $produk->image_url }}" alt="{{ $produk->nama }}" class="img-fluid rounded-4 shadow w-100" style="max-height:520px;object-fit:cover">
        </div>
        <div class="col-md-6">
            <span class="tag">{{ $produk->kategori }}</span>
            <h1 class="mt-3 mb-2">{{ $produk->nama }}</h1>
            <p class="price fs-3">{{ $produk->harga_rupiah }}</p>
            <p class="lh-lg">{!! nl2br(e($produk->deskripsi)) !!}</p>

            <p class="mb-4">
                @if ($produk->status === 'tersedia' && $produk->stok > 0)
                    <span class="badge bg-success">Tersedia</span>
                    <small class="text-muted ms-2">Stok: {{ $produk->stok }}</small>
                @else
                    <span class="badge bg-secondary">Stok habis</span>
                @endif
            </p>

            @if ($profil->whatsapp)
                <a target="_blank" class="btn btn-rose btn-lg"
                   href="{{ $profil->wa_link }}?text={{ urlencode('Halo ' . $profil->nama_usaha . ', saya ingin memesan: ' . $produk->nama . ' (' . $produk->harga_rupiah . ')') }}">
                    <i class="bi bi-whatsapp"></i> Pesan via WhatsApp
                </a>
            @endif
        </div>
    </div>

    @if ($terkait->count())
        <h3 class="section-title mt-5 mb-4">Produk Terkait</h3>
        <div class="row g-4">
            @foreach ($terkait as $p)
                <div class="col-md-4">@include('page.partials.kartu-produk', ['p' => $p])</div>
            @endforeach
        </div>
    @endif
</div>
@endsection
