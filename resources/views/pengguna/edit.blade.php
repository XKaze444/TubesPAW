
@extends('layouts.app')

@section('title', 'Edit Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page user-edit-page">

        {{-- Tombol kembali --}}
        <a href="{{ route('pengguna.index') }}" class="user-edit-back">
            <span>&larr;</span> Kembali ke Daftar Pengguna
        </a>

        {{-- Header halaman --}}
        <div class="user-edit-header">
            <h2>Edit Pengguna</h2>
            <p>Kelola informasi akun dan hak akses pengguna.</p>
        </div>

        <div class="user-edit-layout">

            {{-- Card profil pengguna --}}
            <aside class="user-edit-profile">

                <div class="user-edit-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>

                <h3>{{ $user->name }}</h3>

                <p class="user-edit-email">
                    {{ $user->email }}
                </p>

                <span class="user-edit-badge">
                    {{ $user->roles->pluck('name')->implode(', ') ?: 'Belum memiliki role' }}
                </span>

                <div class="user-edit-divider"></div>

                <div class="user-edit-profile-info">
                    <span>ID Pengguna</span>
                    <strong>#{{ $user->id }}</strong>
                </div>

                <div class="user-edit-profile-info">
                    <span>Terdaftar sejak</span>
                    <strong>
                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                    </strong>
                </div>

                <div class="user-edit-divider"></div>

                <div class="user-edit-notice">
                    Pastikan informasi akun dan hak akses yang diberikan
                    sesuai dengan kebutuhan pengguna.
                </div>

            </aside>

            {{-- Card form edit --}}
            <div class="user-edit-card">

                <div class="user-edit-card-header">
                    <h3>Informasi Pengguna</h3>
                    <p>Perbarui data pribadi dan keamanan akun pengguna.</p>
                </div>

                <form action="{{ route('pengguna.update', $user->id) }}"
                      method="POST">

                    @csrf
                    @method('PUT')

                    <div class="user-edit-form">
                        @include('pengguna._form')
                    </div>

                    <div class="user-edit-actions">

                        <a href="{{ route('pengguna.index') }}"
                           class="user-edit-btn-cancel">
                            Batal
                        </a>

                        <button type="submit"
                                class="user-edit-btn-save">
                            Simpan Perubahan
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</main>
@endsection

@push('scripts')
    <script src="{{ asset('js/role-select.js') }}"></script>
@endpush
