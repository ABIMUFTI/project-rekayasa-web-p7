@csrf

<div class="field">
    <label for="judul">Judul foto</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $galeri->judul ?? '') }}">
    @error('judul') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="keterangan">Keterangan</label>
    <input type="text" id="keterangan" name="keterangan" value="{{ old('keterangan', $galeri->keterangan ?? '') }}">
    @error('keterangan') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="gambar">Foto</label>
    @if (!empty($galeri->gambar))
        <div style="margin-bottom:10px">@include('admin._thumb', ['img' => $galeri->gambar, 'size' => 'lg'])</div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/*">
    <div class="hint">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.@if (!empty($galeri->gambar)) Kosongkan jika tidak ingin mengganti foto.@endif</div>
    @error('gambar') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary" style="border:0;cursor:pointer;font-family:inherit">Simpan</button>
    <a href="{{ route('admin.galeri.index') }}" class="btn btn-soft">Batal</a>
</div>
