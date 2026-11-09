@extends('layouts.guest')
@section('title', 'Verifikasi Email')

@section('content')
    <div class="verify-content">
        <div class="verify-icon-wrap">
            <div class="verify-icon-circle">
                <svg viewBox="0 0 24 24" class="verify-icon-svg" aria-hidden="true">
                    <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                </svg>
            </div>
        </div>

        <div class="login-header verify-header">
            <h2>VERIFIKASI EMAIL</h2>
            <p>Kami telah mengirim tautan verifikasi ke:</p>
        </div>

        <div class="verify-email-badge">
            <svg viewBox="0 0 24 24" class="verify-badge-icon" aria-hidden="true">
                <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
            </svg>
            <span class="verify-email-address">{{ auth()->user()->email ?? 'email Anda' }}</span>
        </div>

        <p class="verify-instruction">
            Buka email tersebut dan klik tautannya untuk mulai memakai <strong>WarungKu</strong>.
        </p>

        <x-flash />

        @if ($localLink)
            <div class="verify-local-card">
                <div class="verify-local-label">
                    <span class="verify-local-dot"></span>
                    <span>Mode lokal: email ditulis ke <code>storage/logs</code></span>
                </div>
                <a class="login-submit verify-local-btn" href="{{ $localLink }}">
                    VERIFIKASI SEKARANG
                </a>
            </div>
        @endif

        <div class="verify-actions">
            <form method="POST" action="{{ route('verification.send') }}" class="verify-form">
                @csrf
                <button class="verify-btn-resend" type="submit">
                    <svg viewBox="0 0 24 24" class="verify-btn-icon" aria-hidden="true">
                        <path d="M17.65 6.35C16.2 4.9 14.21 4 12 4c-4.42 0-7.99 3.58-7.99 8s3.57 8 7.99 8c3.73 0 6.84-2.55 7.73-6h-2.08c-.82 2.33-3.04 4-5.65 4-3.31 0-6-2.69-6-6s2.69-6 6-6c1.66 0 3.14.69 4.22 1.78L13 11h7V4l-2.35 2.35z"/>
                    </svg>
                    Kirim ulang tautan
                </button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="verify-form">
                @csrf
                <button class="verify-btn-logout" type="submit">
                    Keluar
                </button>
            </form>
        </div>
    </div>
@endsection
