@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="page-head">
    <div class="container">
        <h1>Tentang {{ $profil->nama_usaha }}</h1>
        <p class="text-muted mb-0">{{ $profil->tagline }}</p>
    </div>
</div>

<div class="container py-5">
    <div class="row g-5 align-items-center mb-5">
        <div class="col-md-5">
            <img src="{{ $profil->image_url }}" alt="{{ $profil->nama_usaha }}" class="img-fluid rounded-4 shadow w-100">
        </div>
        <div class="col-md-7">
            <h2 class="section-title">Cerita Kami</h2>
            <p class="lh-lg">{!! nl2br(e($profil->tentang)) !!}</p>
        </div>
    </div>

    <div class="row g-4 mb-5">
        <div class="col-md-6">
            <div class="feature-box text-start">
                <h4 class="section-title"><i class="bi bi-eye"></i> Visi</h4>
                <p class="mb-0">{{ $profil->visi ?: '-' }}</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="feature-box text-start">
                <h4 class="section-title"><i class="bi bi-bullseye"></i> Misi</h4>
                @if (count($profil->misi_list))
                    <ul class="mb-0">
                        @foreach ($profil->misi_list as $m)
                            <li>{{ $m }}</li>
                        @endforeach
                    </ul>
                @else
                    <p class="mb-0">-</p>
                @endif
            </div>
        </div>
    </div>

    <div class="bg-blush rounded-4 p-4 p-md-5">
        <h3 class="section-title mb-4">Informasi Kontak</h3>
        <div class="row g-3">
            <div class="col-md-6"><i class="bi bi-geo-alt text-danger"></i> {{ $profil->alamat }}</div>
            <div class="col-md-6"><i class="bi bi-telephone text-danger"></i> {{ $profil->telepon }}</div>
            <div class="col-md-6"><i class="bi bi-envelope text-danger"></i> {{ $profil->email }}</div>
            <div class="col-md-6"><i class="bi bi-clock text-danger"></i> {{ $profil->jam_operasional }}</div>
            @if ($profil->instagram)
                <div class="col-md-6"><i class="bi bi-instagram text-danger"></i> {{ '@' . ltrim($profil->instagram, '@') }}</div>
            @endif
        </div>
    </div>
</div>
@endsection
