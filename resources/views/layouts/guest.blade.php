@extends('layouts.base')

@section('body')
@if (request()->routeIs('login', 'register', 'verification.notice'))
<div class="guest guest-login {{ request()->routeIs('register') ? 'guest-register' : '' }} {{ request()->routeIs('verification.notice') ? 'guest-verify' : '' }}">
    <div class="guest-card">
        <!-- SVG wave background inside card in WarungKu Dashboard Deep Green -->
        <svg class="guest-wave-bg" viewBox="0 0 1000 600" preserveAspectRatio="none" aria-hidden="true">
            <!-- Light translucent wedge -->
            <path d="M 230 0 L 375 0 C 430 130 485 240 500 330 C 440 270 380 190 320 120 Z" fill="rgba(184, 217, 197, 0.2)" />
            <!-- Main dashboard deep green wave -->
            <path d="
                M 0 0 
                L 230 0 
                C 290 80 340 180 380 260
                C 430 360 520 430 512 505
                C 502 555 480 582 445 600
                L 0 600 
                Z" 
                fill="#0f3d26"
            />
        </svg>

        <!-- Left Visual Side -->
        <aside class="guest-visual">
            <div class="guest-welcome">{{ request()->routeIs('register') ? 'Register' : (request()->routeIs('verification.notice') ? 'Verify' : 'Welcome') }}</div>

            <div class="guest-illustration">
                <img src="{{ asset('images/logo-white.png') }}" alt="Kasir Digital" class="guest-brand-logo">
            </div>

            <div class="guest-subtext">Kasir Manajemen Digital</div>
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
            <img src="{{ asset('images/logo.png') }}" alt="Kasir Digital">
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
