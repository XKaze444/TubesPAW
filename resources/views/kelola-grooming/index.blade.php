@extends('layouts.app')

@section('title', 'Kelola Grooming')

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
            <h2>Kelola Grooming</h2>
            <span class="count">{{ $services->count() }}</span>
            <a href="{{ route('kelola-grooming.create') }}" class="u-btn" style="margin-left: auto;">
                + Tambah Layanan
            </a>
        </div>

        <div class="role-list">
            @forelse ($services as $service)
                <div class="u-card">
                    <span class="u-no">{{ $loop->iteration }}.</span>

                    <div class="u-info">
                        <p class="u-name">{{ $service->name }}</p>
                        <p class="u-email">
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                        </p>
                    </div>

                    <span class="u-badge">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span>

                    <div class="u-actions">
                        <a href="{{ route('kelola-grooming.edit', $service) }}" class="u-btn">Edit</a>

                        <form action="{{ route('kelola-grooming.destroy', $service) }}" method="POST"
                              onsubmit="return confirm('Hapus layanan {{ $service->name }}?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="u-btn u-btn-danger">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="u-empty">Belum ada layanan grooming.</div>
            @endforelse
        </div>

    </div>
</main>
@endsection