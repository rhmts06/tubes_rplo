@extends('layouts.guest')
@section('title', 'Lupa Password')

@section('content')
    <div class="login-header">
        <div class="login-logo-mark">
            <img src="{{ asset('images/logo-login.png') }}" alt="Logo WarungKu">
        </div>
        <span class="login-eyebrow">Pemulihan Akun</span>
        <h2>Pulihkan Password</h2>
        <p>Masukkan email akun warung Anda. Kami akan mengirimkan tautan khusus untuk membuat password baru.</p>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="login-alert">
            {{ $errors->first() }}
        </div>
    @endif

    @if (session('error'))
        <div class="login-alert">
            {{ session('error') }}
        </div>
    @endif

    @if (session('success'))
        <div class="login-alert login-alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('local_link'))
        <div class="verify-local-card" style="max-width: 360px; margin: 0 auto 18px;">
            <div class="verify-local-label">
                <span class="verify-local-dot"></span>
                <span>Mode lokal: email ditulis ke <code>storage/logs</code></span>
            </div>
            <a class="login-submit verify-local-btn" href="{{ session('local_link') }}">
                Buka Tautan Reset Password
            </a>
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="login-form" novalidate>
        @csrf

        <div class="login-field">
            <label for="email" class="login-label">Email Akun Warung</label>
            <div class="login-input-wrap">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="Masukkan email terdaftar (contoh: warung@email.com)"
                    class="login-input @error('email') is-invalid @enderror"
                    autofocus
                    required
                >
                <span class="login-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                    </svg>
                </span>
            </div>
            @error('email')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <button class="login-submit" type="submit">
            <span>Kirim Tautan Pemulihan</span>
            <x-icon name="chevron-right" :size="18" />
        </button>

        <div class="login-foot">
            Ingat password Anda? <a href="{{ route('login') }}">Kembali ke halaman masuk</a>
        </div>
    </form>
@endsection
