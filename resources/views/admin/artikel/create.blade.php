@extends('layouts.app')

@section('title', 'Tambah Artikel - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Tambah Artikel</h1></div>
    <form method="POST" action="{{ route('admin.artikel.store') }}" enctype="multipart/form-data" class="form-card">
        @include('admin.artikel._form')
    </form>
</div>
@endsection
