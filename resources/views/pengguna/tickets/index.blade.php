@extends('layouts.app')

@section('title', 'Tiket Saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
@endpush
@use('App\Enums\PaymentStatus')
@section('content')
<div class="page groom-page">

<div class="groom-header">
    <div>
        <h1>Tiket Saya</h1>
        <p>Daftar tiket grooming dan penitipan yang masih berjalan.</p>
    </div>

    <div>
        <a href="{{ route('pengguna.history.index') }}" class="groom-btn">
            Riwayat
        </a>
    </div>
</div>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="notice">{{ session('error') }}</div>
    @endif

    <div class="groom-form-card groom-ticket-card">
        <div class="groom-ticket-heading">
            <h3>Daftar Tiket</h3>
            <span>{{ $tickets->total() }} tiket</span>
        </div>

        <div class="groom-table-wrap">
            <table class="groom-table">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Jenis</th>
                        <th>Kucing</th>
                        <th>Layanan</th>
                        <th>Status</th>
                        <th>Pembayaran</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tickets as $ticket)
                        <tr>
                            <td class="groom-ticket-code">{{ $ticket->code }}</td>

                            <td>{{ $ticket->type->name }}</td>

                            <td>
                                <div class="ticket-cat-info">
                                    @if ($ticket->cat && $ticket->cat->photo_path)
                                        <img src="{{ asset('storage/' . $ticket->cat->photo_path) }}"
                                            alt="Foto {{ $ticket->cat->name }}"
                                            class="ticket-cat-photo">
                                    @else
                                        <span class="ticket-cat-placeholder">🐱</span>
                                    @endif

                                    <span>{{ $ticket->cat?->name ?? 'Kucing tidak ditemukan' }}</span>
                                </div>
                            </td>

                            <td>{{ $ticket->service->name }}</td>

                            <td>
                                <span class="groom-status">{{ $ticket->status->name }}</span>
                            </td>

                            <td>
                                @if ($ticket->canPay())
                                    <a href="{{ route('pengguna.tickets.pay', $ticket) }}"
                                       class="groom-payment-status groom-payment-link">
                                        {{ $ticket->payment_status->label() }}
                                    </a>
                                @else
                                    <span class="groom-payment-status">
                                        {{ $ticket->payment_status->label() }}
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('pengguna.tickets.show', $ticket) }}" class="groom-btn">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="groom-ticket-empty">Belum ada tiket yang berjalan.</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tickets->hasPages())
            <div class="groom-pagination">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>

</div>
@endsection