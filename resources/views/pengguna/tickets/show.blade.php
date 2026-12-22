
@extends('layouts.app')

@section('title', 'Detail Tiket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
@endpush

@section('content')
<div class="page groom-page">

    <div class="groom-header">
        <div>
            <h1>Detail Tiket</h1>
            <p>Informasi tiket {{ $ticket->code }}.</p>
        </div>

        <a href="{{ route('pengguna.tickets.index') }}" class="groom-btn">
            Kembali
        </a>
    </div>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    <div class="groom-detail-card groom-detail-compact">

        <div class="groom-detail-heading">
            <div>
                <span class="groom-detail-label">Kode Tiket</span>
                <h2>{{ $ticket->code }}</h2>
            </div>

            <div class="groom-detail-status">
                <span class="groom-status">
                    {{ $ticket->status->name }}
                </span>
                <span class="groom-payment-status">
                    {{ $ticket->payment_status->label() }}
                </span>
            </div>
        </div>

       <div class="groom-detail-section">
            <h3>Informasi Pemilik</h3>

            <div class="ticket-owner-profile">
                @if ($ticket->user?->photo_path)
                    <img
                        src="{{ asset('storage/' . $ticket->user->photo_path) }}"
                        alt="Foto profil {{ $ticket->user->name }}"
                        class="ticket-owner-photo"
                    >
                @else
                    <div class="ticket-owner-placeholder">
                        {{ mb_strtoupper(mb_substr($ticket->user->name ?? '?', 0, 1)) }}
                    </div>
                @endif
            </div>


            <div class="groom-detail-grid">
                <div class="groom-detail-item">
                    <span>Nama Pemilik</span>
                    <strong>{{ $ticket->user->name ?? '-' }}</strong>
                </div>

                <div class="groom-detail-item">
                    <span>Email</span>
                    <strong>{{ $ticket->user->email ?? '-' }}</strong>
                </div>

                <div class="groom-detail-item">
                    <span>Nama Kontak</span>
                    <strong>{{ $ticket->contact_name }}</strong>
                </div>

                <div class="groom-detail-item">
                    <span>Nomor Telepon</span>
                    <strong>{{ $ticket->contact_phone }}</strong>
                </div>
            </div>
        </div>

        <div class="groom-detail-section">
            <h3>Informasi Grooming</h3>

            <div class="groom-detail-grid">
                <div class="groom-detail-item">
                    <span>Nama Kucing</span>
                    <strong>{{ $ticket->cat->name ?? '-' }}</strong>
                </div>

                <div class="groom-detail-item">
                    <span>Layanan</span>
                    <strong>{{ $ticket->service->name ?? '-' }}</strong>
                </div>

                <div class="groom-detail-item">
                    <span>Total Harga{{ $ticket->pickup_fee > 0 ? ' (termasuk ongkir)' : '' }}</span>
                    <strong>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</strong>
                </div>

                @if ($ticket->pickup_fee > 0)
                    <div class="groom-detail-item">
                        <span>Ongkir Penjemputan</span>
                        <strong>Rp {{ number_format($ticket->pickup_fee, 0, ',', '.') }}</strong>
                    </div>
                @endif

                <div class="groom-detail-item">
                    <span>Metode Penjemputan</span>
                    <strong>
                        {{ $ticket->pickup_method === \App\Enums\PickupMethod::Dijemput
                            ? 'Dijemput staff'
                            : 'Antar sendiri' }}
                    </strong>
                </div>

                <div class="groom-detail-item">
                    <span>Pekerja</span>
                    <strong>{{ $ticket->worker->name ?? 'Belum ditugaskan' }}</strong>
                </div>

                @if ($ticket->address)
                    <div class="groom-detail-item groom-detail-full">
                        <span>Alamat Penjemputan</span>
                        <strong>{{ $ticket->address }}</strong>
                    </div>
                @endif

                <div class="groom-detail-item groom-detail-full">
                    <span>Catatan</span>
                    <strong>{{ $ticket->notes ?: '-' }}</strong>
                </div>
            </div>
        </div>

        @if ($ticket->rejection_reason)
            <div class="groom-rejection">
                <strong>Alasan Penolakan</strong>
                <p>{{ $ticket->rejection_reason }}</p>
            </div>
        @endif

        <div class="groom-detail-actions">
            @if ($ticket->canPay())
                <a href="{{ route('pengguna.tickets.pay', $ticket) }}"
                   class="groom-btn groom-btn-primary">
                    Bayar Sekarang
                </a>
            @endif

            @can('update', $ticket)
                <a href="{{ route('pengguna.tickets.edit', $ticket) }}"
                   class="groom-btn groom-btn-primary">
                    Edit Tiket
                </a>
            @endcan

@can('delete', $ticket)
    <form method="POST" action="{{ route('pengguna.tickets.cancel', $ticket) }}"
          onsubmit="return confirm('Batalkan tiket ini? Kalau sudah dibayar, refund diproses manual oleh admin.')">
        @csrf
        @method('PATCH')
        <button type="submit" class="groom-btn groom-btn-danger">Batalkan Tiket</button>
    </form>
@endcan
        </div>

    </div>
</div>
@endsection
