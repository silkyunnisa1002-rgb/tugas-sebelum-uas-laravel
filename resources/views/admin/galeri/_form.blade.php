@php $g = $galeri ?? null; @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Judul Foto</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $g->judul ?? '') }}">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Keterangan</label>
        <input type="text" name="keterangan" class="form-control @error('keterangan') is-invalid @enderror" value="{{ old('keterangan', $g->keterangan ?? '') }}">
        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Foto {{ $g ? '' : '(wajib)' }} <small class="text-muted">(jpg/png/webp, maks 2 MB)</small></label>
        @if ($g && $g->has_image)
            <div class="mb-2"><img src="{{ $g->image_url }}" class="img-thumbnail" style="height:110px"></div>
        @endif
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
