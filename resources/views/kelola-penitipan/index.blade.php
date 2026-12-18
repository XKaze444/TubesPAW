@extends('layouts.app')

@section('title', 'Kelola Penitipan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page roles-page">

        @if (session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="notice role-error">{{ session('error') }}</div>
        @endif

        <div class="section-head">
            <h2>Kelola Penitipan</h2>
            <span class="count">{{ $rooms->count() }}</span>
            <a href="{{ route('kelola-penitipan.create') }}" class="u-btn" style="margin-left: auto;">
                + Tambah Kamar
            </a>
        </div>

        <div class="role-list">
            @forelse ($rooms as $room)
                @php $left = $room->slotsLeft(); @endphp
                <div class="u-card">
                    <span class="u-no">{{ $loop->iteration }}.</span>

                    <div class="u-info">
                        <p class="u-name">{{ $room->name }}</p>
                        <p class="u-email">
                            Rp {{ number_format($room->price, 0, ',', '.') }} / hari
                            · Kapasitas: {{ $room->capacity ?? 'tanpa batas' }}
                            · Sisa hari ini: {{ $left ?? '-' }}
                        </p>
                    </div>

                    <span class="u-badge">{{ $room->is_active ? 'Aktif' : 'Nonaktif' }}</span>

                    <div class="u-actions">
                        <a href="{{ route('kelola-penitipan.edit', $room) }}" class="u-btn">Edit</a>

                        <form action="{{ route('kelola-penitipan.destroy', $room) }}" method="POST"
                              onsubmit="return confirm('Hapus kamar {{ $room->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="u-btn u-btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="u-empty">Belum ada kamar penitipan.</div>
            @endforelse
        </div>

    </div>
</main>
@endsection