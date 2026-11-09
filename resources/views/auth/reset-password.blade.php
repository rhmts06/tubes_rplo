@extends('layouts.guest')
@section('title', 'Password baru')

@section('content')
    <h1>Buat password baru</h1>
    <p class="lead">Pilih password baru untuk akun toko Anda.</p>

    <form method="POST" action="{{ route('password.update') }}" novalidate>
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="Email" type="email" :value="$email" autocomplete="email" required />
        <x-field name="password" label="Password baru" type="password" hint="Minimal 8 karakter." autocomplete="new-password" autofocus required />
        <x-field name="password_confirmation" label="Ulangi password baru" type="password" autocomplete="new-password" required />
        <button class="btn btn-primary btn-block" type="submit">Simpan password</button>
    </form>
@endsection
