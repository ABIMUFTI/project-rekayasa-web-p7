@extends('layouts.app')

@php
    // Menyesuaikan nama variabel dari controller
    $m = $menu ?? $item ?? $data ?? null;
    // Mencari file foto di beberapa folder umum di dalam public/
    $resolveImg = function ($img) {
        if (!$img) return null;
        if (\Illuminate\Support\Str::startsWith($img, ['http://', 'https://'])) return $img;
        $img = ltrim($img, '/');
        foreach (['', 'storage/', 'storage/menu/', 'images/', 'images/menu/', 'img/', 'img/menu/', 'gambar/', 'uploads/', 'assets/images/', 'assets/img/', 'menu/'] as $dir) {
            if (is_file(public_path($dir . $img))) {
                return asset($dir . implode('/', array_map('rawurlencode', explode('/', $img))));
            }
        }
        return null;
    };
    $nama  = $m->nama ?? $m->name ?? $m->nama_menu ?? 'Menu';
    $harga = $m->harga ?? $m->price ?? null;
    $desk  = $m->deskripsi ?? $m->description ?? '';
    $img   = $m->gambar ?? $m->image ?? $m->foto ?? null;
    $cat   = $m->kategori ?? $m->category ?? '';
    $imgUrl = $resolveImg($img);
    $waNumber = '6283133557704'; 
    $waLink = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo, saya mau pesan ' . $nama . '.');
@endphp

@section('title', $nama . ' - Mie Ayam & Pangsit Gemoy')

@push('styles')
<style>
    .detail { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; padding-top: 48px; }
    .detail-img { background: var(--blush); border-radius: 36px; aspect-ratio: 1 / 1; display: grid; place-items: center; font-size: 8rem; overflow: hidden; }
    .detail-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .back { display: inline-block; font-weight: 700; color: var(--rose-dark); margin-bottom: 18px; }
    .back:hover { text-decoration: underline; }
    .tag { display: inline-block; background: var(--blush); color: var(--rose-dark); font-weight: 700; padding: 4px 14px; border-radius: 999px; margin-bottom: 12px; }
    .detail h1 { font-size: clamp(2rem, 5vw, 3.2rem); font-weight: 800; color: var(--plum); }
    .detail .price-big { display: inline-block; margin: 16px 0; background: var(--noodle); color: var(--plum); font-family: 'Baloo 2', sans-serif; font-weight: 800; font-size: 1.7rem; padding: 4px 20px; border-radius: 999px; }
    .detail p { color: var(--plum-soft); font-size: 1.1rem; max-width: 50ch; margin-bottom: 26px; }

    @media (max-width: 800px) {
        .detail { grid-template-columns: 1fr; gap: 28px; padding-top: 32px; }
        .detail-img { font-size: 5rem; }
    }
</style>
@endpush

@section('content')
<div class="container detail">
    <div class="detail-img">
        @if ($imgUrl)
            <img src="{{ $imgUrl }}" alt="{{ $nama }}">
        @else
            <span aria-hidden="true">🍜</span>
        @endif
    </div>
    <div>
        <a href="{{ route('menu.index') }}" class="back">Kembali ke menu</a>
        <div>@if ($cat)<span class="tag">{{ $cat }}</span>@endif</div>
        <h1>{{ $nama }}</h1>
        @if ($harga !== null)
            <div class="price-big">{{ is_numeric($harga) ? 'Rp ' . number_format((float) $harga, 0, ',', '.') : $harga }}</div>
        @endif
        @if ($desk)
            <p>{{ $desk }}</p>
        @endif
        <a href="{{ $waLink }}" class="btn btn-primary" target="_blank" rel="noopener">Pesan lewat WhatsApp</a>
    </div>
</div>
@endsection
