@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="page-reports">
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

<div class="stats" style="--cols:5">
    <div><div class="label">Total penjualan</div><div class="value num green">@rupiah($summary['total'])</div></div>
    <div><div class="label">Pendapatan tunai</div><div class="value num">@rupiah($summary['cash'])</div></div>
    <div><div class="label">Pendapatan utang</div><div class="value num" style="color:var(--amber)">@rupiah($summary['debt'])</div></div>
    <div><div class="label">Pendapatan QRIS</div><div class="value num">@rupiah($summary['qris'])</div></div>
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
            <a href="{{ route('reports.index', array_merge($cleanQuery, ['metode' => 'qris'])) }}"
               class="trx-filter-item {{ $method === 'qris' ? 'active' : '' }}"
               role="tab"
               aria-selected="{{ $method === 'qris' ? 'true' : 'false' }}">
                QRIS <span class="trx-filter-count">{{ $methodCounts['qris'] }}</span>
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
                    @if ($trx->payment_method === 'utang')
                        <div class="trx-customer-inline-wrap" onclick="event.stopPropagation()">
                            <span class="trx-customer-display">
                                @if ($trx->customer_name)
                                    <strong class="trx-customer-name">{{ $trx->customer_name }}</strong>
                                @else
                                    <span class="trx-customer-empty">Tanpa nama</span>
                                @endif
                                <button type="button"
                                        class="trx-edit-customer-trigger"
                                        onclick="const display = this.closest('.trx-customer-display'); const form = display.nextElementSibling; display.hidden = true; form.hidden = false; form.querySelector('input').focus();"
                                        title="{{ $trx->customer_name ? 'Edit nama pengutang' : 'Tambah nama pengutang' }}">
                                    <x-icon name="edit" :size="12" />
                                    <span>{{ $trx->customer_name ? 'Edit nama' : 'Isi nama' }}</span>
                                </button>
                            </span>
                            <form method="POST" action="{{ route('reports.settle', $trx) }}" class="trx-edit-customer-inline" hidden>
                                @csrf
                                @method('PATCH')
                                <input type="text"
                                       name="customer_name"
                                       value="{{ $trx->customer_name }}"
                                       placeholder="Nama pengutang..."
                                       maxlength="100"
                                       class="trx-customer-input"
                                       aria-label="Nama pengutang">
                                <button type="submit" class="trx-settle-btn tunai">Simpan</button>
                                <button type="button"
                                        class="trx-edit-method-cancel"
                                        onclick="const form = this.closest('.trx-edit-customer-inline'); form.hidden = true; form.previousElementSibling.hidden = false;">
                                    Batal
                                </button>
                            </form>
                        </div>
                    @elseif ($trx->customer_name)
                        <span class="muted">{{ $trx->customer_name }}</span>
                    @endif
                    <span class="muted">{{ $trx->items->sum('quantity') }} barang</span>

                    @if ($trx->payment_method === 'utang')
                        <form method="POST" action="{{ route('reports.settle', $trx) }}" class="trx-settle-inline" onclick="event.stopPropagation()">
                            @csrf
                            @method('PATCH')
                            <span class="trx-settle-label">Tandai Lunas:</span>
                            <button type="submit" name="payment_method" value="tunai" class="trx-settle-btn tunai" title="Lunasi utang dengan Tunai">
                                Tunai
                            </button>
                            <button type="submit" name="payment_method" value="qris" class="trx-settle-btn qris" title="Lunasi utang dengan QRIS">
                                QRIS
                            </button>
                        </form>
                    @else
                        <div class="trx-settle-inline" onclick="event.stopPropagation()">
                            <button type="button"
                                    class="trx-edit-method-trigger"
                                    onclick="const form = this.nextElementSibling; form.hidden = !form.hidden; this.hidden = true;"
                                    title="Edit metode pembayaran">
                                <x-icon name="edit" :size="13" />
                                <span>Edit metode</span>
                            </button>
                            <form method="POST" action="{{ route('reports.settle', $trx) }}" class="trx-edit-method-inline" hidden>
                                @csrf
                                @method('PATCH')
                                <span class="trx-settle-label">Ubah ke:</span>
                                @if ($trx->payment_method !== 'tunai')
                                    <button type="submit" name="payment_method" value="tunai" class="trx-settle-btn tunai" title="Ubah menjadi Tunai">
                                        Tunai
                                    </button>
                                @endif
                                @if ($trx->payment_method !== 'qris')
                                    <button type="submit" name="payment_method" value="qris" class="trx-settle-btn qris" title="Ubah menjadi QRIS">
                                        QRIS
                                    </button>
                                @endif
                                <button type="submit" name="payment_method" value="utang" class="trx-settle-btn debt" title="Ubah menjadi Utang">
                                    Utang
                                </button>
                                <button type="button"
                                        class="trx-edit-method-cancel"
                                        onclick="const wrap = this.closest('.trx-edit-method-inline'); wrap.hidden = true; wrap.previousElementSibling.hidden = false;"
                                        title="Batal">
                                    Batal
                                </button>
                            </form>
                        </div>
                    @endif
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

                @if ($trx->payment_method === 'utang')
                    <div class="trx-settle-card trx-debt-manage-card">
                        <div class="trx-debt-customer-row">
                            <div class="trx-settle-info">
                                <strong>Nama Pelanggan yang Mengutang</strong>
                                <span>{{ $trx->customer_name ? 'Ubah nama jika terjadi kesalahan input:' : 'Belum ada nama pengutang. Masukkan nama pelanggan di bawah:' }}</span>
                            </div>
                            <form method="POST" action="{{ route('reports.settle', $trx) }}" class="trx-customer-detail-form">
                                @csrf
                                @method('PATCH')
                                <input type="text"
                                       name="customer_name"
                                       value="{{ $trx->customer_name }}"
                                       placeholder="Contoh: Bu Sari"
                                       maxlength="100"
                                       class="input trx-customer-detail-input"
                                       aria-label="Nama pelanggan yang mengutang">
                                <button type="submit" class="btn btn-sm btn-ghost trx-btn-save-name">
                                    Simpan Nama
                                </button>
                            </form>
                        </div>

                        <div class="trx-debt-settle-row">
                            <div class="trx-settle-info">
                                <strong>Pelunasan Transaksi Utang</strong>
                                <span>Pilih metode pembayaran di bawah jika utang {{ $trx->customer_name ? 'pelanggan ' . $trx->customer_name : 'ini' }} sudah lunas:</span>
                            </div>
                            <form method="POST" action="{{ route('reports.settle', $trx) }}" class="trx-settle-actions">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="payment_method" value="tunai" class="btn btn-sm btn-primary">
                                    Lunas via Tunai
                                </button>
                                <button type="submit" name="payment_method" value="qris" class="btn btn-sm btn-ghost trx-btn-qris">
                                    Lunas via QRIS
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="trx-settle-card trx-method-edit-card">
                        <div class="trx-settle-info">
                            <strong>Edit Metode Pembayaran</strong>
                            <span>Metode saat ini: <b>{{ $trx->method_label }}</b>. Pilih metode pembayaran baru jika terjadi kesalahan input:</span>
                        </div>
                        <form method="POST" action="{{ route('reports.settle', $trx) }}" class="trx-settle-actions">
                            @csrf
                            @method('PATCH')
                            @if ($trx->payment_method !== 'tunai')
                                <button type="submit" name="payment_method" value="tunai" class="btn btn-sm btn-primary">
                                    Ubah ke Tunai
                                </button>
                            @endif
                            @if ($trx->payment_method !== 'qris')
                                <button type="submit" name="payment_method" value="qris" class="btn btn-sm btn-ghost trx-btn-qris">
                                    Ubah ke QRIS
                                </button>
                            @endif
                            <button type="submit" name="payment_method" value="utang" class="btn btn-sm btn-ghost trx-btn-debt">
                                Ubah ke Utang
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </details>
    @empty
        <div class="empty">
            <strong>Belum ada transaksi {{ $method === 'all' ? '' : strtolower(\App\Models\Transaction::METHODS[$method]) }} pada periode ini.</strong>
            Transaksi yang disimpan dari <a href="{{ route('pos.index') }}">halaman kasir</a> akan tampil di sini.
        </div>
    @endforelse

    {{ $transactions->links('pagination.warungku') }}
    <div style="height:12px"></div>
</section>
</div>
@endsection
