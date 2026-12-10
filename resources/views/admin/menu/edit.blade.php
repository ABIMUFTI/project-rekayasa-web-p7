@extends('layouts.app')

@section('title', 'Ubah Menu - Admin')

@push('styles')
    @include('admin._styles')
@endpush

@section('content')
<div class="container admin">
    <div class="admin-head"><h1>Ubah Menu</h1></div>
    <form method="POST" action="{{ route('admin.menu.update', $menu->id) }}" enctype="multipart/form-data" class="form-card">
        @method('PUT')
        @include('admin.menu._form')
    </form>
</div>
@endsection
