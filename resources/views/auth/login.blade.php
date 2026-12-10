@extends('layouts.app')

@section('title', 'Login Admin')

@push('styles')
<style>
    .login-wrap { min-height: 70vh; display: grid; place-items: center; padding: 48px 20px 0; }
    .login-card { background: #fff; border-radius: 28px; padding: 36px 32px; width: 100%; max-width: 420px; box-shadow: 0 10px 40px rgba(224, 70, 124, .15); }
    .login-card h1 { font-size: 2rem; color: var(--rose-dark); margin-bottom: 6px; }
    .login-card .sub { color: var(--plum-soft); margin-bottom: 24px; }
    .field { margin-bottom: 18px; }
    .field label { display: block; font-weight: 700; margin-bottom: 6px; }
    .field input { width: 100%; padding: 12px 16px; border: 2px solid var(--blush); border-radius: 14px; font: inherit; background: var(--cream); }
    .field input:focus { outline: none; border-color: var(--rose); }
    .error { color: #c0213f; font-size: .92rem; margin-top: 6px; }
    .alert-ok { background: #e6f7ec; color: #1f6b3a; padding: 10px 14px; border-radius: 12px; margin-bottom: 16px; }
    .login-card .btn { width: 100%; border: 0; cursor: pointer; font-family: inherit; }
</style>
@endpush

@section('content')
<div class="login-wrap">
    <div class="login-card">
        <h1>Login Admin</h1>
        <p class="sub">Masuk untuk mengelola website Mie Ayam &amp; Pangsit Gemoy.</p>

        @if (session('success'))
            <div class="alert-ok">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" autofocus>
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password">
                @error('password') <div class="error">{{ $message }}</div> @enderror
            </div>
            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
    </div>
</div>
@endsection
