@extends('layouts.app')

@section('title', 'Laporan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush

@section('content')
<div class="page todo-page">
<br>
    <div class="todo-header">
        <div>
            <h1>Lihat Laporan</h1>
            <p>Pilih jenis laporan. Keduanya bisa diunduh sebagai PDF.</p>
        </div>
    </div>

    <div class="lap-cards">
        <a href="{{ route('laporan.transaksi') }}" class="lap-card">
            <h2>Laporan Transaksi</h2>
            <p>Pembayaran tiket yang sudah masuk, lengkap dengan ongkir dan total pendapatan per periode.</p>
            <span class="todo-btn todo-btn-primary">Buka laporan</span>
        </a>

        <a href="{{ route('laporan.tiket') }}" class="lap-card">
            <h2>Laporan Tiket</h2>
            <p>Seluruh tiket grooming dan penitipan beserta statusnya, bisa difilter per periode dan status.</p>
            <span class="todo-btn todo-btn-primary">Buka laporan</span>
        </a>
    </div>

</div>
@endsection
