@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Halo, {{ auth()->user()->name }}</h1>
        <p>{{ now()->translatedFormat('l, j F Y') }}</p>
    </div>
</div>

<div class="dash-top">
    <section class="today" aria-labelledby="today-label">
        <div>
            <div class="label" id="today-label">Penjualan hari ini</div>
            <div class="amount num">@rupiah($todaySales)</div>
            <div class="delta">
                @if (is_null($change))
                    @if ($todaySales > 0) Kemarin belum ada penjualan. @else Belum ada penjualan hari ini. @endif
                @elseif ($change > 0)
                    <b>Naik {{ $change }}%</b> dari kemarin (@rupiah($yesterdaySales))
                @elseif ($change < 0)
                    <b>Turun {{ abs($change) }}%</b> dari kemarin (@rupiah($yesterdaySales))
                @else
                    Sama dengan kemarin (@rupiah($yesterdaySales))
                @endif
            </div>
        </div>
        <div class="today-foot">
            <span class="delta">{{ $todayCount }} transaksi hari ini</span>
            <a class="btn btn-primary" href="{{ route('pos.index') }}"><x-icon name="cart" :size="18" /> Mulai transaksi</a>
        </div>
    </section>

    <section class="panel" aria-labelledby="week-title">
        <div class="panel-head"><h2 id="week-title">Penjualan 7 hari terakhir</h2></div>
        <div class="bars" role="img" aria-label="Grafik penjualan 7 hari terakhir">
            @foreach ($week as $day)
                <div class="bar {{ $day['is_today'] ? 'is-today' : '' }}" title="@rupiah($day['total'])">
                    <div class="col" style="height: {{ max(3, round($day['total'] / $weekMax * 100)) }}%"></div>
                    <span>{{ $day['label'] }}</span>
                </div>
            @endforeach
        </div>
    </section>
</div>

<section class="panel" style="margin-top:16px" aria-labelledby="low-title">
    <div class="panel-head">
        <h2 id="low-title">Stok menipis @if($lowStock->count())<span class="badge low">{{ $lowStock->count() }} produk</span>@endif</h2>
        <a href="{{ route('products.index', ['low' => 1]) }}">Lihat di stok</a>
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
                    <div style="display:flex;align-items:center;gap:10px">
                        <span class="badge {{ $product->stock === 0 ? 'out' : 'low' }}">{{ $product->stock === 0 ? 'Habis' : 'Sisa '.$product->stock }}</span>
                        <a class="btn btn-ghost btn-sm" href="{{ route('products.edit', $product) }}">Tambah stok</a>
                    </div>
                </li>
            @endforeach
        </ul>
    @endif
</section>
@endsection
