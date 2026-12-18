@extends('layouts.app')

@section('title', 'Statistik Kinerja Pekerja')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/laporan.css') }}">
    <link rel="stylesheet" href="{{ asset('css/kinerja.css') }}">
@endpush

@section('content')
<div class="page todo-page kinerja-page">

    {{-- Header --}}
    <div class="todo-header">
        <div>
            <h1>Statistik Kinerja Pekerja</h1>
            <p>
                Pantau performa pekerja berdasarkan
                penyelesaian tiket dan ulasan pengguna.
            </p>
        </div>

        <div class="kp-header-actions">

            <a href="{{ route('laporan.kinerja.pdf', [
                'dari' => $dari->format('Y-m-d'),
                'sampai' => $sampai->format('Y-m-d'),
            ]) }}"
            class="kp-btn kp-btn-primary">
                Download PDF
            </a>

            <a href="{{ route('laporan.index') }}" class="kp-btn">
                Kembali
            </a>

        </div>
    </div>

    {{-- Pesan error --}}
    @if ($errors->any())
        <div class="kp-error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    {{-- Filter Periode --}}
    <form action="{{ route('laporan.kinerja') }}"
          method="GET"
          class="kp-filter">

        <div class="kp-field">
            <label for="dari">Dari Tanggal</label>

            <input type="date"
                   name="dari"
                   id="dari"
                   value="{{ old('dari', $dari->format('Y-m-d')) }}"
                   required>
        </div>

        <div class="kp-field">
            <label for="sampai">Sampai Tanggal</label>

            <input type="date"
                   name="sampai"
                   id="sampai"
                   value="{{ old('sampai', $sampai->format('Y-m-d')) }}"
                   required>
        </div>

        <button type="submit" class="kp-btn kp-btn-primary">
            Terapkan Filter
        </button>

        <a href="{{ route('laporan.kinerja') }}" class="kp-btn">
            Reset
        </a>

    </form>

    {{-- Ringkasan Statistik --}}
    <div class="kp-summary">

        <div class="kp-stat kp-purple">
            <span>Total Pekerja</span>
            <strong>{{ $summary['total_workers'] }}</strong>
            <small>Akun dengan role pekerja</small>
        </div>

        <div class="kp-stat kp-green">
            <span>Tiket Selesai</span>
            <strong>{{ $summary['completed_tickets'] }}</strong>
            <small>Dalam periode terpilih</small>
        </div>

        <div class="kp-stat kp-orange">
            <span>Total Ulasan</span>
            <strong>{{ $summary['total_reviews'] }}</strong>
            <small>Ulasan dari pengguna</small>
        </div>

        <div class="kp-stat kp-yellow">
            <span>Rata-rata Rating</span>

            <strong>
                {{ $summary['average_rating'] !== null
                    ? number_format($summary['average_rating'], 2, ',', '.')
                    : '-' }}

                <span class="kp-star">★</span>
            </strong>

            <small>Dari maksimal 5 bintang</small>
        </div>

    </div>

    {{-- Grafik Rating --}}
    <section class="kp-card">

        <div class="kp-card-header">
            <h2>Perbandingan Rating Pekerja</h2>
            <p>Rata-rata penilaian setiap pekerja.</p>
        </div>

        <div class="kp-chart">

            @forelse ($performances as $worker)

                <div class="kp-chart-row">

                    <div class="kp-worker-name">
                        {{ $worker['name'] }}
                    </div>

                    <div class="kp-bar-track"
                         role="meter"
                         aria-label="Rating {{ $worker['name'] }}"
                         aria-valuemin="0"
                         aria-valuemax="5"
                         aria-valuenow="{{ $worker['average_rating'] ?? 0 }}"
                         aria-valuetext="{{ $worker['average_rating'] ?? 'Belum ada rating' }}">

                        <div class="kp-bar-fill"
                             style="width: {{ ($worker['average_rating'] ?? 0) * 20 }}%">
                        </div>

                    </div>

                    <span class="kp-chart-value">
                        {{ $worker['average_rating'] !== null
                            ? number_format($worker['average_rating'], 2, ',', '.')
                            : '-' }}
                    </span>

                </div>

            @empty

                <div class="kp-empty">
                    Belum ada data pekerja.
                </div>

            @endforelse

        </div>

    </section>

    {{-- Tabel Kinerja --}}
    <section class="kp-card">

        <div class="kp-card-header">

            <h2>Daftar Kinerja Pekerja</h2>

            <p>
                Periode {{ $dari->format('d/m/Y') }}
                sampai {{ $sampai->format('d/m/Y') }}
            </p>

        </div>

        <div class="kp-table-wrap">

            <table class="kp-table">

                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Pekerja</th>
                        <th>Tiket Selesai</th>
                        <th>Jumlah Ulasan</th>
                        <th>Rata-rata Rating</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($performances as $worker)

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td class="kp-name">
                                {{ $worker['name'] }}
                            </td>

                            <td>
                                <span class="kp-ticket-badge">
                                    {{ $worker['completed_tickets'] }} tiket
                                </span>
                            </td>

                            <td>{{ $worker['total_reviews'] }}</td>

                            <td>

                                @if ($worker['average_rating'] !== null)

                                    <span class="kp-rating-badge">
                                        ★ {{ number_format(
                                            $worker['average_rating'],
                                            2,
                                            ',',
                                            '.'
                                        ) }} / 5
                                    </span>

                                @else

                                    <span class="kp-muted">
                                        Belum ada rating
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="kp-empty">
                                Belum ada data pekerja.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>
@endsection