@extends('layouts.guest')
@section('title', 'Lupa password')

@section('content')
    <h1>Pulihkan password</h1>
    <p class="lead">Masukkan email akun toko. Kami kirim tautan untuk membuat password baru.</p>

    <x-flash />

    <form method="POST" action="{{ route('password.email') }}" novalidate>
        @csrf
        <x-field name="email" label="Email" type="email" autocomplete="email" autofocus required />
        <button class="btn btn-primary btn-block" type="submit">Kirim tautan pemulihan</button>
    </form>
@endsection

@section('foot')
    <p class="guest-foot"><a href="{{ route('login') }}">Kembali ke halaman masuk</a></p>
@endsection
