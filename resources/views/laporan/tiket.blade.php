@extends('layouts.app')

@section('title', 'Laporan Tiket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
@endpush

@section('content')
@php
    // Filter yang sedang aktif, dibawa ke semua tombol export
    $exportParams = array_filter([
        'dari'   => $dari->toDateString(),
        'sampai' => $sampai->toDateString(),
        'status' => $status,
    ]);
@endphp

<div class="page todo-page">

    <div class="todo-header">
        <div>
            <h1>Laporan Tiket</h1>
            <p>Semua tiket, dihitung dari tanggal tiket dibuat.</p>
        </div>

        <div class="todo-header-actions">
            <a href="{{ route('laporan.index') }}" class="todo-btn">Kembali</a>
            <a href="{{ route('laporan.tiket.pdf', $exportParams) }}" class="todo-btn todo-btn-primary">Export PDF</a>
            <a href="{{ route('laporan.export.csv', $exportParams) }}" class="todo-btn todo-btn-primary">Export CSV</a>
        </div>
    </div>

    @if ($errors->any())
        <div class="notice" role="alert">{{ $errors->first() }}</div>
    @endif

    <form method="GET" action="{{ route('laporan.tiket') }}" class="todo-filter">
        <label>
            <span>Dari</span>
            <input type="date" name="dari" value="{{ $dari->toDateString() }}" class="todo-input">
        </label>
        <label>
            <span>Sampai</span>
            <input type="date" name="sampai" value="{{ $sampai->toDateString() }}" class="todo-input">
        </label>
        <label>
            <span>Status</span>
            <select name="status" class="todo-select">
                <option value="">Semua</option>
                @foreach ($statusOptions as $opt)
                    <option value="{{ $opt->value }}" @selected($status === $opt->value)>{{ $opt->name }}</option>
                @endforeach
            </select>
        </label>
        <div class="todo-filter-actions">
            <button type="submit" class="todo-btn todo-btn-primary">Terapkan</button>
        </div>
    </form>

    <div class="lap-summary">
        <div class="lap-stat"><span>Total tiket</span><strong>{{ $perStatus->sum() }}</strong></div>
        @foreach ($statusOptions as $opt)
            <div class="lap-stat"><span>{{ $opt->name }}</span><strong>{{ $perStatus[$opt->value] ?? 0 }}</strong></div>
        @endforeach
    </div>

    <div class="todo-table-wrap">
        <table class="todo-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Dibuat</th>
                    <th>Pemilik</th>
                    <th>Kucing</th>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Pekerja</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $t)
                    <tr>
                        <td class="todo-code">{{ $t->code }}</td>
                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->user->name ?? '-' }}</td>
                        <td>{{ $t->cat->name ?? '-' }}</td>
                        <td><span class="todo-tag">{{ $t->type->name }}</span></td>
                        <td>{{ $t->isDijemput() ? 'Dijemput' : 'Antar sendiri' }}</td>
                        <td><span class="todo-status todo-status-{{ $t->status->value }}">{{ $t->status->name }}</span></td>
                        <td>{{ $t->payment_status->label() }}</td>
                        <td>{{ $t->worker?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9"><div class="todo-empty">Tidak ada tiket di periode ini.</div></td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($tickets->hasPages())
        <div class="todo-pagination">{{ $tickets->links('pagination.todo') }}</div>
    @endif

</div>
@endsection