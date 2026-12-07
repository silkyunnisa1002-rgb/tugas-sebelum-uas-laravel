@php $f = $dataProfil ?? null; $v = fn ($k, $d = '') => old($k, $f->{$k} ?? $d); @endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Usaha</label>
        <input type="text" name="nama_usaha" class="form-control @error('nama_usaha') is-invalid @enderror" value="{{ $v('nama_usaha') }}">
        @error('nama_usaha') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Tagline</label>
        <input type="text" name="tagline" class="form-control @error('tagline') is-invalid @enderror" value="{{ $v('tagline') }}">
        @error('tagline') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Tentang Usaha</label>
        <textarea name="tentang" rows="5" class="form-control @error('tentang') is-invalid @enderror">{{ $v('tentang') }}</textarea>
        @error('tentang') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Visi</label>
        <textarea name="visi" rows="3" class="form-control @error('visi') is-invalid @enderror">{{ $v('visi') }}</textarea>
        @error('visi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Misi <small class="text-muted">(satu poin per baris)</small></label>
        <textarea name="misi" rows="3" class="form-control @error('misi') is-invalid @enderror">{{ $v('misi') }}</textarea>
        @error('misi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Alamat</label>
        <input type="text" name="alamat" class="form-control @error('alamat') is-invalid @enderror" value="{{ $v('alamat') }}">
        @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Telepon</label>
        <input type="text" name="telepon" class="form-control @error('telepon') is-invalid @enderror" value="{{ $v('telepon') }}">
        @error('telepon') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">WhatsApp <small class="text-muted">(format 628xxx)</small></label>
        <input type="text" name="whatsapp" class="form-control @error('whatsapp') is-invalid @enderror" value="{{ $v('whatsapp') }}">
        @error('whatsapp') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Email</label>
        <input type="text" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ $v('email') }}">
        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Instagram <small class="text-muted">(tanpa @)</small></label>
        <input type="text" name="instagram" class="form-control @error('instagram') is-invalid @enderror" value="{{ $v('instagram') }}">
        @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6">
        <label class="form-label">Jam Operasional</label>
        <input type="text" name="jam_operasional" class="form-control @error('jam_operasional') is-invalid @enderror" value="{{ $v('jam_operasional') }}">
        @error('jam_operasional') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Foto Toko / Banner <small class="text-muted">(jpg/png/webp, maks 2 MB)</small></label>
        @if ($f && $f->has_image)
            <div class="mb-2"><img src="{{ $f->image_url }}" class="img-thumbnail" style="height:110px"></div>
        @endif
        <input type="file" name="gambar" accept="image/*" class="form-control @error('gambar') is-invalid @enderror">
        @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
