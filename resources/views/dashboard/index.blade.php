@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-dashboard">
    <section class="dashboard-hero">
        <div class="dashboard-hero-copy">
            <span class="dashboard-eyebrow">Ringkasan hari ini</span>
            <h2>Selamat datang, {{ auth()->user()->name }}.</h2>
            <p>
                @if ($lowStock->isEmpty())
                    Warung berjalan baik. Semua stok produk masih aman.
                @else
                    Ada {{ $lowStock->count() }} produk yang perlu segera ditambah stoknya.
                @endif
            </p>
            <a class="btn dashboard-hero-action" href="{{ route('pos.index') }}">
                Mulai transaksi <x-icon name="chevron-right" :size="18" />
            </a>
        </div>
        <div class="dashboard-hero-mark" aria-hidden="true">
            <img src="{{ asset('images/warungku-store-icon.png') }}" alt="" class="dashboard-hero-logo">
        </div>
    </section>

    <section class="mobile-store-card" aria-label="Informasi warung">
        <div class="mobile-store-head">
            <span class="mobile-store-icon">
                <x-icon name="store" :size="18" />
            </span>
            <div class="mobile-store-title">
                <strong>{{ auth()->user()->store_name }}</strong>
                <span>Dikelola oleh {{ auth()->user()->name }}</span>
            </div>
            <div class="mobile-store-actions">
                <a href="{{ route('store.show') }}" class="mobile-store-btn" title="Detail informasi warung">
                    Detail
                </a>
                <a href="{{ route('store.edit') }}" class="mobile-store-btn primary" title="Edit informasi warung">
                    <x-icon name="edit" :size="13" />
                    <span>Edit</span>
                </a>
            </div>
        </div>
        <div class="mobile-store-meta">
            <div class="mobile-store-meta-item">
                <x-icon name="map-pin" :size="13" />
                <span>{{ auth()->user()->store_address ?: 'Alamat belum diisi' }}</span>
            </div>
            <div class="mobile-store-meta-item">
                <x-icon name="phone" :size="13" />
                <span>{{ auth()->user()->store_phone ?: 'No. HP belum diisi' }}</span>
            </div>
        </div>
    </section>

    <section class="dashboard-stats" aria-label="Statistik hari ini">
        <article class="dashboard-stat">
            <span class="stat-icon sales"><x-icon name="chart" :size="19" /></span>
            <span class="label">Penjualan hari ini</span>
            <strong class="value num">@rupiah($todaySales)</strong>
            <span class="stat-note">
                @if (is_null($change))
                    {{ $todaySales > 0 ? 'Kemarin belum ada penjualan' : 'Belum ada penjualan hari ini' }}
                @elseif ($change > 0)
                    Naik {{ $change }}% dari kemarin
                @elseif ($change < 0)
                    Turun {{ abs($change) }}% dari kemarin
                @else
                    Sama dengan kemarin
                @endif
            </span>
        </article>
        <article class="dashboard-stat">
            <span class="stat-icon transactions"><x-icon name="cart" :size="19" /></span>
            <span class="label">Transaksi hari ini</span>
            <strong class="value num">{{ number_format($todayCount, 0, ',', '.') }}</strong>
            <span class="stat-note">
                Rata-rata @rupiah($todayCount > 0 ? (int) round($todaySales / $todayCount) : 0) per transaksi
            </span>
        </article>
        <article class="dashboard-stat">
            <span class="stat-icon stock"><x-icon name="box" :size="19" /></span>
            <span class="label">Stok menipis</span>
            <strong class="value num">{{ number_format($lowStock->count(), 0, ',', '.') }} produk</strong>
            <span class="stat-note">{{ $lowStock->isEmpty() ? 'Semua stok masih aman' : 'Perlu segera ditambah' }}</span>
        </article>
    </section>

    <div class="dashboard-grid">
        <section class="panel dashboard-week" aria-labelledby="week-title">
            <div class="panel-head">
                <div>
                    <h2 id="week-title">Penjualan mingguan</h2>
                    <p class="panel-caption">7 hari terakhir</p>
                </div>
                @if (! is_null($change))
                    <span class="week-change {{ $change < 0 ? 'negative' : '' }}">
                        {{ $change > 0 ? '+' : '' }}{{ $change }}%
                    </span>
                @endif
            </div>
            <div class="bars" role="img" aria-label="Grafik penjualan 7 hari terakhir">
                @foreach ($week as $day)
                    <div class="bar {{ $day['is_today'] ? 'is-today' : '' }}" title="@rupiah($day['total'])">
                        <div class="bar-track">
                            <small class="bar-val num">
                                @if ($day['total'] >= 1000000)
                                    {{ number_format($day['total'] / 1000000, 1, ',', '.') }}jt
                                @elseif ($day['total'] >= 1000)
                                    {{ round($day['total'] / 1000) }}rb
                                @else
                                    {{ $day['total'] }}
                                @endif
                            </small>
                            <div class="col" style="height: {{ max(4, round($day['total'] / $weekMax * 100)) }}%"></div>
                        </div>
                        <span>{{ $day['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="panel dashboard-low-stock" aria-labelledby="low-title">
            <div class="panel-head">
                <div>
                    <h2 id="low-title">Stok perlu perhatian</h2>
                    <p class="panel-caption">Segera lakukan restok</p>
                </div>
                <a href="{{ route('products.index', ['low' => 1]) }}">Lihat semua</a>
            </div>

            @if ($lowStock->isEmpty())
                <div class="empty"><strong>Semua stok masih aman.</strong>Produk yang hampir habis akan muncul di sini.</div>
            @else
                <ul class="low-list">
                    @foreach ($lowStock as $product)
                        <li>
                            <div>
                                <strong>{{ $product->name }}</strong>
                                <div class="meta">{{ $product->category->name }} · batas {{ $product->min_stock }}</div>
                            </div>
                            <div class="low-stock-actions">
                                <span class="badge {{ $product->stock === 0 ? 'out' : 'low' }}">{{ $product->stock === 0 ? 'Habis' : 'Sisa '.$product->stock }}</span>
                                <a class="btn btn-ghost btn-sm" href="{{ route('products.edit', $product) }}">Tambah stok</a>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
</div>
@endsection
