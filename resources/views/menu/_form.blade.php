<div class="mb-3">
    <label for="nama" class="form-label">Nama Menu</label>
    <input type="text" name="nama" id="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $menu->nama ?? '') }}" placeholder="Masukkan nama menu">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="kategori" class="form-label">Kategori</label>
    <select name="kategori" id="kategori" class="form-select @error('kategori') is-invalid @enderror">
        <option value="">-- Pilih Kategori --</option>
        @foreach (['makanan', 'minuman'] as $kategori)
            <option value="{{ $kategori }}" {{ old('kategori', $menu->kategori ?? '') == $kategori ? 'selected' : '' }}>
                {{ ucfirst($kategori) }}
            </option>
        @endforeach
    </select>
    @error('kategori')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="harga" class="form-label">Harga</label>
    <div class="input-group">
        <span class="input-group-text">Rp</span>
        <input type="number" name="harga" id="harga" class="form-control @error('harga') is-invalid @enderror" value="{{ old('harga', $menu->harga ?? '') }}" placeholder="0" min="0">
    </div>
    @error('harga')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Gambar Menu</label>
    <input type="file" name="gambar" id="gambar" class="form-control @error('gambar') is-invalid @enderror" accept="image/*">
    @error('gambar')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @isset($menu)
        @if ($menu->gambar)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $menu->gambar) }}" alt="{{ $menu->nama }}" width="100" class="rounded border">
                <p class="text-muted small mb-0">Gambar saat ini, kosongkan jika tidak ingin mengubah</p>
            </div>
        @endif
    @endisset
</div>
