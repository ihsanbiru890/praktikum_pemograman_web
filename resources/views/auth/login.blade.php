@extends('layouts.app')

@section('title', 'Login')

@section('content')
<div class="auth-wrap">
    <section class="card">
        <span class="badge">Autentikasi</span>
        <h2 style="margin: .6rem 0 .25rem;">Masuk ke Akun</h2>
        <p class="muted text-sm" style="margin-top: 0;">
            Masuk untuk mengelola berita dan mengakses dashboard Anda.
        </p>

        @if ($errors->any())
            <div class="error">
                <strong>Terjadi kesalahan:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@example.com" required autofocus>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Masukkan password" required>

            <label style="display: flex; align-items: center; gap: .5rem; font-weight: 500; cursor: pointer;">
                <input type="checkbox" name="remember"> Ingat saya
            </label>

            <div style="margin-top: 1.25rem; display: flex; flex-direction: column; gap: .75rem;">
                <button type="submit" class="btn-primary" style="width: 100%;">Login</button>
                <p class="muted text-sm" style="margin: 0; text-align: center;">
                    Belum punya akun? <a href="{{ route('register') }}">Daftar sekarang</a>
                </p>
            </div>
        </form>
    </section>
</div>
@endsection
