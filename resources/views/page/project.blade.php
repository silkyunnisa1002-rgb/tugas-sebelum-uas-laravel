@extends('layouts.app')

@section('title', 'Portofolio')

@section('content')
<div class="page-head">
    <div class="container">
        <h1>Portofolio</h1>
        <p class="text-muted mb-0">Proyek rangkaian bunga &amp; dekorasi yang pernah kami kerjakan</p>
    </div>
</div>
<div class="container py-5">
    <div class="row g-4">
        @foreach ($projects as $project)
            <div class="col-md-6 col-lg-4">
                <div class="card card-flower">
                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="thumb">
                    <div class="card-body d-flex flex-column">
                        <div class="mb-2">
                            <span class="badge {{ $project->status == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">{{ $project->status }}</span>
                        </div>
                        <h5 class="card-title">{{ $project->title }}</h5>
                        <p class="text-muted small">{{ \Illuminate\Support\Str::limit($project->description, 100) }}</p>
                        <small class="text-muted mb-3 flex-grow-1"><i class="bi bi-flower1"></i> {{ $project->teknologi }}</small>
                        <a href="{{ route('project.show', $project->id) }}" class="btn btn-outline-rose w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <div class="d-flex justify-content-center mt-5">
        {{ $projects->links() }}
    </div>
</div>
@endsection
