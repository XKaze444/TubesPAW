@extends('layouts.app')

@section('title', 'Detail Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
    <style>
        .u-detail-card { align-items: flex-start; flex-direction: column; gap: 20px; padding: 24px; }
        .u-detail-top { display: flex; align-items: center; gap: 16px; width: 100%; }
        .u-detail-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 16px 24px; width: 100%; margin: 0; }
        .u-detail-item dt { color: #64748b; font-size: 0.85rem; }
        .u-detail-item dd { margin: 2px 0 0; font-weight: 700; overflow-wrap: anywhere; }
        .u-detail-item.full { grid-column: 1 / -1; }
        @media (max-width: 600px) { .u-detail-grid { grid-template-columns: 1fr; } }
    </style>
@endpush

@section('content')
<div class="page">

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    <div class="section-head">
        <h2>Detail Pengguna</h2>

        <div class="u-header-actions">
            <a href="{{ route('pengguna.index') }}" class="u-btn">Kembali</a>
            <a href="{{ route('pengguna.edit', $user->id) }}" class="u-btn">Edit</a>
        </div>
    </div>

    <div class="u-card u-detail-card" style="{{ $role?->color_style }}">
        <div class="u-detail-top">
            <div class="u-icon">
                <span class="u-glyph"
                      style="--icon: url('{{ asset('icons/roles/' . ($role->icon ?? 'profile.svg')) }}')"></span>
            </div>

            <div class="u-info">
                <p class="u-name">{{ $user->name }}</p>
                <p class="u-email">{{ $user->email }}</p>
            </div>

            <span class="u-badge">{{ ucfirst($roleName) }}</span>
        </div>

        <dl class="u-detail-grid">
            <div class="u-detail-item">
                <dt>Nama</dt>
                <dd>{{ $user->name }}</dd>
            </div>

            <div class="u-detail-item">
                <dt>Email</dt>
                <dd>{{ $user->email }}</dd>
            </div>

            <div class="u-detail-item">
                <dt>Role</dt>
                <dd>{{ ucfirst($roleName) }}</dd>
            </div>

            <div class="u-detail-item">
                <dt>Terdaftar</dt>
                <dd>{{ $user->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}</dd>
            </div>

            @if ($role?->description)
                <div class="u-detail-item full">
                    <dt>Deskripsi Role</dt>
                    <dd style="font-weight: 400;">{{ $role->description }}</dd>
                </div>
            @endif
        </dl>
    </div>

    <div class="role-stats">
        <div class="role-stat-item">
            <p class="role-stat-caption">Kucing terdaftar</p>
            <p class="role-stat-number">{{ $user->cats_count }}</p>
        </div>

        <div class="role-stat-item">
            <p class="role-stat-caption">Tiket dibuat</p>
            <p class="role-stat-number">{{ $user->tickets_count }}</p>
        </div>

        <div class="role-stat-item">
            <p class="role-stat-caption">Tiket dikerjakan</p>
            <p class="role-stat-number">{{ $handledCount }}</p>
        </div>
    </div>

</div>
@endsection