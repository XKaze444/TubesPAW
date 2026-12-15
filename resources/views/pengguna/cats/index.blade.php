
@extends('layouts.app')

@section('title', 'Kucing Saya')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cat.css') }}">
@endpush

@section('content')
<div class="page cat-page">

    <div class="cat-header">
        <div>
            <h1>Kucing Saya</h1>
            <p>Daftar kucing peliharaan yang kamu miliki.</p>
        </div>

        <a href="{{ route('pengguna.cats.create') }}" class="cat-btn cat-btn-primary">
            + Tambah Kucing
        </a>
    </div>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="notice cat-error">{{ session('error') }}</div>
    @endif

    <div class="cat-group">
        <div class="cat-group-head">
            <h3>Daftar Kucing</h3>
            <span class="cat-count">{{ $cats->count() }}</span>
        </div>

        <div class="cat-list">
            @forelse ($cats as $cat)
                <div class="cat-card">

                    <div class="cat-icon">
    @if ($cat->photo_path)
        <img src="{{ asset('storage/' . $cat->photo_path) }}"
             alt="Foto {{ $cat->name }}"
             style="width: 100px; height: 100px; object-fit: cover; border-radius: 12px;">
    @else
        🐱
    @endif
</div>

                    
                    <div class="cat-info">
                        <p class="cat-name">{{ $cat->name }}</p>

                        <p class="cat-meta">
                            {{ $cat->breed ?? 'Ras tidak diketahui' }}
                        </p>

                        <p class="cat-meta">
                            Jenis kelamin: {{ $cat->gender ?? 'Belum diketahui' }}
                        </p>

                        <p class="cat-meta">
                            Berat badan:
                            {{ $cat->weight !== null ? $cat->weight . ' kg' : 'Belum diketahui' }}
                        </p>

                        <p class="cat-meta">
                            Tanggal lahir:
                            {{ $cat->birth_date?->format('d M Y') ?? 'Tidak diketahui' }}
                        </p>

                        <p class="cat-meta">
                            Usia:
                            @if ($cat->birth_date)
                                @php
                                    $age = $cat->birth_date->diff(now());
                                @endphp

                                @if ($age->y > 0)
                                    {{ $age->y }} tahun {{ $age->m }} bulan
                                @elseif ($age->m > 0)
                                    {{ $age->m }} bulan
                                @else
                                    {{ $age->days }} hari
                                @endif
                            @else
                                Belum diketahui
                            @endif
                        </p>

                        @if ($cat->special_notes)
                            <p class="cat-notes">{{ $cat->special_notes }}</p>
                        @endif
                    </div>


                    <div class="cat-actions">
                        <a href="{{ route('pengguna.cats.edit', $cat) }}"
                           class="cat-btn">
                            Edit
                        </a>

                        <form method="POST"
                              action="{{ route('pengguna.cats.destroy', $cat) }}"
                              onsubmit="return confirm('Hapus data kucing ini?')">
                            @csrf
                            @method('DELETE')

                            <button type="submit" class="cat-btn cat-btn-danger">
                                Hapus
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="cat-empty">
                    Belum ada data kucing. Tambahkan kucing peliharaanmu terlebih dahulu.
                </div>
            @endforelse
        </div>
    </div>

</div>
@endsection
