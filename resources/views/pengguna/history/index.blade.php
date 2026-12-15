
@extends('layouts.app')

@section('title', 'Riwayat Tiket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/history.css') }}">
@endpush

@section('content')
<div class="page history-page">

    <div class="groom-header">
        <div>
            <h1>Riwayat Tiket</h1>
            <p>Daftar tiket grooming dan penitipan yang telah selesai, ditolak, atau dibatalkan.</p>
        </div>
    </div>

    {{-- Notifikasi Berhasil --}}
    @if (session('success'))
        <div class="notice">
            {{ session('success') }}
        </div>
    @endif

    {{-- Notifikasi Error --}}
    @if ($errors->any())
        <div class="notice" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="history-card">

        <div class="history-heading">
            <div>
                <h3>Semua Riwayat</h3>
                <span>{{ $tickets->total() }} tiket ditemukan</span>
            </div>
        </div>

        {{-- Search dan Filter --}}
        <form method="GET"
              action="{{ route('pengguna.history.index') }}"
              class="history-filter">

            <div class="history-search">
                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari kode tiket, nama kucing, atau layanan..."
                >
            </div>

            <select name="status">
                <option value="">Semua Status</option>

                <option value="selesai" @selected($status === 'selesai')>
                    Selesai
                </option>

                <option value="ditolak" @selected($status === 'ditolak')>
                    Ditolak
                </option>
            </select>

            <select name="jenis">
                <option value="">Semua Jenis Layanan</option>

                <option value="grooming" @selected($jenis === 'grooming')>
                    Grooming
                </option>

                <option value="penitipan" @selected($jenis === 'penitipan')>
                    Penitipan
                </option>
            </select>

            <button type="submit"
                    class="groom-btn groom-btn-primary">
                Cari
            </button>

            @if ($search || $status || $jenis)
                <a href="{{ route('pengguna.history.index') }}"
                   class="groom-btn">
                    Reset
                </a>
            @endif

        </form>

        {{-- Tabel Riwayat --}}
        <div class="groom-table-wrap">

            <table class="groom-table">

                <thead>
                    <tr>
                        <th>Kode Tiket</th>
                        <th>Kucing</th>
                        <th>Jenis</th>
                        <th>Layanan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($tickets as $ticket)

                        <tr>

                            <td class="groom-ticket-code">
                                {{ $ticket->code }}
                            </td>

                            <td>
                                {{ $ticket->cat->name }}
                            </td>

                            <td>
                                <span class="history-type">
                                    {{ $ticket->type->name }}
                                </span>
                            </td>

                            <td>
                                {{ $ticket->service->name }}
                            </td>

                            <td>
                                Rp {{ number_format($ticket->total_price, 0, ',', '.') }}
                            </td>

                            <td>
                                <span class="history-status status-{{ $ticket->status->value }}">
                                    {{ $ticket->status->name }}
                                </span>
                            </td>

                            <td>
                                {{ $ticket->updated_at->format('d/m/Y') }}
                            </td>

                            {{-- Detail dan Review --}}
                            <td>
                                <div class="review-actions">

                                    <a href="{{ route('pengguna.tickets.show', $ticket) }}"
                                       class="groom-btn">
                                        Detail
                                    </a>

                                    @if ($ticket->review)

                                        <span class="review-completed"
                                              title="Ulasan sudah diberikan">
                                            ★ {{ $ticket->review->rating }}/5
                                        </span>

                                    @elseif (
                                        $ticket->canBeReviewed()
                                        && auth()->user()->hasRole('pengguna')
                                    )

                                        <button
                                            type="button"
                                            class="groom-btn groom-btn-primary"
                                            onclick="document.getElementById('review-{{ $ticket->id }}').showModal()"
                                        >
                                            ☆ Beri Ulasan
                                        </button>

                                        @include('pengguna.history.review-modal', [
                                            'ticket' => $ticket
                                        ])

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="groom-ticket-empty">

                                    @if ($search || $status || $jenis)
                                        Tidak ada tiket yang sesuai dengan pencarian atau filter.
                                    @else
                                        Belum ada riwayat tiket.
                                    @endif

                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        @if ($tickets->hasPages())

            <div class="groom-pagination">
                {{ $tickets->links() }}
            </div>

        @endif

    </div>

</div>
@endsection
