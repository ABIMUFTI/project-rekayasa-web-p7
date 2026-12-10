@extends('layouts.app')

@section('title', 'Kelola Artikel - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head">
        <h1>Kelola Artikel</h1>
        <div class="manage">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm">Dashboard</a>
            <a href="{{ route('admin.artikel.create') }}" class="btn btn-primary btn-sm">Tambah Artikel</a>
        </div>
    </div>

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.artikel.index') }}" class="search">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul artikel...">
        <button type="submit" class="btn btn-soft btn-sm">Cari</button>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($artikels as $a)
                    <tr>
                        <td>@include('admin._thumb', ['img' => $a->gambar])</td>
                        <td><strong>{{ $a->judul }}</strong><br><small style="color:var(--plum-soft)">oleh {{ $a->penulis ?? '-' }}</small></td>
                        <td><span class="badge {{ $a->status === 'Terbit' ? 'ok' : '' }}">{{ $a->status }}</span></td>
                        <td>{{ $a->created_at ? $a->created_at->format('d/m/Y') : '-' }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.artikel.edit', $a->id) }}" class="btn btn-soft btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.artikel.destroy', $a->id) }}" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-row">Belum ada artikel. Klik "Tambah Artikel" untuk mulai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $artikels->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
@endsection
