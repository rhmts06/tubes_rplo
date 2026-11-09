@extends('layouts.guest')
@section('title', 'Daftar Akun')

@section('content')
    <div class="login-header">
        <h2>DAFTAR AKUN</h2>
        <p>Kelola kasir, stok, dan laporan tokomu dengan mudah.</p>
    </div>

    @if (isset($errors) && $errors->any())
        <div class="login-alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="login-form register-form" novalidate>
        @csrf

        <div class="login-field">
            <label for="store_name" class="login-label">Nama warung</label>
            <div class="login-input-wrap">
                <input
                    id="store_name"
                    name="store_name"
                    type="text"
                    value="{{ old('store_name') }}"
                    autocomplete="organization"
                    placeholder="Contoh: Toko Berkah"
                    class="login-input @error('store_name') is-invalid @enderror"
                    autofocus
                    required
                >
                <span class="login-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M20 4H4v2h16V4zm1 10v-2l-1-5H4l-1 5v2h1v6h10v-6h4v6h2v-6h1zm-9 4H6v-4h6v4z"/>
                    </svg>
                </span>
            </div>
            @error('store_name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="login-field">
            <label for="name" class="login-label">Nama pemilik</label>
            <div class="login-input-wrap">
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    autocomplete="name"
                    placeholder="Nama lengkap Anda"
                    class="login-input @error('name') is-invalid @enderror"
                    required
                >
                <span class="login-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                    </svg>
                </span>
            </div>
            @error('name')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="login-field">
            <label for="email" class="login-label">Email</label>
            <div class="login-input-wrap">
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    placeholder="nama@email.com"
                    class="login-input @error('email') is-invalid @enderror"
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

        <div class="login-field">
            <label for="password" class="login-label">Password</label>
            <div class="login-input-wrap">
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Min. 8 karakter"
                    class="login-input @error('password') is-invalid @enderror"
                    required
                >
                <button type="button" class="login-toggle-pw" aria-label="Lihat password" title="Lihat password" tabindex="-1">
                    <svg class="icon-eye-slash" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.44-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
                    </svg>
                    <svg class="icon-eye-open" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zm0 12.5c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    </svg>
                </button>
            </div>
            @error('password')<p class="field-error">{{ $message }}</p>@enderror
        </div>

        <div class="login-field">
            <label for="password_confirmation" class="login-label">Ulangi password</label>
            <div class="login-input-wrap">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    placeholder="Ulangi password"
                    class="login-input"
                    required
                >
                <button type="button" class="login-toggle-pw" aria-label="Lihat password" title="Lihat password" tabindex="-1">
                    <svg class="icon-eye-slash" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.83l2.92 2.92c1.51-1.26 2.7-2.89 3.44-4.75-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/>
                    </svg>
                    <svg class="icon-eye-open" viewBox="0 0 24 24" aria-hidden="true" style="display: none;">
                        <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zm0 12.5c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
                    </svg>
                </button>
            </div>
        </div>

        <button type="submit" class="login-submit">BUAT AKUN</button>

        <div class="login-foot">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk.</a>
        </div>
    </form>
@endsection
