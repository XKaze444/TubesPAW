
@extends('layouts.app')

@section('title', 'Detail Tiket Grooming')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/groomshow.css') }}">
@endpush

@section('content')
<div class="page groom-show-page">

    <div class="groom-show-header">
        <div>
            <h1>Detail Tiket Grooming</h1>
            <p>Informasi lengkap tiket {{ $ticket->code }}.</p>
        </div>

        <div class="gs-header-actions">
            <a href="{{ route('todo.index') }}" class="gs-btn">
                Kembali
            </a>

            {{-- Syaratnya sama dengan TodoController::take() --}}
            @role('pekerja')
                @if ($ticket->status === \App\Enums\TicketStatus::Menunggu
                    && $ticket->payment_status === \App\Enums\PaymentStatus::Dibayar
                    && ! $ticket->worker_id)
                    <form method="POST" action="{{ route('todo.take', $ticket) }}">
                        @csrf
                        <button type="submit" class="gs-btn gs-btn-primary">
                            {{ $ticket->isDijemput() ? 'Ambil & Jemput' : 'Ambil Tiket' }}
                        </button>
                    </form>
                @endif
            @endrole
        </div>
    </div>

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif

    {{-- HEADER TIKET --}}
    <div class="gs-ticket-header">
        <div>
            <span class="gs-label">Kode Tiket</span>
            <h2>{{ $ticket->code }}</h2>
        </div>

        <div class="gs-badges">
            <span class="gs-badge">{{ $ticket->status->name }}</span>
            <span class="gs-badge">{{ $ticket->payment_status->name }}</span>
        </div>
    </div>

 
<div class="gs-card-grid">

    {{-- KOLOM KIRI --}}
    <div class="gs-left-column">

        {{-- INFORMASI PEMILIK --}}
        <section class="gs-info-card">
            <h3>Informasi Pemilik</h3>

            <div class="gs-grid">
                <div class="gs-item">
                    <span>Nama Pemilik</span>
                    <strong>{{ $ticket->user->name ?? '-' }}</strong>
                </div>

                <div class="gs-item">
                    <span>Email</span>
                    <strong>{{ $ticket->user->email ?? '-' }}</strong>
                </div>

                <div class="gs-item">
                    <span>Nama Kontak</span>
                    <strong>{{ $ticket->contact_name }}</strong>
                </div>

                <div class="gs-item">
                    <span>Nomor Telepon</span>
                    <strong>{{ $ticket->contact_phone }}</strong>
                </div>
            </div>

            <div class="gs-card-divider"></div>

            {{-- INFORMASI KUCING --}}
            <h3>Informasi Kucing</h3>

            <div class="gs-grid">
                <div class="gs-item">
                    <span>Nama Kucing</span>
                    <strong>{{ $ticket->cat->name ?? '-' }}</strong>
                </div>

                <div class="gs-item">
                    <span>Ras Kucing</span>
                    <strong>{{ $ticket->cat->breed ?? '-' }}</strong>
                </div>

                <div class="gs-item gs-full">
                    <span>Catatan Khusus Kucing</span>
                    <strong>{{ $ticket->cat->special_notes ?? '-' }}</strong>
                </div>
            </div>
        </section>

    </div>

    {{-- KOLOM KANAN --}}
    <div class="gs-right-column">

        {{-- INFORMASI LAYANAN --}}
        <section class="gs-info-card">
            <h3>Informasi Layanan</h3>

            <div class="gs-grid">
                <div class="gs-item">
                    <span>Layanan</span>
                    <strong>{{ $ticket->service->name ?? '-' }}</strong>
                </div>

                <div class="gs-item">
                    <span>Total Harga</span>
                    <strong>Rp {{ number_format($ticket->total_price, 0, ',', '.') }}</strong>
                </div>

                @if ($ticket->pickup_fee > 0)
                    <div class="gs-item">
                        <span>Ongkir Penjemputan</span>
                        <strong>Rp {{ number_format($ticket->pickup_fee, 0, ',', '.') }}</strong>
                    </div>
                @endif

                <div class="gs-item gs-full">
                    <span>Metode Pengantaran</span>
                    <strong>
                        {{ $ticket->pickup_method?->value === 'dijemput'
                            ? 'Dijemput staff'
                            : 'Antar sendiri' }}
                    </strong>
                </div>

                @if ($ticket->address)
                    <div class="gs-item gs-full">
                        <span>Alamat Penjemputan</span>
                        <strong>{{ $ticket->address }}</strong>
                    </div>
                @endif

                <div class="gs-item gs-full">
                    <span>Catatan Grooming</span>
                    <strong>{{ $ticket->notes ?: '-' }}</strong>
                </div>
            </div>
        </section>

        {{-- INFORMASI PENGERJAAN --}}
        <section class="gs-info-card">
            <h3>Informasi Pengerjaan</h3>

            <div class="gs-grid">
                <div class="gs-item gs-full">
                    <span>Pekerja</span>
                    <strong>{{ $ticket->worker?->name ?? 'Belum ditugaskan' }}</strong>
                </div>

                @if (auth()->user()->hasRole('admin')
        && $ticket->status === \App\Enums\TicketStatus::Menunggu
        && ! $ticket->worker_id)

    @if ($ticket->escalated_at)
        <div class="gs-item gs-full">
            <span class="gs-escalated">
                Belum diambil sejak {{ $ticket->created_at->diffForHumans() }}
            </span>
        </div>
    @endif

    <form method="POST" action="{{ route('todo.assign', $ticket) }}" class="gs-item gs-full gs-assign">
        @csrf
        @method('PATCH')

        <span>Tugaskan Pekerja</span>

        <select name="worker_id" required>
            <option value="">Pilih pekerja</option>
            @foreach ($workers as $w)
                <option value="{{ $w->id }}" @selected(old('worker_id') == $w->id)>
                    {{ $w->name }}
                    — {{ $w->active_tickets ? $w->active_tickets . ' tiket aktif' : 'kosong' }}
                </option>
            @endforeach
        </select>

        @error('worker_id')
            <p class="groom-form-error" style="color: var(--error); font-size: .8125rem; font-weight: 600;">
                {{ $message }}
            </p>
        @enderror

        <button type="submit" class="gs-btn">Tugaskan</button>
    </form>
@endif

                <div class="gs-item gs-full">
                    <span>Waktu Tiket Dibuat</span>
                    <strong>{{ $ticket->created_at->format('d M Y, H:i') }}</strong>
                </div>

                @if ($ticket->taken_at)
                    <div class="gs-item gs-full">
                        <span>{{ $ticket->isDijemput() ? 'Diambil (Dijemput)' : 'Diambil Pekerja' }}</span>
                        <strong>{{ $ticket->taken_at->format('d M Y, H:i') }}</strong>
                    </div>
                @endif

                @if ($ticket->started_at)
                    <div class="gs-item gs-full">
                        <span>Mulai Dikerjakan</span>
                        <strong>{{ $ticket->started_at->format('d M Y, H:i') }}</strong>
                    </div>
                @endif
            </div>
        </section>

    </div>

</div>


    {{-- ALASAN PENOLAKAN --}}
    @if ($ticket->rejection_reason)
        <div class="gs-rejection">
            <strong>Alasan Penolakan</strong>
            <p>{{ $ticket->rejection_reason }}</p>
        </div>
    @endif

</div>
@endsection
