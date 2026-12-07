@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="page-head">
    <div class="container">
        <h1>Produk Kami</h1>
        <p class="text-muted mb-0">Temukan rangkaian bunga yang cocok untuk setiap momen</p>
    </div>
</div>

<div class="container py-5">
    <form method="GET" action="{{ route('produk.index') }}" class="row g-2 mb-4 justify-content-center">
        <div class="col-md-4">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded-pill" placeholder="Cari produk...">
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select rounded-pill">
                <option value="">Semua Kategori</option>
                @foreach ($kategoriList as $k)
                    <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-auto">
            <button class="btn btn-rose" type="submit"><i class="bi bi-search"></i> Cari</button>
            @if (request()->hasAny(['q', 'kategori']))
                <a href="{{ route('produk.index') }}" class="btn btn-link">Reset</a>
            @endif
        </div>
    </form>

    <div class="row g-4">
        @forelse ($produks as $p)
            <div class="col-md-6 col-lg-4">
                @include('page.partials.kartu-produk', ['p' => $p])
            </div>
        @empty
            <div class="text-center text-muted py-5">Produk tidak ditemukan.</div>
        @endforelse
    </div>

    <div class="d-flex justify-content-center mt-5">
        {{ $produks->links() }}
    </div>
</div>
@endsection
