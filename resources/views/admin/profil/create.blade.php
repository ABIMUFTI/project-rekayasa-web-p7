@extends('layouts.app')

@section('title', 'Tambah Profil - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Tambah Profil Perusahaan</h1></div>
    <form method="POST" action="{{ route('admin.profil.store') }}" enctype="multipart/form-data" class="form-card">
        @include('admin.profil._form')
    </form>
</div>
@endsection
