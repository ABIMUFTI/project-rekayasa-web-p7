@extends('layouts.app')

@section('title', 'Ubah Artikel - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Ubah Artikel</h1></div>
    <form method="POST" action="{{ route('admin.artikel.update', $artikel->id) }}" enctype="multipart/form-data" class="form-card">
        @method('PUT')
        @include('admin.artikel._form')
    </form>
</div>
@endsection
