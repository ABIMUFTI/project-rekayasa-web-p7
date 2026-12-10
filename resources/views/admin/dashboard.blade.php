@extends('layouts.app')

@section('title', 'Dashboard Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head">
        <h1>Halo, {{ session('admin_name') }}</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-soft btn-sm">Logout</button>
        </form>
    </div>

    <div class="stats">
        <div class="stat"><div class="num">{{ $total }}</div><div class="lbl">Total menu</div></div>
        <div class="stat"><div class="num">{{ $makanan }}</div><div class="lbl">Makanan</div></div>
        <div class="stat"><div class="num">{{ $minuman }}</div><div class="lbl">Minuman</div></div>
        <div class="stat"><div class="num">{{ $tersedia }}</div><div class="lbl">Menu tersedia</div></div>
        <div class="stat"><div class="num">{{ $artikel }}</div><div class="lbl">Artikel</div></div>
        <div class="stat"><div class="num">{{ $profil }}</div><div class="lbl">Profil perusahaan</div></div>
        <div class="stat"><div class="num">{{ $galeri }}</div><div class="lbl">Foto galeri</div></div>
    </div>

    <h2 style="font-size:1.4rem;margin-bottom:14px">Pengelolaan</h2>
    <div class="manage">
        <a href="{{ route('admin.menu.index') }}" class="btn btn-primary">Kelola Menu</a>
        <a href="{{ route('admin.artikel.index') }}" class="btn btn-primary">Kelola Artikel</a>
        <a href="{{ route('admin.profil.index') }}" class="btn btn-primary">Profil Perusahaan</a>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-primary">Kelola Galeri</a>
        <a href="{{ url('/') }}" class="btn btn-soft">Lihat Website</a>
    </div>
</div>
@endsection
