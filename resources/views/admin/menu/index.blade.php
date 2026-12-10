@extends('layouts.app')

@section('title', 'Kelola Menu - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head">
        <h1>Kelola Menu</h1>
        <div class="manage">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm">Dashboard</a>
            <a href="{{ route('admin.menu.create') }}" class="btn btn-primary btn-sm">Tambah Menu</a>
            <a href="{{ route('admin.menu.pdf') }}" class="btn btn-soft btn-sm" target="_blank">Cetak PDF</a>
        </div>
    </div>

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.menu.index') }}" class="search">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama menu...">
        <button type="submit" class="btn btn-soft btn-sm">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($menus as $m)
                    <tr>
                        <td>@include('admin._thumb', ['img' => $m->gambar])</td>
                        <td><strong>{{ $m->nama_menu }}</strong></td>
                        <td><span class="badge">{{ $m->kategori }}</span></td>
                        <td>Rp {{ number_format($m->harga, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $m->status === 'Tersedia' ? 'ok' : 'no' }}">{{ $m->status }}</span></td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.menu.edit', $m->id) }}" class="btn btn-soft btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.menu.destroy', $m->id) }}" onsubmit="return confirm('Hapus menu {{ addslashes($m->nama_menu) }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="empty-row">Belum ada menu. Klik "Tambah Menu" untuk mulai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $menus->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
@endsection
