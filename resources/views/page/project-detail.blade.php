@extends('layouts.app')

@section('title', 'Portofolio - ' . $project->title)

@section('content')
<div class="container py-5">
    <a href="{{ route('project.index') }}" class="btn btn-outline-secondary btn-sm mb-4">&larr; Kembali ke Portofolio</a>

    <div class="row g-5">
        <div class="col-md-7">
            <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="img-fluid rounded-4 shadow w-100" style="min-height:300px;object-fit:cover">
        </div>
        <div class="col-md-5">
            <span class="badge {{ $project->status == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }} mb-2">{{ $project->status }}</span>
            <h1>{{ $project->title }}</h1>
            <p class="lh-lg">{{ $project->description }}</p>
            <p class="text-muted"><i class="bi bi-flower1"></i> Bunga / tema: {{ $project->teknologi }}</p>
            @if ($profil->whatsapp)
                <a href="{{ $profil->wa_link }}?text={{ urlencode('Halo, saya tertarik dengan dekorasi seperti: ' . $project->title) }}" target="_blank" class="btn btn-rose">
                    <i class="bi bi-whatsapp"></i> Konsultasi Dekorasi
                </a>
            @endif
        </div>
    </div>
</div>
@endsection
