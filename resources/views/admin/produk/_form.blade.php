@php $p = $produk ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $p->nama ?? '') }}">
        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-select @error('kategori') is-invalid @enderror">
            <option value="">-- Pilih --</option>
            @foreach ($kategoriList as $k)
                <option value="{{ $k }}" @selected(old('kategori', $p->kategori ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" min="0" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $p->harga ?? '') }}">
        @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Stok</label>
        <input type="number" name="stok" min="0" class="form-control @error('stok') is-invalid @enderror" value="{{ old('stok', $p->stok ?? 0) }}">
        @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['tersedia' => 'Tersedia', 'habis' => 'Habis'] as $v => $l)
                <option value="{{ $v }}" @selected(old('status', $p->status ?? 'tersedia') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="deskripsi" rows="4" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $p->deskripsi ?? '') }}</textarea>
        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Gambar Produk <small class="text-muted">(jpg/png/webp, maks 2 MB)</small></label>
        @if ($p && $p->has_image)
            <div class="mb-2"><img src="{{ $p->image_url }}" class="img-thumbnail" style="height:110px"><br><small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small></div>
        @endif
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
