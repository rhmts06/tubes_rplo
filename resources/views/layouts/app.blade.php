@extends('layouts.base')

@php
    $nav = [
        ['route' => 'dashboard',      'match' => 'dashboard',  'label' => 'Dashboard',   'short' => 'Dashboard', 'icon' => 'grid'],
        ['route' => 'pos.index',      'match' => 'pos.*',      'label' => 'Kasir',       'short' => 'Kasir',     'icon' => 'cart'],
        ['route' => 'products.index', 'match' => 'products.*', 'label' => 'Stok Barang', 'short' => 'Stok',      'icon' => 'box'],
        ['route' => 'reports.index',  'match' => 'reports.*',  'label' => 'Laporan',     'short' => 'Laporan',   'icon' => 'chart'],
    ];
    $authUser = auth()->user();
@endphp

@section('body')
<div class="shell">
    <div class="side-backdrop" id="side-backdrop" aria-hidden="true"></div>

    <aside class="side" id="app-side" aria-label="Navigasi samping">
        <div class="side-top">
            <a href="{{ route('dashboard') }}" class="logo" aria-label="WarungKu">
                <img class="brand-mark" src="{{ asset('images/logo-sidebar.png') }}" alt="WarungKu">
            </a>
            <button type="button" class="icon-btn side-close-btn" id="side-close-btn" aria-label="Tutup menu">
                <x-icon name="x" :size="18" />
            </button>
        </div>

        <nav aria-label="Menu utama">
            <span class="nav-label">Menu utama</span>
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'active' : '' }}" @if(request()->routeIs($item['match'])) aria-current="page" @endif>
                    <x-icon :name="$item['icon']" /> {{ $item['label'] }}
                </a>
            @endforeach
            <a href="{{ route('store.show') }}" class="{{ request()->routeIs('store.*') ? 'active' : '' }}" @if(request()->routeIs('store.*')) aria-current="page" @endif>
                <x-icon name="store" /> Informasi Warung
            </a>
        </nav>

        <div class="side-footer">
            <form method="POST" action="{{ route('logout') }}" class="side-logout-form">
                @csrf
                <button class="side-logout-btn" type="submit">
                    <x-icon name="logout" :size="18" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button type="button" class="icon-btn mobile-menu-btn" id="mobile-menu-btn" aria-label="Buka menu navigasi" title="Menu & Info Warung">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="18" x2="15" y2="18"></line>
                    </svg>
                </button>
                <div class="topbar-heading">
                    <h1>@yield('title', 'WarungKu')</h1>
                    <p>{{ $authUser->store_name }} · {{ $authUser->name }}</p>
                </div>
            </div>
            <div class="topbar-actions">
                <button type="button" class="theme-toggle-btn" data-theme-toggle aria-label="Ubah ke Mode Dark" title="Ubah ke Mode Dark">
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
                <a href="{{ route('store.show') }}" class="topbar-store" title="Lihat informasi warung">
                    <x-icon name="store" :size="16" />
                    <span>{{ $authUser->store_name }}</span>
                </a>
            </div>
        </header>

        <main class="content">
            <x-flash />
            @yield('content')
        </main>
    </div>

    <nav class="tabbar" aria-label="Menu utama">
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'active' : '' }}" @if(request()->routeIs($item['match'])) aria-current="page" @endif>
                <x-icon :name="$item['icon']" :size="20" />
                <span>{{ $item['short'] }}</span>
            </a>
        @endforeach
        <a href="{{ route('store.show') }}" class="{{ request()->routeIs('store.*') ? 'active' : '' }}" @if(request()->routeIs('store.*')) aria-current="page" @endif>
            <x-icon name="store" :size="20" />
            <span>Warung</span>
        </a>
    </nav>
</div>

<div class="toast" id="toast" role="status" aria-live="polite"></div>
<script>
(() => {
    const STORAGE_KEY = 'warungku_active_toast';
    const RESTORE_CART_KEY = 'warungku_restored_cart';
    const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    let timer = null;
    let inPageCancelHandler = null;

    function getEl() {
        return document.getElementById('toast');
    }

    function clearStoredToast() {
        try {
            sessionStorage.removeItem(STORAGE_KEY);
        } catch (_) {}
    }

    function renderToast(state, isResumed) {
        const el = getEl();
        if (!el) return;

        const now = Date.now();
        const remaining = state.expiresAt - now;
        if (remaining <= 80) {
            clearStoredToast();
            el.classList.remove('show', 'is-resumed');
            return;
        }

        const elapsed = Math.max(0, state.duration - remaining);
        el.style.setProperty('--toast-duration', `${state.duration}ms`);
        el.style.setProperty('--toast-delay', `-${elapsed}ms`);

        el.innerHTML = `<span class="toast-icon" aria-hidden="true">✓</span>
            <span class="toast-content"><strong>${esc(state.title)}</strong><small>${esc(state.sub)}</small></span>
            <button type="button" class="toast-close" aria-label="Batalkan transaksi" title="Batalkan transaksi">×</button>
            <span class="toast-progress" aria-hidden="true"></span>`;

        if (isResumed) {
            el.classList.add('is-resumed', 'show');
        } else {
            el.classList.remove('show', 'is-resumed');
            void el.offsetWidth;
            el.classList.add('show');
        }

        clearTimeout(timer);
        timer = setTimeout(() => {
            el.classList.remove('show', 'is-resumed');
            clearStoredToast();
        }, remaining);

        const closeBtn = el.querySelector('.toast-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', async () => {
                clearTimeout(timer);
                el.classList.remove('show', 'is-resumed');
                clearStoredToast();

                if (state.snapshot) {
                    try {
                        sessionStorage.setItem(RESTORE_CART_KEY, JSON.stringify(state.snapshot));
                    } catch (_) {}
                }

                if (typeof inPageCancelHandler === 'function') {
                    inPageCancelHandler(state);
                    return;
                }

                if (state.cancelUrl) {
                    try {
                        const csrf = document.querySelector('meta[name="csrf-token"]');
                        await fetch(state.cancelUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf ? csrf.content : '',
                            },
                        });
                    } catch (_) {}
                    window.location.reload();
                }
            });
        }
    }

    window.WarungKuToast = {
        trigger({ title, sub, cancelUrl, snapshot, duration = 3000, onCancel }) {
            const now = Date.now();
            const state = {
                title,
                sub,
                cancelUrl: cancelUrl || null,
                snapshot: snapshot || null,
                duration,
                startedAt: now,
                expiresAt: now + duration,
            };
            inPageCancelHandler = onCancel || null;
            try {
                sessionStorage.setItem(STORAGE_KEY, JSON.stringify(state));
            } catch (_) {}
            renderToast(state, false);
        },
        setInPageCancelHandler(fn) {
            inPageCancelHandler = fn;
        },
        consumeRestoredCart() {
            try {
                const raw = sessionStorage.getItem(RESTORE_CART_KEY);
                if (!raw) return null;
                sessionStorage.removeItem(RESTORE_CART_KEY);
                return JSON.parse(raw);
            } catch (_) {
                return null;
            }
        },
        resume() {
            try {
                const raw = sessionStorage.getItem(STORAGE_KEY);
                if (!raw) return;
                const state = JSON.parse(raw);
                if (!state || !state.expiresAt || state.expiresAt <= Date.now()) {
                    clearStoredToast();
                    return;
                }
                renderToast(state, true);
            } catch (_) {
                clearStoredToast();
            }
        },
    };

    window.WarungKuToast.resume();

    // Navigasi drawer mobile (Sidebar & Informasi Warung)
    const side = document.getElementById('app-side');
    const backdrop = document.getElementById('side-backdrop');
    const openBtn = document.getElementById('mobile-menu-btn');
    const closeBtn = document.getElementById('side-close-btn');

    function openSide() {
        if (!side || !backdrop) return;
        side.classList.add('open');
        backdrop.classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeSide() {
        if (!side || !backdrop) return;
        side.classList.remove('open');
        backdrop.classList.remove('open');
        document.body.style.overflow = '';
    }

    if (openBtn) openBtn.addEventListener('click', openSide);
    if (closeBtn) closeBtn.addEventListener('click', closeSide);
    if (backdrop) backdrop.addEventListener('click', closeSide);
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && side && side.classList.contains('open')) {
            closeSide();
        }
    });
})();
</script>
@endsection
