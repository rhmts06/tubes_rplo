@extends('layouts.app')
@section('title', 'Kasir')

@section('content')
<div class="page-pos">
<div class="pos" id="pos" data-checkout-url="{{ route('pos.checkout') }}">
    {{-- Katalog --}}
    <section class="pos-catalog" aria-label="Katalog produk">
        <div class="catalog-head">
            <div>
                <h2>Pilih produk</h2>
                <p>{{ count($products) }} produk tersedia</p>
            </div>
            <div class="search">
                <x-icon name="search" :size="18" />
                <input class="input" type="search" id="pos-search" placeholder="Cari nama produk..." aria-label="Cari produk" autocomplete="off">
            </div>
        </div>
        <div class="pos-tools">
            <div class="chips" id="pos-chips" role="group" aria-label="Filter kategori">
                <button type="button" class="chip" data-category="all" aria-pressed="true">Semua</button>
                @foreach ($categories as $category)
                    <button type="button" class="chip" data-category="{{ $category->id }}" aria-pressed="false">{{ $category->name }}</button>
                @endforeach
            </div>
        </div>

        <div class="grid" id="pos-grid"></div>
        <div class="empty" id="pos-empty" hidden>
            <strong>Produk tidak ditemukan.</strong>
            Coba kata kunci lain, atau <a href="{{ route('products.create') }}">tambah produk baru</a>.
        </div>
    </section>

    {{-- Keranjang --}}
    <aside class="cart" id="pos-cart" aria-label="Keranjang">
        <div class="cart-head">
            <h2>Keranjang</h2>
            <div style="display:flex;gap:8px;align-items:center">
                <button type="button" class="btn btn-ghost btn-sm" id="cart-clear">Kosongkan</button>
                <button type="button" class="icon-btn cart-close" id="cart-close" aria-label="Tutup keranjang"><x-icon name="x" :size="18" /></button>
            </div>
        </div>

        <div class="cart-items" id="cart-items"></div>

        <div class="cart-pay">
            <div>
                <div class="label" style="margin-bottom:6px">Metode pembayaran</div>
                <div class="segment" role="group" aria-label="Metode pembayaran">
                    <button type="button" data-method="tunai" aria-pressed="true">Tunai</button>
                    <button type="button" data-method="utang" aria-pressed="false">Utang</button>
                    <button type="button" data-method="qris" aria-pressed="false">QRIS</button>
                </div>
            </div>
            <div id="customer-wrap" hidden>
                <label class="label" for="customer-name">Nama pelanggan (opsional)</label>
                <input class="input" id="customer-name" type="text" maxlength="100" placeholder="Contoh: Bu Sari" style="margin-top:6px">
            </div>
        </div>

        <div class="cart-total">
            <div class="row"><span>Total</span><strong class="num" id="cart-total">Rp 0</strong></div>
            <div class="cart-msg" id="cart-msg" role="alert" hidden></div>
            <button type="button" class="btn btn-primary btn-block" id="cart-save" disabled>Simpan transaksi</button>
        </div>
    </aside>

    {{-- Bilah ringkas di mobile --}}
    <button type="button" class="cart-bar" id="cart-bar">
        <span class="c" id="cart-bar-count">Keranjang kosong</span>
        <span class="t num" id="cart-bar-total">Rp 0</span>
        <span class="c" id="cart-bar-action">Buka keranjang</span>
    </button>
    <div class="backdrop" id="cart-backdrop"></div>
</div>

<script type="application/json" id="pos-data">@json($products)</script>
</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/pos.js') }}?v={{ filemtime(public_path('js/pos.js')) }}" defer></script>
@endpush
