@use('App\Enums\TicketStatus')
@use('App\Enums\PaymentStatus')
@use('App\Enums\ServiceType')
@use('App\Enums\PickupMethod')

@extends('layouts.app')

@section('title', 'Daftar Tiket')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
@endpush

@section('content')

<div class="page todo-page">

    <div class="todo-header">
        <div>
            <h1>Daftar Tiket</h1>
            <p>Kelola dan pantau tiket grooming dan penitipan yang perlu dikerjakan.</p> <br>
        </div>

        @role('pekerja')
            <div class="todo-header-actions">
                <a href="{{ route('todo.index', ['pekerja' => auth()->id()]) }}" class="todo-btn">Lihat Tiket yang Sedang Dikerjakan</a>
                <a href="{{ route('pekerja.history') }}" class="todo-btn">Riwayat Saya</a>
            </div>
        @endrole
    </div>

    @if (session('status'))
        <div class="notice" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="notice" role="alert">{{ $errors->first() }}</div>
    @endif

    <p class="todo-total" id="todo-total" data-filter-region aria-live="polite">Total tiket yang ditemukan: <strong>{{ $tickets->total() }}</strong></p>

    {{-- FILTER --}}
    <form method="GET" action="{{ route('todo.index') }}" class="todo-filter" data-auto-filter autocomplete="off">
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
            <span>Metode</span>
            <select name="metode" class="todo-select">
                <option value="">Semua</option>
                <option value="{{ PickupMethod::AntarSendiri->value }}" @selected($filters['metode'] === 'antar_sendiri')>Antar sendiri</option>
                <option value="{{ PickupMethod::Dijemput->value }}" @selected($filters['metode'] === 'dijemput')>Dijemput</option>
            </select>
        </label>



        <label>
            <span>Pekerja</span>
            <select name="pekerja" class="todo-select">
                <option value="">Semua</option>
                <option value="none" @selected($filters['pekerja'] === 'none')>Belum ada pekerja</option>
                @foreach ($workers as $worker)
                    <option value="{{ $worker->id }}" @selected($filters['pekerja'] === (string) $worker->id)>{{ $worker->name }}</option>
                @endforeach
            </select>
        </label>

        @role('admin')
            <label>
                <span>Urutkan</span>
                <select name="urutkan" class="todo-select">
                    <option value="">Prioritas status</option>
                    <option value="terbaru" @selected($filters['urutkan'] === 'terbaru')>Terbaru</option>
                    <option value="terlama" @selected($filters['urutkan'] === 'terlama')>Terlama</option>
                    <option value="kucing_az" @selected($filters['urutkan'] === 'kucing_az')>
                        Nama Kucing (A-Z)
                    </option>

                    <option value="kucing_za" @selected($filters['urutkan'] === 'kucing_za')>
                        Nama Kucing (Z-A)
                    </option>
                </select>
            </label>
        @endrole

        <label>
            <span>Tanggal mulai</span>
            <input type="date" name="tanggal_mulai"
                value="{{ $filters['tanggal_mulai'] ?? '' }}"
                class="todo-input">
        </label>

        <label>
            <span>Tanggal akhir</span>
            <input type="date" name="tanggal_akhir"
                value="{{ $filters['tanggal_akhir'] ?? '' }}"
                class="todo-input">
        </label>

        <label class="todo-filter-search">
            <span>Cari tiket</span>
            <input type="text" name="search" value="{{ $filters['search'] }}"
                class="todo-input" placeholder="Kode, pemilik, atau nama kucing">
        </label>

        <div class="todo-filter-actions">
            {{-- Filter berjalan otomatis lewat js/auto-filter.js, tombol ini hanya cadangan tanpa JavaScript --}}
            <noscript><button type="submit" class="todo-btn todo-btn-primary">Filter</button></noscript>
            <a href="{{ route('todo.index') }}" class="todo-btn" data-filter-reset
               @style(['display: none' => ! array_filter($filters)])>Reset</a>
        </div>
    </form>

    {{-- TABEL TIKET --}}
    <div id="todo-results" data-filter-region>
    <div class="todo-table-wrap">
        <table class="todo-table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pemilik</th>
                    <th>Kucing</th>
                    <th>Layanan</th>
                    <th>Jenis</th>
                    <th>Metode</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th>Pekerja</th>
                    <th>Dibuat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td class="todo-code">{{ $ticket->code }}</td>
                        <td>{{ $ticket->user->name ?? '-' }}</td>
                        <td>{{ $ticket->cat->name ?? '-' }}</td>
                        <td>
                            {{ $ticket->service->name ?? '-' }}
                            @if ($ticket->isPenitipan() && $ticket->check_in_date)
                                <small class="todo-sub">
                                    {{ $ticket->check_in_date->format('d/m') }} - {{ $ticket->check_out_date->format('d/m') }}
                                </small>
                            @endif
                        </td>
                        <td><span class="todo-tag">{{ $ticket->type->name }}</span></td>
                        <td>
                            {{ $ticket->isDijemput() ? 'Dijemput' : 'Antar sendiri' }}
                            @if ($ticket->isDijemput() && $ticket->address)
                                <small class="todo-sub">{{ \Illuminate\Support\Str::limit($ticket->address, 40) }}</small>
                            @endif
                        </td>
                        <td>
                            <span class="todo-status todo-status-{{ $ticket->status->value }}">{{ $ticket->status->name }}</span>
                            @if ($ticket->rejection_reason)
                                <small class="todo-sub">Alasan: {{ \Illuminate\Support\Str::limit($ticket->rejection_reason, 40) }}</small>
                            @endif
                        </td>
                        <td>@include('todo._payment-badge', ['ticket' => $ticket])</td>
                        <td>{{ $ticket->worker?->name ?? '-' }}</td>
                        <td>{{ $ticket->created_at->diffForHumans() }}</td>
                        <td>
                            <div class="todo-actions todo-actions-table">
                                <a href="{{ route('todo.show', $ticket) }}" class="todo-btn">Detail</a>

                                @role('pekerja')
                                    @if ($ticket->status === TicketStatus::Menunggu)
                                        <form method="POST" action="{{ route('todo.take', $ticket) }}">
                                            @csrf
                                            <button type="submit" class="todo-btn todo-btn-primary">
                                                {{ $ticket->isDijemput() ? 'Ambil & Jemput' : 'Ambil Tiket' }}
                                            </button>
                                        </form>
                                    @elseif (auth()->id() === $ticket->worker_id
                                        && in_array($ticket->status, [TicketStatus::Diambil, TicketStatus::Dikerjakan], true))
                                        @include('todo._status-form', ['ticket' => $ticket])
                                    @endif
                                @endrole

                                @role('admin')
                                    @include('todo._admin-actions', ['ticket' => $ticket])
                                @endrole
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="11">
                            <div class="todo-empty">
                                <div style="font-size: 32px; margin-bottom: 10px;">🐾</div>
                                <strong>Tiket tidak ditemukan</strong>
                                <p style="margin: 8px 0 15px;">
                                    Coba ubah kata kunci atau filter pencarian kamu.
                                </p>
                                <a href="{{ route('todo.index') }}" class="todo-btn todo-btn-primary">
                                    Reset Filter
                                </a>
                            </div>
                        </td>
                    </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    @if ($tickets->hasPages())
        <div class="todo-pagination">{{ $tickets->links('pagination.todo') }}</div>
    @endif
    </div>

</div>

<script>
    // Tampilkan kolom alasan hanya saat "Batalkan tiket" dipilih
    document.addEventListener('change', (e) => {
        if (!e.target.matches('.todo-status-form select[name="status"]')) return;

        const reason = e.target.closest('form').querySelector('input[name="rejection_reason"]');
        const cancel = e.target.value === 'ditolak';

        reason.hidden = !cancel;
        reason.required = cancel;
    });
</script>
@endsection

@push('scripts')
    <script src="{{ asset('js/auto-filter.js') }}"></script>
@endpush
