@php $p = $project ?? null; @endphp
<div class="row g-3">
    <div class="col-md-8">
        <label class="form-label">Judul Portofolio</label>
        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $p->title ?? '') }}">
        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4">
        <label class="form-label">Status</label>
        <select name="status" class="form-select @error('status') is-invalid @enderror">
            @foreach (['selesai' => 'Selesai', 'In Progress' => 'In Progress'] as $v => $l)
                <option value="{{ $v }}" @selected(old('status', $p->status ?? 'selesai') === $v)>{{ $l }}</option>
            @endforeach
        </select>
        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="4" class="form-control @error('description') is-invalid @enderror">{{ old('description', $p->description ?? '') }}</textarea>
        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Bunga / Tema</label>
        <input type="text" name="teknologi" class="form-control @error('teknologi') is-invalid @enderror" value="{{ old('teknologi', $p->teknologi ?? '') }}" placeholder="contoh: Mawar putih & baby breath">
        @error('teknologi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12">
        <label class="form-label">Gambar <small class="text-muted">(jpg/png/webp, maks 2 MB)</small></label>
        @if ($p && $p->has_image)
            <div class="mb-2"><img src="{{ $p->image_url }}" class="img-thumbnail" style="height:110px"></div>
        @endif
        <input type="file" name="image" accept="image/*" class="form-control @error('image') is-invalid @enderror">
        @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>
