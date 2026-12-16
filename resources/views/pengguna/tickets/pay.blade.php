
@extends('layouts.app')

@section('title', 'Pembayaran')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/payment.css') }}">
@endpush

@section('content')
<div class="page groom-page payment-page">

    <div class="payment-header">
        <h1>Pembayaran</h1>
        <p>Selesaikan pembayaran untuk melanjutkan pesanan layanan.</p>
    </div>

    @if (session('success'))
        <div class="payment-notice">
            {{ session('success') }}
        </div>
    @endif

    <div class="payment-card">

        {{-- Identitas tiket --}}
        <div class="payment-ticket">
            <p class="payment-ticket-label">Kode pemesanan</p>
            <h2>{{ $ticket->code }}</h2>

            <span class="payment-ticket-status">
                Menunggu Pembayaran
            </span>
        </div>

        {{-- Detail pembayaran --}}
        <div class="payment-details">

            <h3 class="payment-section-title">Ringkasan Pesanan</h3>

            <dl class="payment-list">

                <div class="payment-row">
                    <dt>Nama Kucing</dt>
                    <dd>{{ $ticket->cat->name }}</dd>
                </div>

                <div class="payment-row">
                    <dt>Layanan</dt>
                    <dd>{{ $ticket->service->name }}</dd>
                </div>

                @if ($ticket->isPenitipan())
                    <div class="payment-row">
                        <dt>Tanggal Check-in</dt>
                        <dd>{{ $ticket->check_in_date->format('d/m/Y') }}</dd>
                    </div>

                    <div class="payment-row">
                        <dt>Tanggal Check-out</dt>
                        <dd>{{ $ticket->check_out_date->format('d/m/Y') }}</dd>
                    </div>

                    <div class="payment-row">
                        <dt>Durasi Penitipan</dt>
                        <dd>
                            {{ $ticket->total_days }} hari
                            <small>
                                {{ $ticket->total_days }} × Rp {{ number_format($ticket->price_snapshot, 0, ',', '.') }}
                            </small>
                        </dd>
                    </div>
                @endif

                <hr class="payment-divider">

                <div class="payment-row">
                    <dt>Subtotal Layanan</dt>
                    <dd>
                        Rp {{ number_format($ticket->total_price - $ticket->pickup_fee, 0, ',', '.') }}
                    </dd>
                </div>

                @if ($ticket->pickup_fee > 0)
                    <div class="payment-row">
                        <dt>Biaya Penjemputan</dt>
                        <dd>
                            Rp {{ number_format($ticket->pickup_fee, 0, ',', '.') }}
                        </dd>
                    </div>
                @endif

            </dl>
        </div>

        {{-- Total pembayaran --}}
        <div class="payment-total">
            <div>
                <div class="payment-total-label">Total Pembayaran</div>
                <small>Termasuk seluruh biaya layanan</small>
            </div>

            <div class="payment-total-amount">
                Rp {{ number_format($ticket->total_price, 0, ',', '.') }}
            </div>
        </div>

        {{-- Informasi --}}
        <div class="payment-info">
            <span class="payment-info-icon">i</span>
            <p>ini cuma pembayaran simulasi            </p>
        </div>

        {{-- Actions --}}
        <div class="payment-actions">

            <a href="{{ route('pengguna.tickets.index') }}" class="groom-btn">
                Kembali
            </a>

            <form method="POST"
                  action="{{ route('pengguna.tickets.pay.store', $ticket) }}"
                  onsubmit="this.querySelector('button[type=submit]').disabled = true;">
                @csrf

                <button type="submit" class="groom-btn groom-btn-primary">
                    Bayar Sekarang
                </button>
            </form>

        </div>

    </div>
</div>
@endsection
