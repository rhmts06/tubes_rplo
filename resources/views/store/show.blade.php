@extends('layouts.app')
@section('title', 'Informasi Warung')

@section('content')
<div class="store-profile">
    <header class="store-profile-heading">
        <span class="store-profile-kicker">Profil usaha</span>
        <h1>Informasi Warung</h1>
        <p>Ringkasan identitas dan informasi kontak warung Anda.</p>
    </header>

    <section class="store-profile-hero" aria-label="Identitas warung">
        <span class="store-profile-mark">
            <x-icon name="store" :size="30" />
        </span>
        <div>
            <span class="store-profile-eyebrow">Warung terdaftar</span>
            <h2>{{ $user->store_name }}</h2>
            <p>Dikelola oleh {{ $user->name }}</p>
        </div>
    </section>

    <div class="store-profile-grid">
        <section class="store-info-card" aria-labelledby="store-identity-title">
            <header class="store-info-card-heading">
                <span class="store-info-icon"><x-icon name="user" :size="18" /></span>
                <div>
                    <h2 id="store-identity-title">Identitas</h2>
                    <p>Nama usaha dan pemilik</p>
                </div>
            </header>
            <dl class="store-info-list">
                <div class="store-info-row">
                    <dt>Nama Warung</dt>
                    <dd>{{ $user->store_name }}</dd>
                </div>
                <div class="store-info-row">
                    <dt>Nama Pemilik Warung</dt>
                    <dd>{{ $user->name }}</dd>
                </div>
            </dl>
        </section>

        <section class="store-info-card store-info-card-address" aria-labelledby="store-address-title">
            <header class="store-info-card-heading">
                <span class="store-info-icon"><x-icon name="map-pin" :size="18" /></span>
                <div>
                    <h2 id="store-address-title">Lokasi</h2>
                    <p>Alamat warung</p>
                </div>
            </header>
            <dl class="store-info-list">
                <div class="store-info-row">
                    <dt>Alamat Warung</dt>
                    <dd>{{ $user->store_address ?: 'Belum diisi' }}</dd>
                </div>
            </dl>
        </section>

        <section class="store-info-card" aria-labelledby="store-contact-title">
            <header class="store-info-card-heading">
                <span class="store-info-icon"><x-icon name="phone" :size="18" /></span>
                <div>
                    <h2 id="store-contact-title">Kontak</h2>
                    <p>Informasi untuk menghubungi dan masuk</p>
                </div>
            </header>
            <dl class="store-info-list">
                <div class="store-info-row">
                    <dt>Nomor HP / WhatsApp</dt>
                    <dd>{{ $user->store_phone ?: 'Belum diisi' }}</dd>
                </div>
                <div class="store-info-row">
                    <dt>Email Akun</dt>
                    <dd>{{ $user->email }}</dd>
                </div>
            </dl>
        </section>
    </div>

    <footer class="store-profile-actions">
        <p>Perlu memperbarui informasi warung?</p>
        <a class="btn btn-primary" href="{{ route('store.edit') }}">
            <x-icon name="edit" :size="16" />
            Edit Informasi Warung
        </a>
    </footer>
</div>
@endsection
