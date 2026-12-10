@csrf

<div class="field">
    <label for="nama_usaha">Nama usaha</label>
    <input type="text" id="nama_usaha" name="nama_usaha" value="{{ old('nama_usaha', $profil->nama_usaha ?? '') }}">
    @error('nama_usaha') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="tagline">Tagline</label>
    <input type="text" id="tagline" name="tagline" value="{{ old('tagline', $profil->tagline ?? '') }}">
    @error('tagline') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="tentang">Tentang usaha</label>
    <textarea id="tentang" name="tentang">{{ old('tentang', $profil->tentang ?? '') }}</textarea>
    @error('tentang') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="alamat">Alamat</label>
    <input type="text" id="alamat" name="alamat" value="{{ old('alamat', $profil->alamat ?? '') }}">
    @error('alamat') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="row2">
    <div class="field">
        <label for="telepon">Nomor WhatsApp</label>
        <input type="text" id="telepon" name="telepon" value="{{ old('telepon', $profil->telepon ?? '') }}" placeholder="6281234567890">
        <div class="hint">Diawali 62, tanpa spasi atau tanda +.</div>
        @error('telepon') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="email">Email</label>
        <input type="text" id="email" name="email" value="{{ old('email', $profil->email ?? '') }}">
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>
</div>

<div class="field">
    <label for="jam_buka">Jam buka</label>
    <input type="text" id="jam_buka" name="jam_buka" value="{{ old('jam_buka', $profil->jam_buka ?? '') }}" placeholder="Setiap hari, 09.00 - 21.00">
    @error('jam_buka') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="field">
    <label for="logo">Logo / foto usaha</label>
    @if (!empty($profil->logo))
        <div style="margin-bottom:10px">@include('admin._thumb', ['img' => $profil->logo, 'size' => 'lg'])</div>
    @endif
    <input type="file" id="logo" name="logo" accept="image/*">
    <div class="hint">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.@if (!empty($profil->logo)) Kosongkan jika tidak ingin mengganti.@endif</div>
    @error('logo') <div class="error">{{ $message }}</div> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="btn btn-primary" style="border:0;cursor:pointer;font-family:inherit">Simpan</button>
    <a href="{{ route('admin.profil.index') }}" class="btn btn-soft">Batal</a>
</div>
