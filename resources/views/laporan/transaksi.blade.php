
@extends('layouts.app')

@section('title', 'Laporan Transaksi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush

@section('content')
<div class="page todo-page">

    <div class="todo-header">
        <div>
            <h1>Laporan Transaksi</h1>
            <p>Tiket yang sudah dibayar, dihitung dari tanggal pembayaran.</p>
        </div>

        <div class="todo-header-actions">
            <a href="{{ route('laporan.index') }}" class="todo-btn">
                Kembali
            </a>

            <a href="{{ route('laporan.transaksi.pdf', [
                'dari' => $dari->toDateString(),
                'sampai' => $sampai->toDateString()
            ]) }}" class="todo-btn todo-btn-primary">
                Export PDF
            </a>

            <a href="{{ route('laporan.transaksi.csv', [
                'dari' => $dari->toDateString(),
                'sampai' => $sampai->toDateString()
            ]) }}" class="todo-btn todo-btn-primary">
                Export CSV
            </a>
        </div>
    </div>

    @if ($errors->any())
        <div class="notice" role="alert">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="GET" action="{{ route('laporan.transaksi') }}" class="todo-filter">

        <label>
            <span>Dari</span>
            <input
                type="date"
                name="dari"
                value="{{ $dari->toDateString() }}"
                class="todo-input"
            >
        </label>

        <label>
            <span>Sampai</span>
            <input
                type="date"
                name="sampai"
                value="{{ $sampai->toDateString() }}"
                class="todo-input"
            >
        </label>

        <div class="todo-filter-actions">
            <button type="submit" class="todo-btn todo-btn-primary">
                Terapkan
            </button>
        </div>

    </form>

    <div class="lap-summary">

        <div class="lap-stat">
            <span>Jumlah transaksi</span>
            <strong>
                {{ number_format($summary->jumlah, 0, ',', '.') }}
            </strong>
        </div>

        <div class="lap-stat">
            <span>Total pendapatan</span>
            <strong>
                Rp {{ number_format($summary->total, 0, ',', '.') }}
            </strong>
        </div>

        <div class="lap-stat">
            <span>Grooming</span>
            <strong>
                Rp {{ number_format($summary->grooming, 0, ',', '.') }}
            </strong>
        </div>

        <div class="lap-stat">
            <span>Penitipan</span>
            <strong>
                Rp {{ number_format($summary->penitipan, 0, ',', '.') }}
            </strong>
        </div>

        <div class="lap-stat">
            <span>Dari ongkir</span>
            <strong>
                Rp {{ number_format($summary->ongkir, 0, ',', '.') }}
            </strong>
        </div>

    </div>

    <div class="todo-table-wrap">

        <table class="todo-table">

            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal bayar</th>
                    <th>Pemilik</th>
                    <th>Jenis</th>
                    <th>Layanan</th>
                    <th>Harga layanan</th>
                    <th>Ongkir</th>
                    <th>Total</th>
                </tr>
            </thead>

            <tbody>

                @forelse ($tickets as $t)

                    <tr>

                        <td class="todo-code">
                            {{ $t->code }}
                        </td>

                        <td>
                            {{ $t->paid_at->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $t->user->name ?? '-' }}
                        </td>

                        <td>
                            <span class="todo-tag">
                                {{ $t->type->name }}
                            </span>
                        </td>

                        <td>
                            {{ $t->service->name ?? '-' }}
                        </td>

                        <td>
                            Rp {{ number_format($t->total_price - $t->pickup_fee, 0, ',', '.') }}
                        </td>

                        <td>
                            Rp {{ number_format($t->pickup_fee, 0, ',', '.') }}
                        </td>

                        <td>
                            <strong>
                                Rp {{ number_format($t->total_price, 0, ',', '.') }}
                            </strong>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="8">
                            <div class="todo-empty">
                                Belum ada transaksi di periode ini.
                            </div>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    @if ($tickets->hasPages())
        <div class="todo-pagination">
            {{ $tickets->links('pagination.todo') }}
        </div>
    @endif

</div>
@endsection
