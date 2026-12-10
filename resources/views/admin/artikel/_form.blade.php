@csrf

<div class="field">
    <label for="judul">Judul</label>
    <input type="text" id="judul" name="judul" value="{{ old('judul', $artikel->judul ?? '') }}">
    @error('judul') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="status">Status</label>
    <select id="status" name="status">
        @foreach (['Terbit', 'Draft'] as $s)
            <option value="{{ $s }}" @selected(old('status', $artikel->status ?? 'Terbit') === $s)>{{ $s }}</option>
        @endforeach
    </select>
    @error('status') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="isi">Isi artikel</label>
    <textarea id="isi" name="isi" style="min-height:220px">{{ old('isi', $artikel->isi ?? '') }}</textarea>
    @error('isi') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="gambar">Foto artikel</label>
    @if (!empty($artikel->gambar))
        <div style="margin-bottom:10px">@include('admin._thumb', ['img' => $artikel->gambar, 'size' => 'lg'])</div>
    @endif
    <input type="file" id="gambar" name="gambar" accept="image/*">
    <div class="hint">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.@if (!empty($artikel->gambar)) Kosongkan jika tidak ingin mengganti foto.@endif</div>
    @error('gambar') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary" style="border:0;cursor:pointer;font-family:inherit">Simpan</button>
    <a href="{{ route('admin.artikel.index') }}" class="btn btn-soft">Batal</a>
</div>
