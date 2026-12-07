@extends('layouts.app')

@section('title', 'Beranda')

@section('content')

{{-- HERO --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <span class="badge-soft d-inline-block mb-3"><i class="bi bi-stars"></i> Bunga segar setiap hari</span>
                <h1 class="mb-3">{{ $profil->tagline }}</h1>
                <p class="lead mb-4">{{ \Illuminate\Support\Str::limit($profil->tentang, 150) }}</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('produk.index') }}" class="btn btn-rose btn-lg">Lihat Produk</a>
                    @if ($profil->whatsapp)
                        <a href="{{ $profil->wa_link }}" target="_blank" class="btn btn-outline-rose btn-lg">
                            <i class="bi bi-whatsapp"></i> Pesan Sekarang
                        </a>
                    @endif
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <img src="{{ $profil->image_url }}" alt="{{ $profil->nama_usaha }}" class="hero-img">
            </div>
        </div>
    </div>
</section>

{{-- KEUNGGULAN --}}
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Kenapa Memilih Kami?</h2>
            <div class="title-line"></div>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-flower2"></i></div>
                    <h5>Bunga Selalu Segar</h5>
                    <p class="text-muted mb-0">Kami memilih bunga baru setiap pagi langsung dari petani agar tahan lama.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-brush"></i></div>
                    <h5>Desain Custom</h5>
                    <p class="text-muted mb-0">Request warna, tema, dan kartu ucapan sesuai momen spesialmu.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-box">
                    <div class="feature-icon"><i class="bi bi-truck"></i></div>
                    <h5>Pengiriman Tepat Waktu</h5>
                    <p class="text-muted mb-0">Antar langsung ke alamat tujuan, aman dan rapi sampai di tangan penerima.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PRODUK UNGGULAN --}}
<section class="section bg-blush">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Produk Unggulan</h2>
            <div class="title-line"></div>
            <p class="section-sub mt-3">Pilihan rangkaian bunga favorit pelanggan kami</p>
        </div>
        <div class="row g-4">
            @forelse ($produkUnggulan as $p)
                <div class="col-md-6 col-lg-4">
                    @include('page.partials.kartu-produk', ['p' => $p])
                </div>
            @empty
                <p class="text-center text-muted">Belum ada produk.</p>
            @endforelse
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('produk.index') }}" class="btn btn-outline-rose">Lihat Semua Produk <i class="bi bi-arrow-right"></i></a>
        </div>
    </div>
</section>

{{-- TENTANG --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6">
                <h2 class="section-title mb-3">Tentang {{ $profil->nama_usaha }}</h2>
                <p>{!! nl2br(e(\Illuminate\Support\Str::limit($profil->tentang, 380))) !!}</p>
                <a href="{{ route('about') }}" class="btn btn-rose">Selengkapnya</a>
            </div>
            <div class="col-lg-6">
                <div class="row g-3">
                    <div class="col-6"><div class="feature-box"><h3 class="price mb-0">{{ \App\Models\Produk::count() }}+</h3><small class="text-muted">Pilihan Produk</small></div></div>
                    <div class="col-6"><div class="feature-box"><h3 class="price mb-0">{{ \App\Models\Project::count() }}+</h3><small class="text-muted">Proyek Dekorasi</small></div></div>
                    <div class="col-12"><div class="feature-box"><i class="bi bi-clock text-danger fs-3"></i><p class="mb-0 mt-1">{{ $profil->jam_operasional }}</p></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- GALERI --}}
@if ($galeriPreview->count())
<section class="section bg-blush">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri Kami</h2>
            <div class="title-line"></div>
        </div>
        <div class="row g-3">
            @foreach ($galeriPreview as $g)
                <div class="col-6 col-lg-4">
                    <div class="galeri-item">
                        <img src="{{ $g->image_url }}" alt="{{ $g->judul }}">
                        <div class="cap">{{ $g->judul }}</div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-center mt-5">
            <a href="{{ route('galeri.index') }}" class="btn btn-outline-rose">Lihat Galeri Lengkap</a>
        </div>
    </div>
</section>
@endif

{{-- ARTIKEL --}}
@if ($artikelTerbaru->count())
<section class="section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Artikel &amp; Tips</h2>
            <div class="title-line"></div>
        </div>
        <div class="row g-4">
            @foreach ($artikelTerbaru as $a)
                <div class="col-md-4">
                    @include('page.partials.kartu-artikel', ['a' => $a])
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- CTA --}}
<section class="pb-5">
    <div class="container">
        <div class="cta">
            <h2 class="mb-2">Siap Memesan Bunga Spesialmu?</h2>
            <p class="mb-4">Konsultasi gratis, kami bantu pilihkan rangkaian yang paling pas.</p>
            <a href="{{ $profil->wa_link }}" target="_blank" class="btn btn-light btn-lg rounded-pill px-5">
                <i class="bi bi-whatsapp text-success"></i> Chat WhatsApp
            </a>
        </div>
    </div>
</section>

@endsection
