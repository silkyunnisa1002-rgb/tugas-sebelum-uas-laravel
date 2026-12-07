<div class="card card-flower">
    <img src="{{ $a->image_url }}" alt="{{ $a->judul }}" class="thumb" style="height:200px">
    <div class="card-body d-flex flex-column">
        <small class="text-muted mb-1"><i class="bi bi-calendar3"></i> {{ $a->created_at->translatedFormat('d F Y') }} &middot; {{ $a->penulis }}</small>
        <h5 class="card-title">{{ $a->judul }}</h5>
        <p class="text-muted small flex-grow-1">{{ $a->ringkasan }}</p>
        <a href="{{ route('artikel.show', $a->slug) }}" class="fw-semibold text-decoration-none">Baca selengkapnya <i class="bi bi-arrow-right"></i></a>
    </div>
</div>
