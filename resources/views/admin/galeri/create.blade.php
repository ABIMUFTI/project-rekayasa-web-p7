@extends('layouts.app')

@section('title', 'Tambah Foto - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Tambah Foto Galeri</h1></div>
    <form method="POST" action="{{ route('admin.galeri.store') }}" enctype="multipart/form-data" class="form-card">
        @include('admin.galeri._form')
    </form>
</div>
@endsection
