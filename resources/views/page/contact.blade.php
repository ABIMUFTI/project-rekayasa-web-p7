@extends('layouts.app')

@section('title', 'Kontak - Mie Ayam & Pangsit Gemoy')

@php
    $waNumber = '6283133557704';            
    $alamat   = 'Area Tegal Alur';          
    $jamBuka  = 'Setiap hari, 09.00 - 21.00';
    $waLink   = 'https://wa.me/' . $waNumber . '?text=' . urlencode('Halo Mie Ayam & Pangsit Gemoy, saya mau pesan.');
@endphp

@push('styles')
<style>
    .page-head { background: var(--blush); padding: 56px 0 64px; border-radius: 0 0 48px 48px; }
    .page-head h1 { font-size: clamp(2.2rem, 5vw, 3.4rem); font-weight: 800; color: var(--plum); }
    .page-head p { margin-top: 12px; max-width: 52ch; font-size: 1.1rem; color: var(--plum-soft); }

    .contact-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 32px; padding-top: 56px; align-items: start; }
    .info-list { display: grid; gap: 16px; }
    .info { display: flex; gap: 16px; align-items: flex-start; background: #fff; border: 2px solid var(--blush); border-radius: 24px; padding: 22px; }
    .info .icon { flex: none; width: 52px; height: 52px; border-radius: 50%; background: var(--blush); display: grid; place-items: center; font-size: 1.5rem; }
    .info h3 { font-size: 1.15rem; color: var(--rose-dark); margin-bottom: 2px; }
    .info p { color: var(--plum-soft); }

    .order-card { background: var(--rose); color: #fff; border-radius: 32px; padding: 36px 30px; }
    .order-card h2 { font-size: 1.9rem; margin-bottom: 10px; }
    .order-card p { margin-bottom: 22px; opacity: .95; }
    .order-card .btn { background: #fff; color: var(--rose-dark); box-shadow: 0 6px 0 var(--blush); }
    .order-card .btn:hover { transform: translateY(2px); box-shadow: 0 4px 0 var(--blush); }

    @media (max-width: 800px) {
        .contact-grid { grid-template-columns: 1fr; padding-top: 40px; }
    }
</style>
@endpush

@section('content')
<section class="page-head">
    <div class="container">
        <h1>Kontak</h1>
        <p>Mau pesan, tanya menu, atau pesan untuk acara? Hubungi kami lewat WhatsApp.</p>
    </div>
</section>

<div class="container contact-grid">
    <div class="info-list">
        <div class="info">
            <div class="icon">📍</div>
            <div>
                <h3>Lokasi</h3>
                <p>{{ $alamat }}</p>
            </div>
        </div>
        <div class="info">
            <div class="icon">🕘</div>
            <div>
                <h3>Jam buka</h3>
                <p>{{ $jamBuka }}</p>
            </div>
        </div>
        <div class="info">
            <div class="icon">💬</div>
            <div>
                <h3>WhatsApp</h3>
                <p>+{{ $waNumber }}</p>
            </div>
        </div>
    </div>

    <div class="order-card">
        <h2>Lapar sekarang?</h2>
        <p>Kirim pesanan lewat WhatsApp, kami siapkan selagi hangat.</p>
        <a href="{{ $waLink }}" class="btn" target="_blank" rel="noopener">Pesan lewat WhatsApp</a>
    </div>
</div>
@endsection
