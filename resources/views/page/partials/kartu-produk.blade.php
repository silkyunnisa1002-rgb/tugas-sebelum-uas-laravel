<div class="card card-flower">
    <img src="{{ $p->image_url }}" alt="{{ $p->nama }}" class="thumb">
    <div class="card-body d-flex flex-column">
        <div class="mb-2 d-flex gap-2 flex-wrap">
            <span class="tag">{{ $p->kategori }}</span>
            @if ($p->status !== 'tersedia' || $p->stok < 1)
                <span class="tag tag-habis">Habis</span>
            @endif
        </div>
        <h5 class="card-title">{{ $p->nama }}</h5>
        <p class="text-muted small flex-grow-1">{{ \Illuminate\Support\Str::limit($p->deskripsi, 85) }}</p>
        <div class="d-flex justify-content-between align-items-center">
            <span class="price">{{ $p->harga_rupiah }}</span>
            <a href="{{ route('produk.show', $p->id) }}" class="btn btn-sm btn-outline-rose">Detail</a>
        </div>
    </div>
</div>
