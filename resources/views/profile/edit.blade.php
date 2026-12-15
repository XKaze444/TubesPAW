@extends('layouts.app')

@section('title', 'Edit Profile')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profile-edit.css') }}">
@endpush

@section('content')
<main>
    <div class="page profile-page">

        <div class="profile-header">
            <h1>Edit Profile</h1>
            <p>Perbarui informasi akun Anda.</p>
        </div>

        <section class="profile-card">

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- Informasi Akun --}}
                <div class="edit-section">
                    <div class="edit-section-heading">
                        <h3>Informasi Akun</h3>
                        <p>Ubah nama dan email yang digunakan pada akun Anda.</p>
                    </div>
                    
                    <div class="edit-form-group">
                        <label for="photo">Foto Profil</label>

                        @if ($user->photo_path)
                            <img
                                src="{{ asset('storage/' . $user->photo_path) }}"
                                alt="Foto Profil {{ $user->name }}"
                                class="profile-photo-preview"
                            >
                        @endif

                        <input
                            type="file"
                            id="photo"
                            name="photo"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

                        @error('photo')
                            <span class="edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="edit-form-group">
                        <label for="name">Nama / Username</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            placeholder="Masukkan nama"
                            required
                        >
                        @error('name')
                            <span class="edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="edit-form-group">
                        <label for="email">Email</label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            placeholder="Masukkan email"
                            required
                        >
                        @error('email')
                            <span class="edit-error">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                {{-- Ganti Password --}}
                <div class="edit-section">
                    <div class="edit-section-heading">
                        <h3>Ganti Password</h3>
                        <p>
                            Kosongkan bagian ini jika tidak ingin mengganti password.
                        </p>
                    </div>

                    <div class="edit-form-group">
                        <label for="current_password">Password Lama</label>
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            placeholder="Masukkan password lama"
                            autocomplete="current-password"
                        >
                        @error('current_password')
                            <span class="edit-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="edit-form-grid">
                        <div class="edit-form-group">
                            <label for="password">Password Baru</label>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                placeholder="Minimal 8 karakter"
                                autocomplete="new-password"
                            >
                            @error('password')
                                <span class="edit-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="edit-form-group">
                            <label for="password_confirmation">
                                Konfirmasi Password Baru
                            </label>
                            <input
                                type="password"
                                id="password_confirmation"
                                name="password_confirmation"
                                placeholder="Ulangi password baru"
                                autocomplete="new-password"
                            >
                        </div>
                    </div>
                </div>

                {{-- Informasi Tambahan --}}
                <div class="edit-info">
                    <strong>Informasi:</strong>
                    Role akun dan ID akun tidak dapat diubah melalui halaman ini.
                </div>

                {{-- Actions --}}
                <div class="edit-actions">
                    <a href="{{ route('profile.index') }}" class="profile-btn">
                        Batal
                    </a>

                    <button type="submit" class="profile-btn profile-btn-primary">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </section>
    </div>
</main>
@endsection