
@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    <link rel="stylesheet" href="{{ asset('css/history.css') }}">
@endpush

@section('content')

@use('App\Enums\TicketStatus')

<main class="page dashboard-page">

    <header class="dashboard-header">
        <div>
            <br>
            <h1>
                <span id="greeting">Halo</span>, {{ auth()->user()->name }}!
            </h1>

            <p class="dashboard-description">
                {{ $isStaff
                    ? 'Pantau aktivitas dan perkembangan tiket layanan.'
                    : 'Pantau tiket dan layanan yang pernah kamu gunakan.' }}
            </p>
        </div>
    </header>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="notice">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="notice" role="alert">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Statistik Admin --}}
    @hasrole('admin')

        <section class="dashboard-section">

            <div class="dashboard-section-heading">

                <div>
                    <h2>Statistik Tiket</h2>
                    <p>Ringkasan tiket berdasarkan periode.</p>
                </div>

                <nav class="dashboard-filter" aria-label="Rentang waktu">

                    @foreach ($ranges as $key => $label)

                        <a
                            href="{{ route('dashboard', ['range' => $key]) }}"
                            @if ($range === $key)
                                aria-current="true"
                            @endif
                        >
                            {{ $label }}
                        </a>

                    @endforeach

                </nav>

            </div>

            <div class="admin-stats-card">

                <div class="admin-total">
                    <span class="stat-label">Total tiket</span>
                    <strong>{{ $total }}</strong>
                    <span class="stat-period">
                        {{ $ranges[$range] }}
                    </span>
                </div>

                <div class="admin-status-list">

                    @foreach ($labels as $key => $label)

                        <div class="admin-status-item">
                            <span>{{ $label }}</span>
                            <strong>{{ $counts[$key] ?? 0 }}</strong>
                        </div>

                    @endforeach

                </div>

            </div>

        </section>

    @endhasrole

    {{-- Statistik Pendapatan Admin --}}
    @hasrole('admin')
        @include('dashboard.revenue')
    @endhasrole

    {{-- Statistik Pengguna --}}
    @unless ($isStaff)

        <section class="dashboard-section">

            <div class="dashboard-section-heading">

                <div>
                    <h2>Aktivitas Saya</h2>
                    <p>Ringkasan tiket dan layanan yang kamu pilih.</p>
                </div>

                <nav class="dashboard-filter" aria-label="Rentang waktu">

                    @foreach ($ranges as $key => $label)

                        <a
                            href="{{ route('dashboard', ['range' => $key]) }}"
                            @if ($range === $key)
                                aria-current="true"
                            @endif
                        >
                            {{ $label }}
                        </a>

                    @endforeach

                </nav>

            </div>

            <div class="user-stats-grid">

                <article class="user-total-card">

                    <div class="user-stat-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             aria-hidden="true">

                            <path
                                d="M8 6H5.5A1.5 1.5 0 0 0 4 7.5v12A1.5 1.5 0 0 0 5.5 21h13a1.5 1.5 0 0 0 1.5-1.5V7.5A1.5 1.5 0 0 0 18.5 6H16"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                            />

                            <path
                                d="M9 4h6v4H9zM8 13h8M8 17h5"
                                stroke="currentColor"
                                stroke-width="1.7"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />

                        </svg>

                    </div>

                    <span class="user-stat-label">
                        Total tiket dibuat
                    </span>

                    <strong class="user-stat-number">
                        {{ $total }}
                    </strong>

                    <span class="user-stat-period">
                        {{ $ranges[$range] }}
                    </span>

                </article>

                <article class="service-stats-card">

                    <div class="service-stats-heading">

                        <div>
                            <h3>Layanan yang digunakan</h3>
                            <p>Jumlah tiket berdasarkan layanan.</p>
                        </div>

                    </div>

                    @if ($serviceCounts->isNotEmpty())

                        @foreach ($serviceCounts as $serviceName => $count)

                            <div class="service-stat-row">

                                <div class="service-stat-info">

                                    <span class="service-stat-name">
                                        {{ $serviceName }}
                                    </span>

                                    <strong>{{ $count }} tiket</strong>

                                </div>

                                <div class="service-stat-track">

                                    <span
                                        class="service-stat-fill"
                                        style="width: {{ $total > 0 ? ($count / $total) * 100 : 0 }}%"
                                    ></span>

                                </div>

                            </div>

                        @endforeach

                    @else

                        <div class="service-stats-empty">
                            <p>
                                Belum ada layanan yang digunakan pada periode ini.
                            </p>
                        </div>

                    @endif

                </article>

            </div>

        </section>

    @endunless


    {{-- Daftar Tiket --}}
    <section class="dashboard-section ticket-section">

        {{-- Dekorasi Kucing --}}
        <div class="dashboard-cat-decoration">

            <img
                src="{{ asset('images/dashboard-hidingcat.png') }}"
                alt=""
                aria-hidden="true"
            >

        </div>

        <div class="dashboard-section-heading ticket-heading">

            <div>

                <h2>
                    {{ $isStaff ? 'Tiket Terbaru' : 'Tiket Saya' }}
                </h2>

                <p>
                    {{ $isStaff
                        ? 'Daftar tiket yang baru masuk ke sistem.'
                        : 'Perkembangan tiket layanan milikmu.' }}
                </p>

            </div>

        </div>

        <div class="dashboard-ticket-list">

            @if ($tickets->isNotEmpty())

                @foreach ($tickets as $t)

                    <article class="dashboard-ticket">

                        {{-- Informasi Tiket --}}
                        <div class="dashboard-ticket-main">

                            <div class="ticket-identity">

                                <span class="ticket-code">
                                    #{{ $t->code }}
                                </span>

                                @if ($isStaff)

                                    <span class="ticket-owner">
                                        {{ $t->user?->name ?? '-' }}
                                    </span>

                                @endif

                            </div>

                            <h3 class="ticket-service-name">
                                {{ $t->service?->name ?? 'Layanan tidak tersedia' }}
                            </h3>

                            <div class="ticket-details">

                                <span>
                                    {{ $t->cat?->name ?? 'Data kucing tidak tersedia' }}
                                </span>

                                <span class="ticket-detail-dot"></span>

                                <span>
                                    {{ $t->created_at->format('d/m/Y, H:i') }}
                                </span>

                            </div>

                        </div>


                        {{-- Progress Tiket --}}
                        <div class="dashboard-ticket-progress">

                            @if ($t->status === TicketStatus::Ditolak)

                                <div class="ticket-rejected">

                                    <span class="ticket-status-dot"></span>

                                    <strong>Ditolak</strong>

                                </div>

                                @if ($t->rejection_reason)

                                    <p class="ticket-rejection-reason">
                                        {{ $t->rejection_reason }}
                                    </p>

                                @endif

                            @else

                                <ol class="ticket-steps"
                                    aria-label="Status tiket">

                                    @foreach ($t->steps() as $key => $label)

                                        <li
                                            @class([
                                                'ticket-step',
                                                'is-done' => $t->step() >= $loop->iteration,
                                                'is-current' => $t->step() === $loop->iteration,
                                            ])

                                            @if ($t->step() === $loop->iteration)
                                                aria-current="step"
                                            @endif
                                        >

                                            <span class="ticket-step-marker"></span>

                                            <span class="ticket-step-label">
                                                {{ $label }}
                                            </span>

                                        </li>

                                    @endforeach

                                </ol>

                            @endif

                        </div>


                        {{-- Review & Rating Pengguna --}}
                        @unless ($isStaff)

                            @hasrole('pengguna')

                                @if ($t->review)

                                    <div class="dashboard-review-section">

                                        <div class="dashboard-review-info">

                                            <h4>Ulasan sudah diberikan</h4>

                                            <p>
                                                Terima kasih atas penilaianmu!
                                            </p>

                                        </div>

                                        <div class="dashboard-review-result">

                                            <span class="dashboard-review-stars">
                                                {{ str_repeat('★', $t->review->rating) }}{{ str_repeat('☆', 5 - $t->review->rating) }}
                                            </span>

                                            <strong>
                                                {{ $t->review->rating }}/5
                                            </strong>

                                        </div>

                                    </div>

                                @elseif ($t->canBeReviewed())

                                    <div class="dashboard-review-section">

                                        <div class="dashboard-review-info">

                                            <h4>
                                                Bagaimana pengalamanmu?
                                            </h4>

                                            <p>
                                                Berikan rating kepada pekerja kami.
                                            </p>

                                        </div>

                                        <button
                                            type="button"
                                            class="dashboard-review-btn"
                                            onclick="document.getElementById('review-{{ $t->id }}').showModal()"
                                        >
                                            ☆ Beri Ulasan
                                        </button>

                                    </div>

                                    @include('pengguna.history.review-modal', [
                                        'ticket' => $t
                                    ])

                                @endif

                            @endhasrole

                        @endunless

                    </article>

                @endforeach

            @else

                <div class="dashboard-empty">

                    <div class="dashboard-empty-icon">

                        <svg viewBox="0 0 24 24"
                             fill="none"
                             aria-hidden="true">

                            <path
                                d="M7 3.75h7l5 5V20a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1V4.75a1 1 0 0 1 1-1Z"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linejoin="round"
                            />

                            <path
                                d="M14 4v5h5M9 14h6M9 17h6"
                                stroke="currentColor"
                                stroke-width="1.6"
                                stroke-linecap="round"
                            />

                        </svg>

                    </div>

                    <h3>Belum ada tiket</h3>

                    <p>
                        {{ $isStaff
                            ? 'Belum ada tiket yang masuk ke sistem.'
                            : 'Kamu belum membuat tiket layanan.' }}
                    </p>

                </div>

            @endif

        </div>

    </section>

</main>

<script>
    (function () {
        const h = new Date().getHours();
        let sapaan = 'Malam';

        if (h >= 5 && h < 11) {
            sapaan = 'Pagi';
        } else if (h >= 11 && h < 15) {
            sapaan = 'Siang';
        } else if (h >= 15 && h < 18) {
            sapaan = 'Sore';
        }

        document.getElementById('greeting').textContent = sapaan;
    })();
</script>

@if ($ratingTicket)
    <dialog id="rating-popup" class="review-modal" style="margin: auto;">
        <form method="POST" action="{{ route('pengguna.tickets.review.store', $ratingTicket) }}">
            @csrf

            <div style="display: flex; justify-content: flex-start;">
                <button type="button" aria-label="Tutup"
                        onclick="this.closest('dialog').close()"
                        style="background: none; border: 0; font-size: 28px; cursor: pointer;">
                    &times;
                </button>
            </div>

            <h2 style="text-align: center;">
                Kucingmu {{ $ratingTicket->cat?->name }} udah {{ $ratingTicket->isPenitipan() ? 'selesai dititip' : 'di grooming' }} nih, kasih rating yuk
            </h2>
            <p style="text-align: center;">
                {{ $ratingTicket->service->name }} oleh {{ $ratingTicket->worker?->name }}
            </p>

            <fieldset class="review-rating-group">
                <legend>Berikan rating</legend>
                <div class="star-rating">
                    @for ($i = 5; $i >= 1; $i--)
                        <input type="radio" name="rating" id="popup-star-{{ $i }}" value="{{ $i }}" required>
                        <label for="popup-star-{{ $i }}" title="{{ $i }} bintang">★</label>
                    @endfor
                </div>
            </fieldset>

            <div class="review-comment">
                <label for="popup-comment">Komentar (opsional)</label>
                <textarea id="popup-comment" name="comment" rows="3" maxlength="1000"></textarea>
            </div>

            <div class="review-modal-footer">
                <button type="submit" class="groom-btn groom-btn-primary">Kirim Ulasan</button>
            </div>
        </form>
    </dialog>

    <script>
        document.getElementById('rating-popup').showModal();
    </script>
@endif

@endsection
