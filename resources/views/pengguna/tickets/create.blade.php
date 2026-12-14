@extends('layouts.app')

@section('title', 'Buat Appointment')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
@endpush

@section('content')
<div class="page">

    <div class="cat-header">
        <div>
            <h1>Buat Appointment</h1>
            <p>Isi informasi untuk melakukan pemesanan layanan petshop.</p>
        </div>
    </div>

    <div class="groom-layout">

        <div class="groom-form-card">
<div class="ticket-hidingcat">
    <picture>
        <source
            media="(max-width: 600px)"
            srcset="{{ asset('images/dashboard-hidingcat.png') }}"
        >

        <img
            src="{{ asset('images/ticket-hidingcat.png') }}"
            alt=""
            aria-hidden="true"
        >
    </picture>
</div>
            <h2 class="groom-form-title">Data appointment</h2>
            <p class="groom-form-sub">Kolom bertanda * wajib diisi.</p>

            <form method="POST" action="{{ route('pengguna.tickets.store') }}">
                @include('pengguna.tickets._form')

                <div class="groom-form-actions">
                    <a href="{{ url('/dashboard') }}" class="groom-btn">
                        Batal
                    </a>

                    <button type="submit" class="groom-btn groom-btn-primary">
                        Buat Appointment
                    </button>
                </div>
            </form>
        </div>

        <aside class="groom-aside">
            <div class="groom-aside-card">
                <h3>Alur pemesanan</h3>
                <ol class="groom-steps">
                    <li>
                        <div>
                            <strong>Isi form</strong>
                            <span>Pilih kucing dan layanan yang kamu butuhkan.</span>
                        </div>
                    </li>
                    <li>
                        <div>
                            <strong>Tunggu konfirmasi</strong>
                            <span>Petugas akan memeriksa dan menyetujui tiketmu.</span>
                        </div>
                    </li>
                    <li>
                        <div>
                            <strong>Selesaikan pembayaran</strong>
                            <span>Lakukan pembayaran dari halaman Tiket Saya.</span>
                        </div>
                    </li>
                </ol>
            </div>

            <div class="groom-aside-card groom-aside-dark">
                <h3>Sebelum kirim</h3>
                <ul class="groom-tips">
                    <li>Pastikan nomor telepon aktif agar petugas bisa menghubungimu.</li>
                    <li>Tulis catatan jika kucingmu punya kebutuhan khusus.</li>
                    <li>Belum ada data kucing? Tambahkan dulu lewat menu Kucing.</li>
                </ul>
            </div>
        </aside>

    </div>
</div>
@endsection
