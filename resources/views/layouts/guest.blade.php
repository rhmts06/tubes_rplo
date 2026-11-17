@extends('layouts.base')

@section('body')
@if (request()->routeIs('login', 'register', 'verification.notice', 'password.request', 'password.reset'))
<div class="guest guest-login {{ request()->routeIs('register') ? 'guest-register' : '' }} {{ request()->routeIs('verification.notice') ? 'guest-verify' : '' }} {{ request()->routeIs('password.request', 'password.reset') ? 'guest-password' : '' }}">
    <button type="button" class="theme-toggle-btn guest-theme-toggle" data-theme-toggle aria-label="Ubah ke Mode Dark" title="Ubah ke Mode Dark">
        <svg class="theme-icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path>
        </svg>
        <svg class="theme-icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="5"></circle>
            <line x1="12" y1="1" x2="12" y2="3"></line>
            <line x1="12" y1="21" x2="12" y2="23"></line>
            <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line>
            <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line>
            <line x1="1" y1="12" x2="3" y2="12"></line>
            <line x1="21" y1="12" x2="23" y2="12"></line>
            <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line>
            <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line>
        </svg>
        <span data-theme-label>Dark</span>
    </button>
    <div class="guest-card">
        <!-- Left Brand & Information Side -->
        <aside class="guest-visual">
            <div class="guest-visual-pattern" aria-hidden="true"></div>

            <div class="guest-brand-header">
                <div class="guest-logo-badge">
                    <img src="{{ asset('images/logo-login.png') }}" alt="Logo WarungKu" class="guest-brand-logo">
                </div>
                <div class="guest-brand-title">
                    <strong>WarungKu</strong>
                    <span>Manajemen Digital UMKM</span>
                </div>
            </div>

            <div class="guest-info-body">
                <span class="guest-info-pill">Platform Kasir & Inventaris Warung</span>
                <h1 class="guest-info-headline">Kelola Warung Lebih Mudah, Cepat, dan Terukur.</h1>
                <p class="guest-info-desc">
                    <strong>WarungKu</strong> adalah website manajemen digital terpadu yang membantu pemilik warung mengelola transaksi harian, memantau ketersediaan stok barang, hingga melihat rekap laporan keuntungan secara otomatis.
                </p>

                <div class="guest-feature-list">
                    <div class="guest-feature-item">
                        <div class="guest-feature-icon">
                            <x-icon name="cart" :size="18" />
                        </div>
                        <div class="guest-feature-text">
                            <strong>Kasir Digital (POS) Praktis</strong>
                            <span>Layani pembelian tunai maupun pencatatan utang pelanggan dengan cepat.</span>
                        </div>
                    </div>

                    <div class="guest-feature-item">
                        <div class="guest-feature-icon">
                            <x-icon name="box" :size="18" />
                        </div>
                        <div class="guest-feature-text">
                            <strong>Kontrol Stok Otomatis</strong>
                            <span>Pantau sisa barang secara real-time dengan peringatan stok menipis.</span>
                        </div>
                    </div>

                    <div class="guest-feature-item">
                        <div class="guest-feature-icon">
                            <x-icon name="chart" :size="18" />
                        </div>
                        <div class="guest-feature-text">
                            <strong>Laporan & Analisis Laba</strong>
                            <span>Rekapitulasi omzet harian, mingguan, dan bulanan beserta laba kotor.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="guest-visual-footer">
                <span>&copy; {{ date('Y') }} WarungKu &bull; Sistem Manajemen Warung Digital</span>
            </div>
        </aside>

        <!-- Right Form Side -->
        <main class="guest-main">
            @yield('content')
        </main>
    </div>
</div>
@else
<div class="guest">
    <div class="guest-card">
        <a href="{{ route('login') }}" class="guest-logo">
            <img src="{{ asset('images/logo.png') }}" alt="Manajemen Digital">
        </a>
        <div class="panel">
            @yield('content')
        </div>
        @yield('foot')
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.login-toggle-pw').forEach(function (btn) {
            var wrap = btn.closest('.login-input-wrap');
            if (!wrap) return;
            var input = wrap.querySelector('input');
            if (!input) return;

            var autoCloseTimer = null;
            var pressStartTime = 0;

            function show() {
                input.type = 'text';
                btn.setAttribute('aria-label', 'Password terlihat');
                btn.setAttribute('title', 'Password terlihat');
                var eyeSlash = btn.querySelector('.icon-eye-slash');
                var eyeOpen = btn.querySelector('.icon-eye-open');
                if (eyeSlash && eyeOpen) {
                    eyeSlash.style.display = 'none';
                    eyeOpen.style.display = 'block';
                }
            }

            function hide() {
                clearTimeout(autoCloseTimer);
                autoCloseTimer = null;
                input.type = 'password';
                btn.setAttribute('aria-label', 'Lihat password');
                btn.setAttribute('title', 'Lihat password');
                var eyeSlash = btn.querySelector('.icon-eye-slash');
                var eyeOpen = btn.querySelector('.icon-eye-open');
                if (eyeSlash && eyeOpen) {
                    eyeSlash.style.display = 'block';
                    eyeOpen.style.display = 'none';
                }
            }

            btn.addEventListener('pointerdown', function (e) {
                if (e.button !== 0 && e.pointerType === 'mouse') return;
                if (input.type === 'text') {
                    hide();
                    pressStartTime = 0;
                    return;
                }
                pressStartTime = Date.now();
                clearTimeout(autoCloseTimer);
                show();
            });

            function onPointerUp() {
                if (!pressStartTime) return;
                var duration = Date.now() - pressStartTime;
                pressStartTime = 0;

                if (duration >= 250) {
                    hide();
                } else {
                    clearTimeout(autoCloseTimer);
                    autoCloseTimer = setTimeout(function () {
                        hide();
                    }, 1200);
                }
            }

            btn.addEventListener('pointerup', onPointerUp);
            btn.addEventListener('pointercancel', hide);
            btn.addEventListener('mouseleave', function () {
                if (pressStartTime && Date.now() - pressStartTime >= 250) {
                    pressStartTime = 0;
                    hide();
                }
            });

            btn.addEventListener('click', function (e) {
                e.preventDefault();
                input.focus();
                if (!pressStartTime && input.type === 'password') {
                    show();
                    clearTimeout(autoCloseTimer);
                    autoCloseTimer = setTimeout(function () {
                        hide();
                    }, 1200);
                }
            });
        });
    });
</script>
@endpush
