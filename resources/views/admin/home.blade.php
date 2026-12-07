@extends('admin.template')
@section('title', 'Dashboard')
@section('content')

@php
    $kartu = [
        ['Produk', $total['produk'], 'bi-bag-heart', 'linear-gradient(135deg,#d6336c,#f06595)', 'admin.produk.index'],
        ['Artikel', $total['artikel'], 'bi-newspaper', 'linear-gradient(135deg,#5f8f72,#82c09a)', 'admin.artikel.index'],
        ['Galeri', $total['galeri'], 'bi-images', 'linear-gradient(135deg,#f08c00,#fcc419)', 'admin.galeri.index'],
        ['Portofolio', $total['portofolio'], 'bi-brush', 'linear-gradient(135deg,#7048e8,#9775fa)', 'admin.projects.index'],
        ['Profil Usaha', $total['profil'], 'bi-shop', 'linear-gradient(135deg,#1c7ed6,#4dabf7)', 'admin.profil.index'],
    ];
@endphp

<div class="row g-3 mb-4">
    @foreach ($kartu as [$label, $jumlah, $ikon, $bg, $rute])
        <div class="col-6 col-xl">
            <a href="{{ route($rute) }}" class="text-decoration-none">
                <div class="card stat-card shadow-sm h-100" style="background: {{ $bg }}">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <div class="small">Total {{ $label }}</div>
                            <div class="fs-1 fw-bold lh-1">{{ $jumlah }}</div>
                        </div>
                        <i class="bi {{ $ikon }} icon"></i>
                    </div>
                </div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">Produk Terbaru</h5>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-sm btn-outline-secondary">Kelola Produk</a>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th></tr></thead>
                        <tbody>
                        @forelse ($produkTerbaru as $p)
                            <tr>
                                <td><img src="{{ $p->image_url }}" class="thumb-sm" alt=""></td>
                                <td>{{ $p->nama }}</td>
                                <td>{{ $p->kategori }}</td>
                                <td>{{ $p->harga_rupiah }}</td>
                                <td>{{ $p->stok }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted">Belum ada produk.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="text-muted">Estimasi Nilai Stok</h6>
                <div class="fs-3 fw-bold" style="color:#a61e4d">Rp {{ number_format($nilaiStok, 0, ',', '.') }}</div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <h6 class="mb-3">Produk per Kategori</h6>
                @php $max = max(1, $perKategori->max() ?? 1); @endphp
                @forelse ($perKategori as $kat => $jml)
                    <div class="mb-2">
                        <div class="d-flex justify-content-between small"><span>{{ $kat }}</span><span>{{ $jml }}</span></div>
                        <div class="progress" style="height:8px"><div class="progress-bar" style="width: {{ ($jml / $max) * 100 }}%; background:#d6336c"></div></div>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Belum ada data.</p>
                @endforelse
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="mb-3"><i class="bi bi-exclamation-triangle text-warning"></i> Stok Menipis (&le; 5)</h6>
                @forelse ($stokMenipis as $p)
                    <div class="d-flex justify-content-between small border-bottom py-1">
                        <span>{{ $p->nama }}</span><span class="badge bg-danger">{{ $p->stok }}</span>
                    </div>
                @empty
                    <p class="text-muted small mb-0">Semua stok aman.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
