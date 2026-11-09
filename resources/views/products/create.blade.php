@extends('layouts.app')
@section('title', 'Tambah produk')

@section('content')
<div class="page-head">
    <div>
        <h1>Tambah produk</h1>
        <p>Produk baru langsung muncul di katalog kasir.</p>
    </div>
</div>
@include('products._form')
@endsection
