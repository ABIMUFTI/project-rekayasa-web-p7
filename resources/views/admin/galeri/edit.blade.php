@extends('layouts.app')

@section('title', 'Ubah Foto - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Ubah Foto Galeri</h1></div>
    <form method="POST" action="{{ route('admin.galeri.update', $galeri->id) }}" enctype="multipart/form-data" class="form-card">
        @method('PUT')
        @include('admin.galeri._form')
    </form>
</div>
@endsection
