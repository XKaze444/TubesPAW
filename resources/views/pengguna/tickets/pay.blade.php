@extends('layouts.app')

@section('title', 'Pembayaran')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
@endpush

@section('content')
<div class="page groom-page">
    <div class="groom-header">
        <div>
            <h1>Pembayaran</h1>
            <p>Ini pembayaran simulasi, tidak ada uang sungguhan yang diproses.</p>
        </div>
    </div>
@if (session('success'))
    <div class="notice">{{ session('success') }}</div>
@endif
    <div class="groom-form-card">
        <h3>Tiket {{ $ticket->code }}</h3>

        <dl>
            <dt>Kucing</dt><dd>{{ $ticket->cat->name }}</dd>
            <dt>Layanan</dt><dd>{{ $ticket->service->name }}</dd>
            @if ($ticket->isPenitipan())
                <dt>Masa inap</dt>
                <dd>{{ $ticket->check_in_date->format('d/m/Y') }} sampai {{ $ticket->check_out_date->format('d/m/Y') }}
                    ({{ $ticket->total_days }} hari x Rp {{ number_format($ticket->price_snapshot, 0, ',', '.') }})</dd>
            @endif
            @if ($ticket->pickup_fee > 0)
                <dt>Subtotal layanan</dt>
                <dd>Rp {{ number_format($ticket->total_price - $ticket->pickup_fee, 0, ',', '.') }}</dd>
                <dt>Ongkir penjemputan</dt>
                <dd>Rp {{ number_format($ticket->pickup_fee, 0, ',', '.') }}</dd>
            @endif
            <dt>Total</dt><dd><strong>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</strong></dd>
        </dl>

        <form method="POST"
      action="{{ route('pengguna.tickets.pay.store', $ticket) }}"
      onsubmit="this.querySelector('button[type=submit]').disabled = true;">
            @csrf
            <a href="{{ route('pengguna.tickets.index') }}" class="groom-btn">Kembali</a>
            <button type="submit" class="groom-btn groom-btn-primary">Bayar Sekarang</button>
        </form>
    </div>
</div>
@endsection