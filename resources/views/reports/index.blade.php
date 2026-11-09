@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<div class="page-head">
    <div>
        <h1>Laporan transaksi</h1>
        <p>Rekap penjualan berdasarkan periode.</p>
    </div>
    @php
        $exportQuery = request()->query();
        unset($exportQuery['page']);
    @endphp
    <div class="report-actions">
        <a class="btn btn-ghost" href="{{ route('reports.pdf', $exportQuery) }}">Cetak PDF</a>
        <a class="btn btn-primary" href="{{ route('reports.export', $exportQuery) }}">Unduh CSV</a>
    </div>
</div>

<nav class="range" aria-label="Periode laporan">
    @foreach ($ranges as $key => $label)
        @php
            $rangeQuery = request()->query();
            $rangeQuery['range'] = $key;
            unset($rangeQuery['page']);
        @endphp
        <a href="{{ route('reports.index', $rangeQuery) }}" class="{{ $range === $key ? 'active' : '' }}" @if($range === $key) aria-current="true" @endif>{{ $label }}</a>
    @endforeach
</nav>

@if ($range === 'custom')
    <form class="custom-range" method="GET" action="{{ route('reports.index') }}">
        <input type="hidden" name="range" value="custom">
        @if ($method !== 'all')
            <input type="hidden" name="metode" value="{{ $method }}">
        @endif
        <div class="field"><label for="from">Dari</label><input class="input" type="date" id="from" name="from" value="{{ $from->toDateString() }}"></div>
        <div class="field"><label for="to">Sampai</label><input class="input" type="date" id="to" name="to" value="{{ $to->toDateString() }}"></div>
        <button class="btn btn-primary" type="submit">Tampilkan</button>
    </form>
    @error('to')<p class="error" style="margin-bottom:12px">{{ $message }}</p>@enderror
@endif

<p class="period-note">
    {{ $from->isSameDay($to) ? $from->translatedFormat('j F Y') : $from->translatedFormat('j F Y').' – '.$to->translatedFormat('j F Y') }}
</p>

<div class="stats" style="--cols:4">
    <div><div class="label">Total penjualan</div><div class="value num green">@rupiah($summary['total'])</div></div>
    <div><div class="label">Pendapatan tunai</div><div class="value num">@rupiah($summary['cash'])</div></div>
    <div><div class="label">Pendapatan utang</div><div class="value num" style="color:var(--amber)">@rupiah($summary['debt'])</div></div>
    <div><div class="label">Laba kotor</div><div class="value num">@rupiah($summary['profit'])</div></div>
</div>

<section class="panel" style="padding:8px 16px">
    <div class="panel-head" style="margin:12px 4px 8px; flex-wrap:wrap; gap:10px;">
        <h2>{{ number_format($transactions->total(), 0, ',', '.') }} transaksi</h2>
        <div class="trx-filter" role="tablist" aria-label="Filter metode transaksi">
            @php
                $cleanQuery = request()->query();
                unset($cleanQuery['metode'], $cleanQuery['method'], $cleanQuery['payment_method'], $cleanQuery['page']);
            @endphp
            <a href="{{ route('reports.index', $cleanQuery) }}"
               class="trx-filter-item {{ $method === 'all' ? 'active' : '' }}"
               role="tab"
               aria-selected="{{ $method === 'all' ? 'true' : 'false' }}">
                Semua <span class="trx-filter-count">{{ $methodCounts['all'] }}</span>
            </a>
            <a href="{{ route('reports.index', array_merge($cleanQuery, ['metode' => 'tunai'])) }}"
               class="trx-filter-item {{ $method === 'tunai' ? 'active' : '' }}"
               role="tab"
               aria-selected="{{ $method === 'tunai' ? 'true' : 'false' }}">
                Tunai <span class="trx-filter-count">{{ $methodCounts['tunai'] }}</span>
            </a>
            <a href="{{ route('reports.index', array_merge($cleanQuery, ['metode' => 'utang'])) }}"
               class="trx-filter-item {{ $method === 'utang' ? 'active debt' : '' }}"
               role="tab"
               aria-selected="{{ $method === 'utang' ? 'true' : 'false' }}">
                Utang <span class="trx-filter-count">{{ $methodCounts['utang'] }}</span>
            </a>
        </div>
    </div>

    @forelse ($transactions as $trx)
        <details class="trx">
            <summary>
                <div>
                    <div class="code">{{ $trx->code }}</div>
                    <div class="when">{{ $trx->created_at->translatedFormat('j M Y, H:i') }}</div>
                </div>
                <div class="amt num">@rupiah($trx->total)</div>
                <div class="tag">
                    <span class="badge {{ $trx->payment_method === 'utang' ? 'debt' : '' }}">{{ $trx->method_label }}</span>
                    @if ($trx->customer_name)<span class="muted">{{ $trx->customer_name }}</span>@endif
                    <span class="muted">{{ $trx->items->sum('quantity') }} barang</span>
                </div>
            </summary>
            <div class="trx-items">
                <table>
                    @foreach ($trx->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td class="r num">{{ $item->quantity }} × @rupiah($item->price)</td>
                            <td class="r num"><strong>@rupiah($item->subtotal)</strong></td>
                        </tr>
                    @endforeach
                </table>
            </div>
        </details>
    @empty
        <div class="empty">
            <strong>Belum ada transaksi {{ $method === 'all' ? '' : ($method === 'utang' ? 'utang' : 'tunai') }} pada periode ini.</strong>
            Transaksi yang disimpan dari <a href="{{ route('pos.index') }}">halaman kasir</a> akan tampil di sini.
        </div>
    @endforelse

    {{ $transactions->links('pagination.warungku') }}
    <div style="height:12px"></div>
</section>
@endsection
