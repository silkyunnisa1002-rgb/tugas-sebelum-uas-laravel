@extends('layouts.app')

@section('title', 'Artikel')

@section('content')
<div class="page-head">
    <div class="container">
        <h1>Artikel &amp; Tips</h1>
        <p class="text-muted mb-0">Seputar bunga, perawatan, dan inspirasi</p>
    </div>
</div>
<div class="container py-5">
    <div class="row g-4">
        @forelse ($artikels as $a)
            <div class="col-md-6 col-lg-4">@include('page.partials.kartu-artikel', ['a' => $a])</div>
        @empty
            <p class="text-center text-muted">Belum ada artikel.</p>
        @endforelse
    </div>
    <div class="d-flex justify-content-center mt-5">{{ $artikels->links() }}</div>
</div>
@endsection
