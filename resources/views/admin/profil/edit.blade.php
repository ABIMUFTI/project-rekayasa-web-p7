@extends('layouts.app')

@section('title', 'Ubah Profil - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Ubah Profil Perusahaan</h1></div>
    <form method="POST" action="{{ route('admin.profil.update', $profil->id) }}" enctype="multipart/form-data" class="form-card">
        @method('PUT')
        @include('admin.profil._form')
    </form>
</div>
@endsection
