@extends('layouts.app')

@section('title', 'Mie Ayam & Pangsit Gemoy')

@push('styles')
<style>
    .hero { padding: 64px 0 24px; }
    .hero-grid { display: grid; grid-template-columns: 1.1fr .9fr; gap: 40px; align-items: center; }
    .hero h1 { font-size: clamp(2.4rem, 6vw, 4.2rem); font-weight: 800; color: var(--plum); }
    .hero h1 span { color: var(--rose); }
    .hero p { margin: 20px 0 30px; font-size: 1.15rem; color: var(--plum-soft); max-width: 46ch; }
    .hero-actions { display: flex; gap: 14px; flex-wrap: wrap; }
    .bowl-wrap {
        background: var(--blush); border-radius: 48% 52% 45% 55% / 55% 45% 55% 45%;
        padding: 36px; display: grid; place-items: center; aspect-ratio: 1 / 1; max-width: 420px; margin-inline: auto; width: 100%;
    }
    .bowl-wrap svg { width: 100%; height: auto; }

    .wave { display: block; width: 100%; height: 70px; margin-top: 40px; }

    .values { background: var(--blush); padding: 56px 0 64px; margin-top: -2px; }
    .values h2 { font-size: clamp(1.8rem, 4vw, 2.5rem); margin-bottom: 32px; color: var(--plum); }
    .values-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 36px; }
    .value-icon {
        width: 60px; height: 60px; border-radius: 50%; background: #fff;
        display: grid; place-items: center; font-size: 1.8rem; margin-bottom: 14px;
    }
    .values h3 { font-size: 1.35rem; color: var(--rose-dark); margin-bottom: 6px; }
    .values p { color: var(--plum-soft); }

    .cta { text-align: center; padding: 64px 20px 0; }
    .cta h2 { font-size: clamp(1.6rem, 4vw, 2.3rem); margin-bottom: 20px; }

    @media (max-width: 800px) {
        .hero { padding-top: 36px; }
        .hero-grid { grid-template-columns: 1fr; }
        .bowl-wrap { max-width: 300px; order: -1; }
        .values-grid { grid-template-columns: 1fr; gap: 28px; }
    }
</style>
@endpush

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1>Mie ayam kenyal, pangsit <span>gemoy</span>, harga bersahabat.</h1>
            <p>Mie ayam kenyal, aroma pangsit sangat wangi, harga terjangkau. Dibuat segar setiap hari.</p>
            <div class="hero-actions">
                <a href="{{ url('/menu') }}" class="btn btn-primary">Lihat Menu</a>
                <a href="{{ url('/contact') }}" class="btn btn-soft">Hubungi Kami</a>
            </div>
        </div>

        <div class="bowl-wrap" aria-hidden="true">
            <svg viewBox="0 0 300 260" xmlns="http://www.w3.org/2000/svg">
                <!-- uap -->
                <path d="M105 50c-10-14 10-22 0-38M150 56c-10-14 10-22 0-38M195 50c-10-14 10-22 0-38" fill="none" stroke="#E0467C" stroke-width="5" stroke-linecap="round" opacity=".55"/>
                <!-- mie -->
                <ellipse cx="150" cy="118" rx="108" ry="30" fill="#FFC94D"/>
                <path d="M60 116c20 18 40-18 60 0s40-18 60 0 40-18 60 0" fill="none" stroke="#F2A900" stroke-width="5" stroke-linecap="round"/>
                <path d="M72 128c20 14 36-14 56 0s36-14 56 0 36-14 50 0" fill="none" stroke="#F2A900" stroke-width="4" stroke-linecap="round"/>
                <!-- topping -->
                <circle cx="110" cy="108" r="13" fill="#B72A5E"/>
                <circle cx="172" cy="104" r="13" fill="#B72A5E"/>
                <path d="M138 100q10-18 22 0" fill="#7DBE6B" stroke="#7DBE6B" stroke-width="6" stroke-linecap="round"/>
                <!-- mangkuk -->
                <path d="M34 120h232c0 70-52 112-116 112S34 190 34 120z" fill="#E0467C"/>
                <path d="M54 150h192" stroke="#fff" stroke-width="6" stroke-linecap="round" opacity=".5"/>
                <rect x="104" y="228" width="92" height="12" rx="6" fill="#B72A5E"/>
            </svg>
        </div>
    </div>

    <svg class="wave" viewBox="0 0 1200 70" preserveAspectRatio="none" aria-hidden="true">
        <path d="M0 40c100 40 200-40 300 0s200 40 300 0 200-40 300 0 200 40 300 0V70H0z" fill="#FFD9E6"/>
    </svg>
</section>

<section class="values">
    <div class="container">
        <h2>Kenapa pelanggan balik lagi</h2>
        <div class="values-grid">
            <div>
                <div class="value-icon">🍜</div>
                <h3>Resep Rumahan</h3>
                <p>Dibuat segar setiap hari dengan rasa yang lezat.</p>
            </div>
            <div>
                <div class="value-icon">💰</div>
                <h3>Harga Terjangkau</h3>
                <p>Kenyang tanpa bikin kantong bolong.</p>
            </div>
            <div>
                <div class="value-icon">⭐</div>
                <h3>Rasa Juara</h3>
                <p>Favorit pelanggan setia di area Tegal Alur.</p>
            </div>
        </div>
    </div>
</section>

<section class="cta">
    <h2>Lapar? Pilih menunya sekarang.</h2>
    <a href="{{ url('/menu') }}" class="btn btn-primary">Lihat Menu</a>
</section>
@endsection
