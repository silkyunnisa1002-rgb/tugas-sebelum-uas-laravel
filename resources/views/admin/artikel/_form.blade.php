@php $a = $artikel ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul Artikel</label>
        <input type="text" name="judul" class="form-control @error('judul') is-invalid @enderror" value="{{ old('judul', $a->judul ?? '') }}">
        @error('judul') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control @error('penulis') is-invalid @enderror" value="{{ old('penulis', $a->penulis ?? auth()->user()->name) }}">
        @error('penulis') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Isi Artikel</label>
        <textarea name="isi" rows="9" class="form-control @error('isi') is-invalid @enderror">{{ old('isi', $a->isi ?? '') }}</textarea>
        @error('isi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['publish' => 'Publish', 'draft' => 'Draft'] as $v => $l)
                <option value="{{ $v }}" @selected(old('status', $a->status ?? 'publish') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8">
        <label class="form-label">Gambar Sampul <small class="text-muted">(jpg/png/webp, maks 2 MB)</small></label>
        @if ($a && $a->has_image)
            <div class="mb-2"><img src="{{ $a->image_url }}" class="img-thumbnail" style="height:90px"></div>
        @endif
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
