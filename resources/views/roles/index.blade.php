
@extends('layouts.app')

@section('title', 'Manajemen Role')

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
            <h2>Daftar Role</h2>
            <span class="count">{{ $roles->count() }}</span>
            <a href="{{ route('roles.create') }}" class="u-btn" style="margin-left: auto;">
                + Buat Role
            </a>
        </div>

        <div class="role-stats">
            <div class="role-stat-item">
                <p class="role-stat-number">{{ $roles->sum('users_count') }}</p>
                <p class="role-stat-caption">Total pengguna terdaftar</p>
            </div>

            @foreach ($roles as $role)
                <div class="role-stat-item">
<span class="u-count" style="{{ $role->color_style }}">
    {{ ucfirst($role->name) }}
</span>
                    <p class="role-stat-number">{{ $role->users_count }}</p>
                    <p class="role-stat-caption">Pengguna</p>
                </div>
            @endforeach
        </div>

        <div class="role-list">
            @forelse ($roles as $role)
                <div class="u-card" style="{{ $role->color_style }}">

                    <span class="u-no">{{ $loop->iteration }}.</span>

<div class="u-icon u-{{ $role->name }}">
    <span class="u-glyph"
          style="--icon: url('{{ asset('icons/roles/' . ($role->icon ?? 'profile.svg')) }}')"></span>
</div>

                    <div class="u-info">
                        <p class="u-name">{{ ucfirst($role->name) }}</p>
                        <p class="u-email">
                            {{ $role->description ?: 'Tidak ada deskripsi role.' }}
                        </p>
                    </div>

                    <span class="u-badge u-{{ $role->name }}">
                        {{ $role->users_count }} Pengguna
                    </span>

                    <div class="u-actions">
                        <a href="{{ route('roles.show', $role->id) }}"
                            class="u-btn">Show</a>

                        <a href="{{ route('roles.edit', $role->id) }}"
                            class="u-btn">Edit</a>

                        <form
                            action="{{ route('roles.destroy', $role->id) }}"
                            method="POST"
                            onsubmit="return confirm('Apakah kamu yakin ingin menghapus role {{ $role->name }}?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="u-btn u-btn-danger"
                                {{ $role->name === 'admin' ? 'disabled' : '' }}
                            >
                                Delete
                            </button>
                        </form>
                    </div>

                </div>
            @empty
                <div class="u-empty">
                    Belum ada role yang terdaftar.
                </div>
            @endforelse
        </div>

    </div>
</main>
@endsection
