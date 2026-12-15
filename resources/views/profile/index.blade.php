
@extends('layouts.app')

@section('title', 'Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
@endpush

@section('content')

@php
    $roleName = $role->name ?? 'pengguna';
    $roleIcon = $role->icon ?? 'profile.svg';
    $roleColor = $role->color ?? '#065f46';

    $iconPath = public_path('icons/roles/' . $roleIcon);
@endphp

<main>
    <div class="page profile-page">
        @if (session('success'))
    <div class="notice">{{ session('success') }}</div>
@endif

        <div class="profile-header">
            <h1>Profile Saya</h1>
            <p>Kelola informasi akun Anda.</p>
        </div>

        <section class="profile-card"
         style="--role-color: {{ $roleColor }}">

            {{-- Profile Identity --}}
            <div class="profile-top">

            <div class="profile-avatar">

                @if ($user->photo_path)
                    <img
                        src="{{ asset('storage/' . $user->photo_path) }}"
                        alt="Foto Profil {{ $user->name }}"
                        class="profile-avatar-image"
                    >
                @elseif ($role && file_exists($iconPath))
                    <span
                        class="u-glyph"
                        style="--icon: url('{{ asset('icons/roles/' . $roleIcon) }}')">
                    </span>
                @else
                    <span class="profile-avatar-fallback">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                @endif

            </div>

                <div class="profile-identity">
                    <h2>{{ $user->name }}</h2>

                    <p>
                        Terdaftar sejak
                        {{ $user->created_at->format('d F Y') }}
                    </p>
                </div>

            </div>

            {{-- Profile Information --}}
            <div class="profile-details">

                <div class="profile-detail">
                    <label>USERNAME</label>
                    <p>{{ $user->name }}</p>
                </div>

                <div class="profile-detail">
                    <label>EMAIL</label>
                    <p>{{ $user->email }}</p>
                </div>

<div class="profile-detail">
    <label>ROLE</label>

    @if ($role)
        <span class="profile-role"
              style="--role-color: {{ $roleColor }}">
            {{ ucfirst($role->name) }}
        </span>
    @else
        <p>No Role Assigned</p>
    @endif
</div>

                <div class="profile-detail">
                    <label>ID AKUN</label>
                    <p>#{{ $user->id }}</p>
                </div>

            </div>

            {{-- Actions --}}
            <div class="profile-actions">

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <button type="submit" class="profile-btn">
                        Logout
                    </button>
                </form>

                <div class="profile-action-right">

<a href="{{ route('profile.edit') }}" class="profile-btn profile-btn-primary">
    Edit Profil
</a>

                    <button
                        type="button"
                        class="profile-btn profile-btn-danger"
                        onclick="confirmDelete()">
                        Hapus Akun
                    </button>

                </div>

            </div>

        </section>

    </div>
    
</main>

<script>
    function confirmDelete() {
        alert('Fitur hapus akun belum tersedia.');
    }
</script>

@endsection
