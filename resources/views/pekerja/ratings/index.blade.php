@extends('layouts.app')

@section('title', 'Rating Saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/worker-rating.css') }}">
@endpush

@section('content')
<div class="page worker-rating-page">

    {{-- Header --}}
    <div class="wr-header">
        <h1>Rating Saya</h1>
        <p>Pantau penilaian pengguna terhadap layanan yang telah kamu kerjakan.</p>
    </div>

    {{-- Statistik --}}
    <div class="wr-stats">

        <div class="wr-stat-card">
            <span class="wr-stat-icon wr-icon-yellow">★</span>

            <p class="wr-stat-label">Rata-rata Rating</p>

            <div class="wr-stat-value">
                {{ $totalReviews > 0
                    ? number_format($averageRating, 1)
                    : '-' }}
                <span class="wr-star">★</span>
            </div>

            <p class="wr-stat-caption">Dari 5 bintang</p>
        </div>

        <div class="wr-stat-card">
            <span class="wr-stat-icon wr-icon-purple">✎</span>

            <p class="wr-stat-label">Total Ulasan</p>

            <div class="wr-stat-value">
                {{ $totalReviews }}
            </div>

            <p class="wr-stat-caption">Ulasan yang diterima</p>
        </div>

        <div class="wr-stat-card">
            <span class="wr-stat-icon wr-icon-green">★</span>

            <p class="wr-stat-label">Rating Bintang 5</p>

            <div class="wr-stat-value">
                {{ $fiveStarPercentage }}%
            </div>

            <p class="wr-stat-caption">
                {{ $distribution[5]['count'] }} ulasan bintang 5
            </p>
        </div>

    </div>

    {{-- Distribusi Rating --}}
    <section class="wr-card">

        <div class="wr-card-header">
            <h2>Distribusi Rating</h2>
            <p>Rincian penilaian berdasarkan jumlah bintang.</p>
        </div>

        <div class="wr-distribution">

            @foreach ($distribution as $star => $data)

                <div class="wr-distribution-row">

                    <div class="wr-distribution-label">
                        {{ $star }}
                        <span class="wr-star">★</span>
                    </div>

                    <div class="wr-progress">
                        <div class="wr-progress-fill"
                             style="width: {{ $data['percentage'] }}%">
                        </div>
                    </div>

                    <span class="wr-distribution-count">
                        {{ $data['count'] }}
                    </span>

                    <span class="wr-distribution-percent">
                        {{ $data['percentage'] }}%
                    </span>

                </div>

            @endforeach

        </div>

    </section>

    {{-- Daftar Ulasan --}}
    <section class="wr-card">

        <div class="wr-card-header">
            <h2>Ulasan Pengguna</h2>
            <p>{{ $totalReviews }} ulasan diterima.</p>
        </div>

        {{-- Filter dan sorting ulasan --}}
        <form method="GET" action="{{ route('pekerja.ratings.index') }}" class="wr-filters">
            <div class="wr-filter-field">
                <label for="rating">Rating</label>
                <select name="rating" id="rating">
                    <option value="">Semua Bintang</option>
                    @for ($star = 5; $star >= 1; $star--)
                        <option value="{{ $star }}" @selected(request('rating') == $star)>
                            {{ $star }} Bintang
                        </option>
                    @endfor
                </select>
            </div>

            <div class="wr-filter-field">
                <label for="service_id">Jenis Layanan</label>
                <select name="service_id" id="service_id">
                    <option value="">Semua Layanan</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected(request('service_id') == $service->id)>
                            {{ $service->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="wr-filter-field">
                <label for="sort">Urutkan Tanggal</label>
                <select name="sort" id="sort">
                    <option value="latest" @selected($sort === 'latest')>Terbaru ke Terlama</option>
                    <option value="oldest" @selected($sort === 'oldest')>Terlama ke Terbaru</option>
                </select>
            </div>

            <div class="wr-filter-actions">
                <button type="submit" class="wr-filter-submit">Terapkan</button>
                <a href="{{ route('pekerja.ratings.index') }}" class="wr-filter-reset">Reset</a>
            </div>
        </form>

        @if ($reviews->total() > 0)
            <p class="wr-filter-result">
                Menampilkan {{ $reviews->firstItem() }}–{{ $reviews->lastItem() }}
                dari {{ $reviews->total() }} ulasan yang sesuai.
            </p>
        @endif

        @forelse ($reviews as $review)

            <article class="wr-review">

                <div class="wr-review-top">

                    <div class="wr-review-user">

                        <div class="wr-avatar">
                            {{ mb_strtoupper(
                                mb_substr(
                                    $review->user?->name ?? 'P',
                                    0,
                                    1
                                )
                            ) }}
                        </div>

                        <div>
                            <h3>
                                {{ $review->user?->name ?? 'Pengguna' }}
                            </h3>

                            <p>
                                {{ $review->created_at->format('d/m/Y, H:i') }}
                            </p>
                        </div>

                    </div>

                    <div class="wr-review-stars"
                         aria-label="Rating {{ $review->rating }} dari 5">

                        @for ($i = 1; $i <= 5; $i++)
                            <span class="{{ $i <= $review->rating
                                ? 'wr-star-active'
                                : 'wr-star-inactive' }}">
                                ★
                            </span>
                        @endfor

                    </div>

                </div>

                <div class="wr-review-service">

                    <span class="wr-service-badge">
                        {{ $review->ticket?->service?->name
                            ?? 'Layanan tidak tersedia' }}
                    </span>

                    <span class="wr-ticket-code">
                        {{ $review->ticket?->code ?? '-' }}
                    </span>

                </div>

                <div class="wr-review-comment">

                    @if (filled($review->comment))
                        {{ $review->comment }}
                    @else
                        <span class="wr-no-comment">
                            Pengguna tidak memberikan komentar.
                        </span>
                    @endif

                </div>

            </article>

        @empty

            <div class="wr-empty">
                <div class="wr-empty-icon">☆</div>
                @if (request()->hasAny(['rating', 'service_id']))
                    <h3>Ulasan Tidak Ditemukan</h3>
                    <p>Tidak ada ulasan yang sesuai dengan filter yang dipilih. Coba ubah filter atau reset pencarian.</p>
                @else
                    <h3>Belum Ada Ulasan</h3>
                    <p>Rating akan muncul setelah pengguna memberikan penilaian terhadap layananmu.</p>
                @endif
            </div>

        @endforelse

        {{-- Pagination --}}
        @if ($reviews->hasPages())

            <div class="wr-pagination">

                @if ($reviews->onFirstPage())
                    <span class="wr-page-btn wr-disabled">
                        Sebelumnya
                    </span>
                @else
                    <a href="{{ $reviews->previousPageUrl() }}"
                       class="wr-page-btn">
                        Sebelumnya
                    </a>
                @endif

                <span>
                    Halaman {{ $reviews->currentPage() }}
                    dari {{ $reviews->lastPage() }}
                </span>

                @if ($reviews->hasMorePages())
                    <a href="{{ $reviews->nextPageUrl() }}"
                       class="wr-page-btn">
                        Selanjutnya
                    </a>
                @else
                    <span class="wr-page-btn wr-disabled">
                        Selanjutnya
                    </span>
                @endif

            </div>

        @endif

    </section>

</div>
@endsection