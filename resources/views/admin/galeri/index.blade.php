@extends('layouts.app')

@section('title', 'Kelola Galeri - Admin')

@push('styles')
    @include('admin._styles')
    <style>
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: 22px; }
        .g-card { background: #fff; border: 2px solid var(--blush); border-radius: 24px; overflow: hidden; display: flex; flex-direction: column; }
        .g-card .thumb { width: 100%; height: 170px; border-radius: 0; font-size: 3.5rem; }
        .g-body { padding: 16px 18px 18px; display: flex; flex-direction: column; gap: 6px; flex: 1; }
        .g-body h3 { font-size: 1.15rem; color: var(--plum); }
        .g-body p { color: var(--plum-soft); font-size: .92rem; }
        .g-body .actions { margin-top: auto; padding-top: 10px; }
    </style>
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head">
        <h1>Kelola Galeri</h1>
        <div class="manage">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm">Dashboard</a>
            <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary btn-sm">Tambah Foto</a>
        </div>
    </div>

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.galeri.index') }}" class="search">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul foto...">
        <button type="submit" class="btn btn-soft btn-sm">Cari</button>
    </form>

    @if ($galeris->isEmpty())
        <div class="table-wrap"><div class="empty-row">Belum ada foto. Klik "Tambah Foto" untuk mulai.</div></div>
    @else
        <div class="gallery-grid">
            @foreach ($galeris as $g)
                <div class="g-card">
                    @include('admin._thumb', ['img' => $g->gambar])
                    <div class="g-body">
                        <h3>{{ $g->judul }}</h3>
                        @if ($g->keterangan)<p>{{ $g->keterangan }}</p>@endif
                        <div class="actions">
                            <a href="{{ route('admin.galeri.edit', $g->id) }}" class="btn btn-soft btn-sm">Ubah</a>
                            <form method="POST" action="{{ route('admin.galeri.destroy', $g->id) }}" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{ $galeris->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
@endsection
