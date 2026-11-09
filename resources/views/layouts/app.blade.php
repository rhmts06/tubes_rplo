@extends('layouts.base')

@php
    $nav = [
        ['route' => 'dashboard',      'match' => 'dashboard',  'label' => 'Dashboard', 'icon' => 'home'],
        ['route' => 'pos.index',      'match' => 'pos.*',      'label' => 'Kasir',     'icon' => 'cart'],
        ['route' => 'products.index', 'match' => 'products.*', 'label' => 'Stok',      'icon' => 'box'],
        ['route' => 'reports.index',  'match' => 'reports.*',  'label' => 'Laporan',   'icon' => 'chart'],
    ];
@endphp

@section('body')
<div class="shell">
    {{-- Sidebar (desktop) --}}
    <aside class="side">
        <a href="{{ route('dashboard') }}" class="logo">
            <img src="{{ asset('images/logo-mark.png') }}" alt="">
            <span>Kasir Digital</span>
        </a>
        <nav aria-label="Menu utama">
            @foreach ($nav as $item)
                <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'active' : '' }}" @if(request()->routeIs($item['match'])) aria-current="page" @endif>
                    <x-icon :name="$item['icon']" /> {{ $item['label'] }}
                </a>
            @endforeach
        </nav>
        <div class="account">
            <div class="account-store-card">
                <div class="account-store-head">
                    <div class="account-store-badge">
                        <x-icon name="store" :size="15" />
                    </div>
                    <div class="account-store-titles">
                        <span class="account-store-tag">Profil Warung</span>
                        <strong class="account-store-name" title="{{ auth()->user()->store_name }}">{{ auth()->user()->store_name }}</strong>
                    </div>
                    <a href="{{ route('store.edit') }}" class="account-edit-icon-btn" title="Edit info warung" aria-label="Edit info warung">
                        <x-icon name="edit" :size="13" />
                    </a>
                </div>

                <div class="account-store-body">
                    <div class="account-info-item" title="Pemilik Warung">
                        <div class="account-icon-chip">
                            <x-icon name="user" :size="12" />
                        </div>
                        <div class="account-info-text">
                            <span class="account-info-label">Pemilik</span>
                            <span class="account-info-value">{{ auth()->user()->name }}</span>
                        </div>
                    </div>

                    <div class="account-info-item" title="Alamat Warung">
                        <div class="account-icon-chip">
                            <x-icon name="map-pin" :size="12" />
                        </div>
                        <div class="account-info-text">
                            <span class="account-info-label">Alamat</span>
                            <span class="account-info-value">{{ auth()->user()->store_address }}</span>
                        </div>
                    </div>

                    <div class="account-info-item" title="Nomor HP">
                        <div class="account-icon-chip">
                            <x-icon name="phone" :size="12" />
                        </div>
                        <div class="account-info-text">
                            <span class="account-info-label">Nomor HP</span>
                            <span class="account-info-value">{{ auth()->user()->store_phone }}</span>
                        </div>
                    </div>
                </div>

                <a href="{{ route('store.edit') }}" class="account-edit-action-btn">
                    <x-icon name="edit" :size="13" />
                    <span>Edit Info Warung</span>
                </a>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-ghost btn-sm btn-block" type="submit"><x-icon name="logout" :size="16" /> Keluar</button>
            </form>
        </div>
    </aside>

    <div class="main">
        {{-- Bilah atas (mobile) --}}
        <header class="topbar">
            <div class="brand">
                <img src="{{ asset('images/logo-mark.png') }}" alt="">
                <div>
                    Kasir Digital
                    <div class="store">{{ auth()->user()->store_name }}</div>
                </div>
            </div>
            <div class="topbar-actions">
                <a href="{{ route('store.edit') }}" class="icon-btn" title="Edit info warung" aria-label="Edit info warung">
                    <x-icon name="edit" :size="16" />
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="icon-btn" type="submit" aria-label="Keluar" title="Keluar"><x-icon name="logout" :size="18" /></button>
                </form>
            </div>
        </header>

        {{-- Bilah Info Warung (mobile) --}}
        <div class="mobile-store-card">
            <div class="mobile-store-inner">
                <div class="mobile-store-head">
                    <div class="mobile-store-title-wrap">
                        <strong class="mobile-store-name">{{ auth()->user()->store_name }}</strong>
                        <span class="mobile-store-pill">Profil Warung</span>
                    </div>
                    <div style="display:flex;align-items:center;gap:6px">
                        <a href="{{ route('store.edit') }}" class="mobile-store-edit-btn">
                            <x-icon name="edit" :size="13" /> Edit
                        </a>
                        <button type="button" class="mobile-store-toggle-btn" id="mobileStoreToggle" aria-expanded="true" aria-label="Sembunyikan detail warung">
                            <x-icon name="minus" :size="13" class="toggle-icon-minus" />
                            <x-icon name="plus" :size="13" class="toggle-icon-plus" style="display:none;" />
                        </button>
                    </div>
                </div>
                <div class="mobile-store-grid" id="mobileStoreGrid">
                    <div class="mobile-store-row">
                        <x-icon name="user" :size="14" class="mobile-store-icon" />
                        <div class="mobile-store-meta">
                            <span class="mobile-store-label">Pemilik</span>
                            <span class="mobile-store-value">{{ auth()->user()->name }}</span>
                        </div>
                    </div>
                    <div class="mobile-store-row">
                        <x-icon name="phone" :size="14" class="mobile-store-icon" />
                        <div class="mobile-store-meta">
                            <span class="mobile-store-label">Nomor HP</span>
                            <span class="mobile-store-value">{{ auth()->user()->store_phone }}</span>
                        </div>
                    </div>
                    <div class="mobile-store-row full">
                        <x-icon name="map-pin" :size="14" class="mobile-store-icon" />
                        <div class="mobile-store-meta">
                            <span class="mobile-store-label">Alamat</span>
                            <span class="mobile-store-value">{{ auth()->user()->store_address }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <main class="content">
            <x-flash />
            @yield('content')
        </main>
    </div>

    {{-- Navigasi bawah (mobile) --}}
    <nav class="tabbar" aria-label="Menu utama">
        @foreach ($nav as $item)
            <a href="{{ route($item['route']) }}" class="{{ request()->routeIs($item['match']) ? 'active' : '' }}">
                <x-icon :name="$item['icon']" :size="22" />
                {{ $item['label'] }}
            </a>
        @endforeach
    </nav>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var toggleBtn = document.getElementById('mobileStoreToggle');
        var grid = document.getElementById('mobileStoreGrid');
        if (toggleBtn && grid) {
            var isCollapsed = localStorage.getItem('warungku_store_collapsed') === '1';
            function updateState(collapsed) {
                grid.style.display = collapsed ? 'none' : 'grid';
                toggleBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
                toggleBtn.setAttribute('aria-label', collapsed ? 'Tampilkan detail warung' : 'Sembunyikan detail warung');
                var minusIcon = toggleBtn.querySelector('.toggle-icon-minus');
                var plusIcon = toggleBtn.querySelector('.toggle-icon-plus');
                if (minusIcon && plusIcon) {
                    minusIcon.style.display = collapsed ? 'none' : 'block';
                    plusIcon.style.display = collapsed ? 'block' : 'none';
                }
            }
            if (isCollapsed) {
                updateState(true);
            }
            toggleBtn.addEventListener('click', function () {
                var currentlyCollapsed = grid.style.display === 'none';
                var nextCollapsed = !currentlyCollapsed;
                updateState(nextCollapsed);
                localStorage.setItem('warungku_store_collapsed', nextCollapsed ? '1' : '0');
            });
        }
    });
</script>
@endpush
