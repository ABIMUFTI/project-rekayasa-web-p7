@extends('layouts.app')

@section('title', 'Profil Perusahaan - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head">
        <h1>Profil Perusahaan</h1>
        <div class="manage">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-soft btn-sm">Dashboard</a>
            <a href="{{ route('admin.profil.create') }}" class="btn btn-primary btn-sm">Tambah Profil</a>
        </div>
    </div>

    @if (session('success'))
        <div class="flash">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Logo</th>
                    <th>Nama usaha</th>
                    <th>Alamat</th>
                    <th>WhatsApp</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($profils as $p)
                    <tr>
                        <td>@include('admin._thumb', ['img' => $p->logo])</td>
                        <td><strong>{{ $p->nama_usaha }}</strong>@if ($p->tagline)<br><small style="color:var(--plum-soft)">{{ $p->tagline }}</small>@endif</td>
                        <td>{{ $p->alamat }}</td>
                        <td>{{ $p->telepon }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.profil.edit', $p->id) }}" class="btn btn-soft btn-sm">Ubah</a>
                                <form method="POST" action="{{ route('admin.profil.destroy', $p->id) }}" onsubmit="return confirm('Hapus profil ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="empty-row">Belum ada profil. Klik "Tambah Profil" untuk mengisi data usaha.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $profils->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
@endsection
