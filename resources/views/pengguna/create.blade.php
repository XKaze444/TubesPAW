
@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page user-edit-page">

        {{-- Tombol kembali --}}
        <a href="{{ route('pengguna.index') }}"
           class="user-edit-back">
            <span>&larr;</span> Kembali ke Daftar Pengguna
        </a>

        {{-- Header --}}
        <div class="user-edit-header">
            <h2>Tambah Pengguna</h2>
            <p>Buat akun baru dan tentukan hak akses pengguna.</p>
        </div>

        <div class="user-edit-layout">

            {{-- Card panduan --}}
            <aside class="user-edit-profile">

                <div class="user-edit-avatar">
                    <svg width="38" height="38"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="9" cy="7" r="4"/>
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M19 8v6"/>
                        <path d="M16 11h6"/>

                    </svg>
                </div>

                <h3>Akun Baru</h3>

                <p class="user-edit-email">
                    Lengkapi informasi untuk membuat akun pengguna.
                </p>

                <div class="user-edit-divider"></div>

                <div class="user-create-guide">

                    <h4>Panduan Role</h4>

                    {{-- Admin --}}
                    <div class="user-create-role">

                        <div class="user-create-role-icon u-admin">
                            <svg width="21" height="21"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                                <path d="m9 12 2 2 4-4"/>

                            </svg>
                        </div>

                        <div>
                            <strong>Admin</strong>
                            <p>Mengelola sistem dan pengguna.</p>
                        </div>

                    </div>

                    {{-- Pekerja --}}
                    <div class="user-create-role">

                        <div class="user-create-role-icon u-pekerja">
                            <svg width="21" height="21"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <rect x="3" y="7"
                                      width="18" height="14" rx="2"/>
                                <path d="M8 7V4h8v3"/>
                                <path d="M3 13h18"/>

                            </svg>
                        </div>

                        <div>
                            <strong>Pekerja</strong>
                            <p>Mengelola dan mengerjakan tiket layanan.</p>
                        </div>

                    </div>

                    {{-- Pengguna --}}
                    <div class="user-create-role">

                        <div class="user-create-role-icon u-pengguna">
                            <svg width="21" height="21"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>

                            </svg>
                        </div>

                        <div>
                            <strong>Pengguna</strong>
                            <p>Memesan layanan dan mengelola data kucing.</p>
                        </div>

                    </div>

                </div>

                <div class="user-edit-divider"></div>

                <div class="user-edit-notice">
                    Pastikan role yang dipilih sesuai dengan
                    tanggung jawab pengguna.
                </div>

            </aside>

            {{-- Card form tambah pengguna --}}
            <div class="user-edit-card">

                <div class="user-edit-card-header">
                    <h3>Informasi Akun Baru</h3>
                    <p>Isi data pengguna dengan benar.</p>
                </div>

                <form action="{{ route('pengguna.store') }}"
                      method="POST">

                    @csrf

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
                            Tambah Pengguna
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</main>
@endsection
