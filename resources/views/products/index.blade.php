@extends('layouts.app')
@section('title', 'Stok Barang')

@section('content')
<div class="page-stock">
<div class="page-head">
    <div>
        <h1>Kelola stok barang</h1>
        <p>Pantau jumlah barang, harga, dan potensi keuntungan.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('products.create') }}"><x-icon name="plus" :size="18" /> Tambah produk</a>
</div>

<div class="stats" style="--cols:3">
    <div><div class="label">Total stok</div><div class="value num">{{ number_format($totalStock, 0, ',', '.') }} <span class="muted" style="font-size:.9rem;font-weight:600">unit</span></div></div>
    <div><div class="label">Nilai modal stok</div><div class="value num">@rupiah($totalCapital)</div></div>
    <div><div class="label">Potensi keuntungan</div><div class="value num green">@rupiah($totalPotential)</div></div>
</div>

<form class="filters" method="GET" action="{{ route('products.index') }}">
    <div class="search">
        <x-icon name="search" :size="18" />
        <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk" aria-label="Cari produk">
    </div>
    <select class="input" name="category" aria-label="Kategori" onchange="this.form.submit()">
        <option value="">Semua kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <label class="check"><input type="checkbox" name="low" value="1" @checked(request()->boolean('low')) onchange="this.form.submit()"> Stok menipis saja</label>
    <button class="btn btn-ghost" type="submit">Terapkan</button>
</form>

<div class="panel" style="padding:8px 12px">
    @if ($products->isEmpty())
        <div class="empty">
            <strong>Belum ada produk yang cocok.</strong>
            <a href="{{ route('products.create') }}">Tambah produk pertama</a> agar muncul di katalog kasir.
        </div>
    @else
        <table class="table">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="r">Stok</th>
                    <th class="r">Harga modal</th>
                    <th class="r">Harga satuan</th>
                    <th class="r">Harga grosir</th>
                    <th class="r">Untung/unit</th>
                    <th class="r">Potensi untung</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td class="product-td">
                            <div class="cell-product">
                                <div class="thumb">
                                    @if ($product->photo_url)<img src="{{ $product->photo_url }}" alt="" loading="lazy">@else{{ mb_strtoupper(mb_substr($product->name, 0, 1)) }}@endif
                                </div>
                                <div><strong>{{ $product->name }}</strong><small>{{ $product->category->name }}</small></div>
                            </div>
                        </td>
                        <td class="r num" data-label="Stok">
                            <span>
                                {{ $product->stock }}
                                @if ($product->stock === 0) <span class="badge out">Habis</span>
                                @elseif ($product->is_low_stock) <span class="badge low">Menipis</span> @endif
                            </span>
                        </td>
                        <td class="r num" data-label="Harga modal">
                            <div>@rupiah($product->cost_price)</div>
                            @if (! is_null($product->wholesale_cost_price))
                                <small class="muted" style="display:block;font-size:.73rem">Grosir: @rupiah($product->wholesale_cost_price)</small>
                            @endif
                        </td>
                        <td class="r num" data-label="Harga satuan">@rupiah($product->sell_price)</td>
                        <td class="r num" data-label="Harga grosir">
                            @if (! is_null($product->wholesale_price))
                                @rupiah($product->wholesale_price)
                            @else
                                <span class="muted">—</span>
                            @endif
                        </td>
                        <td class="r num" data-label="Untung/unit">
                            <div>@rupiah($product->profit_per_unit)</div>
                            @if (! is_null($product->wholesale_profit))
                                <small class="muted" style="display:block;font-size:.73rem">Grosir: @rupiah($product->wholesale_profit)</small>
                            @endif
                        </td>
                        <td class="r num" data-label="Potensi untung"><strong>@rupiah($product->potential_profit)</strong></td>
                        <td class="act">
                            <div class="actions">
                                <a class="icon-btn" href="{{ route('products.edit', $product) }}" aria-label="Ubah {{ $product->name }}"><x-icon name="edit" :size="16" /></a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus {{ addslashes($product->name) }} dari katalog? Riwayat transaksi tetap tersimpan.')">
                                    @csrf @method('DELETE')
                                    <button class="icon-btn danger" type="submit" aria-label="Hapus {{ $product->name }}"><x-icon name="trash" :size="16" /></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
 </div>
@endsection
