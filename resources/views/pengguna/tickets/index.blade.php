@extends('layouts.app')

@section('title', 'Tiket Saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
@endpush
@use('App\Enums\PaymentStatus')
@use('App\Enums\ServiceType')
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

    {{-- BELUM DIBAYAR: belum masuk daftar tiket dan belum dilihat pekerja --}}
    @if ($unpaidTickets->isNotEmpty())
        <div class="groom-form-card groom-ticket-card">
            <div class="groom-ticket-heading">
                <h3>Menunggu Pembayaran</h3>
                <span>{{ $unpaidTickets->count() }} tiket</span>
            </div>
            <p>Tiket di bawah ini baru diproses setelah dibayar.</p>

            <div class="groom-table-wrap">
                <table class="groom-table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Jenis</th>
                            <th>Kucing</th>
                            <th>Layanan</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($unpaidTickets as $ticket)
                            <tr>
                                <td class="groom-ticket-code">{{ $ticket->code }}</td>
                                <td>{{ $ticket->type->name }}</td>
                                <td>{{ $ticket->cat?->name ?? 'Kucing tidak ditemukan' }}</td>
                                <td>{{ $ticket->service->name }}</td>
                                <td>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</td>
                                <td>
                                    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                                        <a href="{{ route('pengguna.tickets.pay', $ticket) }}" class="groom-btn groom-btn-primary">Bayar</a>
                                        <a href="{{ route('pengguna.tickets.show', $ticket) }}" class="groom-btn">Detail</a>
                                        @can('delete', $ticket)
                                            <form method="POST" action="{{ route('pengguna.tickets.cancel', $ticket) }}"
                                                  onsubmit="return confirm('Batalkan tiket ini?')">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="groom-btn groom-btn-danger">Batalkan Tiket</button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- FILTER --}}
    <form method="GET" action="{{ route('pengguna.tickets.index') }}" class="todo-filter" data-auto-filter autocomplete="off">
        <label>
            <span>Status</span>
            <select name="status" class="todo-select">
                <option value="">Semua</option>
                @foreach ($statusOptions as $opt)
                    <option value="{{ $opt->value }}" @selected($filters['status'] === $opt->value)>{{ $opt->name }}</option>
                @endforeach
            </select>
        </label>

        <label>
            <span>Jenis</span>
            <select name="jenis" class="todo-select">
                <option value="">Semua</option>
                @foreach (ServiceType::cases() as $opt)
                    <option value="{{ $opt->value }}" @selected($filters['jenis'] === $opt->value)>{{ $opt->name }}</option>
                @endforeach
            </select>
        </label>



        <label>
            <span>Urutkan</span>
            <select name="urutkan" class="todo-select">
                <option value="">Terbaru</option>
                <option value="terlama" @selected($filters['urutkan'] === 'terlama')>Terlama</option>
            </select>
        </label>

        <label class="todo-filter-search">
            <span>Cari tiket</span>
            <input type="text" name="search" value="{{ $filters['search'] }}"
                   class="todo-input" placeholder="Kode, nama kucing, atau layanan">
        </label>

        <div class="todo-filter-actions">
            {{-- Filter berjalan otomatis lewat js/auto-filter.js, tombol ini hanya cadangan tanpa JavaScript --}}
            <noscript><button type="submit" class="todo-btn todo-btn-primary">Filter</button></noscript>
            <a href="{{ route('pengguna.tickets.index') }}" class="todo-btn" data-filter-reset
               @style(['display: none' => ! array_filter($filters)])>Reset</a>
        </div>
    </form>

    <div class="groom-form-card groom-ticket-card" id="ticket-results" data-filter-region>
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
                        <th>Aksi</th>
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
    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <a href="{{ route('pengguna.tickets.show', $ticket) }}" class="groom-btn">Detail</a>

        @can('delete', $ticket)
<form method="POST" action="{{ route('pengguna.tickets.cancel', $ticket) }}"
      onsubmit="return confirm('Batalkan tiket ini? Kalau sudah dibayar, refund diproses manual oleh admin.')">
    @csrf
    @method('PATCH')
    <button type="submit" class="groom-btn groom-btn-danger">Batalkan Tiket</button>
</form>
        @endcan
    </div>
</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="groom-ticket-empty">{{ array_filter($filters) ? 'Tidak ada tiket yang cocok.' : 'Belum ada tiket yang berjalan.' }}</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($tickets->hasPages())
            <div class="groom-pagination todo-pagination">
                {{ $tickets->links('pagination.todo') }}
            </div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
    <script src="{{ asset('js/auto-filter.js') }}"></script>
@endpush