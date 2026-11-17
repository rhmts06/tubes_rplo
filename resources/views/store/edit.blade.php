@extends('layouts.app')
@section('title', 'Informasi Warung')

@section('content')
<div class="page-head">
    <div>
        <h1>Informasi Warung</h1>
        <p>Perbarui identitas warung, nama pemilik, alamat, dan nomor HP kontak.</p>
    </div>
</div>

<form class="panel form-card" method="POST" action="{{ route('store.update') }}" novalidate style="max-width: 680px;">
    @csrf
    @method('PUT')

    <div class="form-row two">
        <x-field
            name="store_name"
            label="Nama Warung"
            :value="$user->store_name"
            placeholder="Contoh: Warung Berkah"
            maxlength="100"
            autofocus
            required
        />

        <x-field
            name="name"
            label="Nama Pemilik Warung"
            :value="$user->name"
            placeholder="Nama lengkap pemilik"
            maxlength="100"
            required
        />
    </div>

    <x-field
        name="store_address"
        label="Alamat Warung"
        :value="$user->store_address"
        placeholder="Contoh: Jl. Ahmad Yani No. 88, RT 01/RW 02"
        maxlength="255"
        required
    />

    <div class="form-row two">
        <x-field
            name="store_phone"
            label="Nomor HP / WhatsApp"
            :value="$user->store_phone"
            placeholder="Contoh: 0812-3456-7890"
            maxlength="30"
            required
        />

        <div class="field">
            <label>Email Akun</label>
            <input type="text" class="input" value="{{ $user->email }}" disabled style="background: var(--bg); color: var(--muted); cursor: not-allowed;">
            <p class="hint">Email digunakan sebagai akses masuk ke sistem WarungKu.</p>
        </div>
    </div>

    <div class="form-actions" style="margin-top: 14px;">
        <button class="btn btn-primary" type="submit">
            Simpan Perubahan
        </button>
        <a class="btn btn-ghost" href="{{ route('store.show') }}">Batal</a>
    </div>
</form>
@endsection

