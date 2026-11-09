@extends('layouts.app')
@section('title', 'Ubah produk')

@section('content')
<div class="page-head">
    <div>
        <h1>Ubah produk</h1>
        <p>{{ $product->name }}</p>
    </div>
</div>
@include('products._form')
@endsection
