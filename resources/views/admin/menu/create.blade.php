@extends('layouts.app')

@section('title', 'Tambah Menu - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Tambah Menu</h1></div>
    <form method="POST" action="{{ route('admin.menu.store') }}" enctype="multipart/form-data" class="form-card">
        @include('admin.menu._form')
    </form>
</div>
@endsection
