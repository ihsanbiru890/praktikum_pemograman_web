@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="auth-wrap">
    <section class="card">
        <span class="badge">Akun Baru</span>
        <h2 style="margin: .6rem 0 .25rem;">Buat Akun</h2>
        <p class="muted text-sm" style="margin-top: 0;">
            Daftar gratis untuk mulai menulis dan menerbitkan berita.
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

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <label for="name">Nama Lengkap</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}"
                   placeholder="Masukkan nama Anda" required autofocus>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}"
                   placeholder="nama@example.com" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Minimal 8 karakter" required>

            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation"
                   placeholder="Ulangi password" required>

            <div style="margin-top: 1.25rem; display: flex; flex-direction: column; gap: .75rem;">
                <button type="submit" class="btn-primary" style="width: 100%;">Register</button>
                <p class="muted text-sm" style="margin: 0; text-align: center;">
                    Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
                </p>
            </div>
        </form>
    </section>
</div>
@endsection
