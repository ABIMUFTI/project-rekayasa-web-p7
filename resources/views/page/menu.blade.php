@extends('layouts.app')

@section('title', 'Menu - Mie Ayam & Pangsit Gemoy')

@php
    // Menyesuaikan nama variabel dari controller
    $menus = $menus ?? $menu ?? $items ?? collect();
    $list  = $menus instanceof \Illuminate\Pagination\AbstractPaginator ? $menus->getCollection() : collect($menus);
    $cats  = $list->map(fn ($m) => $m->kategori ?? $m->category ?? null)->filter()->unique()->values();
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
@endphp

@push('styles')
<style>
    .page-head { background: var(--blush); padding: 56px 0 64px; border-radius: 0 0 48px 48px; }
    .page-head h1 { font-size: clamp(2.2rem, 5vw, 3.4rem); font-weight: 800; color: var(--plum); }
    .page-head p { margin-top: 12px; max-width: 52ch; font-size: 1.1rem; color: var(--plum-soft); }

    .filters { display: flex; gap: 10px; flex-wrap: wrap; padding-top: 36px; }
    .filter { border: 2px solid var(--blush); background: #fff; color: var(--plum-soft); font: inherit; font-weight: 700; padding: 8px 20px; border-radius: 999px; cursor: pointer; transition: background .2s, color .2s; }
    .filter:hover { background: var(--blush); }
    .filter.active { background: var(--rose); border-color: var(--rose); color: #fff; }

    .menu-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 26px; padding-top: 32px; }
    .menu-card { background: #fff; border-radius: 28px; overflow: hidden; border: 2px solid var(--blush); display: flex; flex-direction: column; transition: transform .2s, border-color .2s; }
    .menu-card:hover { transform: translateY(-4px); border-color: var(--rose); }
    .menu-img { aspect-ratio: 4 / 3; background: var(--blush); display: grid; place-items: center; font-size: 4rem; overflow: hidden; }
    .menu-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .menu-body { padding: 20px 22px 24px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
    .menu-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; }
    .menu-body h3 { font-size: 1.3rem; color: var(--plum); }
    .price { flex: none; background: var(--noodle); color: var(--plum); font-weight: 800; padding: 4px 12px; border-radius: 999px; font-size: .95rem; }
    .menu-desc { color: var(--plum-soft); font-size: .98rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
    .menu-body .btn { margin-top: auto; text-align: center; padding: 10px 20px; font-size: .98rem; }

    .empty { text-align: center; padding: 72px 20px 0; color: var(--plum-soft); }
    .empty .big { font-size: 3.5rem; }
    .pagination-wrap { padding-top: 32px; }
    .pagination { display: flex; justify-content: center; gap: 8px; list-style: none; flex-wrap: wrap; }
    .page-link { display: block; padding: 8px 16px; border-radius: 999px; background: #fff; border: 2px solid var(--blush); color: var(--rose-dark); font-weight: 700; }
    a.page-link:hover { background: var(--blush); }
    .page-item.active .page-link { background: var(--rose); border-color: var(--rose); color: #fff; }
    .page-item.disabled .page-link { opacity: .4; }
</style>
@endpush

@section('content')
<section class="page-head">
    <div class="container">
        <h1>Menu Kami</h1>
        <p>Semua dibuat segar setiap hari. Pilih favoritmu.</p>
    </div>
</section>

<div class="container">
    @if ($cats->count() > 1)
        <div class="filters" role="group" aria-label="Filter kategori">
            <button class="filter active" data-filter="all" type="button">Semua</button>
            @foreach ($cats as $c)
                <button class="filter" data-filter="{{ \Illuminate\Support\Str::slug($c) }}" type="button">{{ $c }}</button>
            @endforeach
        </div>
    @endif

    @if ($list->isEmpty())
        <div class="empty">
            <div class="big">🍜</div>
            <p>Menu belum tersedia. Silakan kembali lagi nanti.</p>
        </div>
    @else
        <div class="menu-grid">
            @foreach ($list as $m)
                @php
                    $nama  = $m->nama ?? $m->name ?? $m->nama_menu ?? 'Menu';
                    $harga = $m->harga ?? $m->price ?? null;
                    $desk  = $m->deskripsi ?? $m->description ?? '';
                    $img   = $m->gambar ?? $m->image ?? $m->foto ?? null;
                    $cat   = $m->kategori ?? $m->category ?? '';
                    $imgUrl = $resolveImg($img);
                @endphp
                <article class="menu-card" data-cat="{{ \Illuminate\Support\Str::slug($cat) }}">
                    <div class="menu-img">
                        @if ($imgUrl)
                            <img src="{{ $imgUrl }}" alt="{{ $nama }}" loading="lazy">
                        @else
                            <span aria-hidden="true">🍜</span>
                        @endif
                    </div>
                    <div class="menu-body">
                        <div class="menu-top">
                            <h3>{{ $nama }}</h3>
                            @if ($harga !== null)
                                <span class="price">{{ is_numeric($harga) ? 'Rp ' . number_format((float) $harga, 0, ',', '.') : $harga }}</span>
                            @endif
                        </div>
                        @if ($desk)
                            <p class="menu-desc">{{ $desk }}</p>
                        @endif
                        <a href="{{ route('menu.show', $m->id) }}" class="btn btn-soft">Lihat Detail</a>
                    </div>
                </article>
            @endforeach
        </div>

        @if (method_exists($menus, 'links'))
            <div class="pagination-wrap">{{ $menus->onEachSide(1)->links('pagination::bootstrap-4') }}</div>
        @endif
    @endif
</div>

<script>
    document.querySelectorAll('.filter').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.querySelectorAll('.filter').forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            var f = btn.dataset.filter;
            document.querySelectorAll('.menu-card').forEach(function (card) {
                card.style.display = (f === 'all' || card.dataset.cat === f) ? '' : 'none';
            });
        });
    });
</script>
@endsection
