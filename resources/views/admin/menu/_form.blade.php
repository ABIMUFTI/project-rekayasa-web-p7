@csrf

<div class="field">
    <label for="nama_menu">Nama menu</label>
    <input type="text" id="nama_menu" name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu ?? '') }}">
    @error('nama_menu') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="row2">
    <div class="field">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori">
            @foreach (['Makanan', 'Minuman'] as $k)
                <option value="{{ $k }}" @selected(old('kategori', $menu->kategori ?? '') === $k)>{{ $k }}</option>
            @endforeach
        </select>
        @error('kategori') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="status">Status</label>
        <select id="status" name="status">
            @foreach (['Tersedia', 'Habis'] as $s)
                <option value="{{ $s }}" @selected(old('status', $menu->status ?? 'Tersedia') === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('status') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="harga">Harga (Rp)</label>
    <input type="number" id="harga" name="harga" min="0" value="{{ old('harga', $menu->harga ?? '') }}">
    @error('harga') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi">{{ old('deskripsi', $menu->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="gambar">Foto menu</label>
    @if (!empty($menu->gambar))
        <div style="margin-bottom:10px">@include('admin._thumb', ['img' => $menu->gambar, 'size' => 'lg'])</div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/*">
    <div class="hint">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.@if (!empty($menu->gambar)) Kosongkan jika tidak ingin mengganti foto.@endif</div>
    @error('gambar') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary" style="border:0;cursor:pointer;font-family:inherit">Simpan</button>
    <a href="{{ route('admin.menu.index') }}" class="btn btn-soft">Batal</a>
</div>
