@extends('layouts.app')

@section('title', 'Tentang Kami - Mie Ayam & Pangsit Gemoy')

@push('styles')
<style>
    .page-head { background: var(--blush); padding: 56px 0 64px; border-radius: 0 0 48px 48px; }
    .page-head h1 { font-size: clamp(2.2rem, 5vw, 3.4rem); font-weight: 800; color: var(--plum); }
    .page-head p { margin-top: 12px; max-width: 52ch; font-size: 1.1rem; color: var(--plum-soft); }

    .story { display: grid; grid-template-columns: 1fr 1fr; gap: 48px; align-items: center; padding-top: 64px; }
    .story h2 { font-size: clamp(1.7rem, 4vw, 2.3rem); color: var(--rose-dark); margin-bottom: 14px; }
    .story p { color: var(--plum-soft); margin-bottom: 14px; }
    .story-art { background: var(--blush); border-radius: 40% 60% 55% 45% / 50% 45% 55% 50%; aspect-ratio: 1/1; display: grid; place-items: center; font-size: 7rem; max-width: 380px; width: 100%; margin-inline: auto; }

    .principles { padding-top: 72px; }
    .principles h2 { font-size: clamp(1.7rem, 4vw, 2.3rem); margin-bottom: 28px; }
    .principle-list { display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; }
    .principle { background: #fff; border: 2px solid var(--blush); border-radius: 24px; padding: 26px; }
    .principle .emoji { font-size: 2rem; display: block; margin-bottom: 10px; }
    .principle h3 { font-size: 1.3rem; color: var(--rose-dark); margin-bottom: 6px; }
    .principle p { color: var(--plum-soft); }

    .about-cta { margin-top: 72px; background: var(--rose); color: #fff; border-radius: 36px; padding: 44px 32px; text-align: center; }
    .about-cta h2 { font-size: clamp(1.6rem, 4vw, 2.2rem); margin-bottom: 18px; }
    .about-cta .btn { background: #fff; color: var(--rose-dark); box-shadow: 0 6px 0 var(--blush); }
    .about-cta .btn:hover { transform: translateY(2px); box-shadow: 0 4px 0 var(--blush); }

    @media (max-width: 800px) {
        .story { grid-template-columns: 1fr; gap: 28px; padding-top: 44px; }
        .story-art { max-width: 240px; font-size: 5rem; order: -1; }
        .principle-list { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<section class="page-head">
    <div class="container">
        <h1>Tentang Kami</h1>
        <p>Warung mie ayam yang percaya bahwa makan enak tidak harus mahal.</p>
    </div>
</section>

<div class="container">
    <section class="story">
        <div>
            <h2>Dari dapur rumahan untuk pelanggan setia</h2>
            <p>Mie Ayam &amp; Pangsit Gemoy berawal dari satu resep rumahan: mie kenyal, kuah gurih, dan pangsit yang wangi. Semuanya dibuat segar setiap hari, tanpa jalan pintas.</p>
            <p>Kami melayani pelanggan di area Tegal Alur, dan terus berkembang karena satu hal sederhana: pelanggan yang pulang kenyang dan senang, lalu kembali lagi.</p>
        </div>
        <div class="story-art" aria-hidden="true">🍜</div>
    </section>

    <section class="principles">
        <h2>Yang kami pegang</h2>
        <div class="principle-list">
            <div class="principle">
                <span class="emoji">🍜</span>
                <h3>Resep Rumahan</h3>
                <p>Dibuat segar setiap hari dengan rasa yang lezat.</p>
            </div>
            <div class="principle">
                <span class="emoji">💰</span>
                <h3>Harga Terjangkau</h3>
                <p>Kenyang tanpa bikin kantong bolong.</p>
            </div>
            <div class="principle">
                <span class="emoji">⭐</span>
                <h3>Rasa Juara</h3>
                <p>Favorit pelanggan setia di area Tegal Alur.</p>
            </div>
        </div>
    </section>

    <section class="about-cta">
        <h2>Penasaran dengan rasanya?</h2>
        <a href="{{ url('/menu') }}" class="btn">Lihat Menu</a>
    </section>
</div>
@endsection
