
@extends('layouts.app')

@section('title', 'Detail Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page user-edit-page">

        @if (session('success'))
            <div class="notice">
                {{ session('success') }}
            </div>
        @endif

        {{-- Tombol kembali --}}
        <a href="{{ route('pengguna.index') }}"
           class="user-edit-back">
            <span>&larr;</span> Kembali ke Daftar Pengguna
        </a>

        {{-- Header --}}
        <div class="user-detail-header">

            <div class="user-edit-header">
                <h2>Detail Pengguna</h2>
                <p>Lihat informasi akun dan aktivitas pengguna.</p>
            </div>

            @if (auth()->user()?->hasRole('admin'))
                <a href="{{ route('pengguna.edit', $user->id) }}"
                   class="user-edit-btn-save">

                    <svg width="17" height="17"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m16 3 5 5"/>
                        <path d="M4 20l4-1 13-13-4-4L4 15z"/>
                    </svg>

                    Edit Pengguna

                </a>
            @endif

        </div>

        <div class="user-edit-layout">

            {{-- CARD PROFIL --}}
            <aside class="user-edit-profile"
                   style="{{ $role?->color_style }}">

                <div class="user-edit-avatar user-detail-avatar">
                    @if ($user->photo_path)
                        <img
                            src="{{ asset('storage/' . $user->photo_path) }}"
                            alt="Foto Profil {{ $user->name }}"
                        >
                    @else
                        {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                    @endif
                </div>

                <h3>{{ $user->name }}</h3>

                <p class="user-edit-email">
                    {{ $user->email }}
                </p>

                <span class="user-detail-badge">
                    {{ ucfirst($roleName) }}
                </span>

                <div class="user-edit-divider"></div>

                <div class="user-edit-profile-info">
                    <span>ID Pengguna</span>
                    <strong>#{{ $user->id }}</strong>
                </div>

                <div class="user-edit-profile-info">
                    <span>Terdaftar sejak</span>
                    <strong>
                        {{ $user->created_at?->translatedFormat('d M Y') ?? '-' }}
                    </strong>
                </div>

                @if ($role?->description)

                    <div class="user-edit-divider"></div>

                    <div class="user-edit-notice">
                        {{ $role->description }}
                    </div>

                @endif

            </aside>

            {{-- CARD INFORMASI --}}
            <div class="user-edit-card">

                {{-- Informasi akun --}}
                <div class="user-form-section-header">

                    <div class="user-form-icon">
                        <svg width="22" height="22"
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
                        <h4>Informasi Akun</h4>
                        <p>Informasi identitas pengguna yang terdaftar.</p>
                    </div>

                </div>

                <dl class="user-detail-info-grid">

                    <div class="user-detail-info-item">
                        <dt>Nama Lengkap</dt>
                        <dd>{{ $user->name }}</dd>
                    </div>

                    <div class="user-detail-info-item">
                        <dt>Alamat Email</dt>
                        <dd>{{ $user->email }}</dd>
                    </div>

                    <div class="user-detail-info-item">
                        <dt>Role Pengguna</dt>
                        <dd>{{ ucfirst($roleName) }}</dd>
                    </div>

                    <div class="user-detail-info-item">
                        <dt>Tanggal Pendaftaran</dt>
                        <dd>
                            {{ $user->created_at?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </dd>
                    </div>

                </dl>

                <div class="user-form-divider"></div>

                {{-- Statistik aktivitas --}}
                <div class="user-form-section-header">

                    <div class="user-form-icon">
                        <svg width="22" height="22"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M3 12h4l3-8 4 16 3-8h4"/>

                        </svg>
                    </div>

                    <div>
                        <h4>Aktivitas Pengguna</h4>
                        <p>Ringkasan aktivitas akun dalam sistem.</p>
                    </div>

                </div>

                <div class="user-detail-stats">

                    {{-- Statistik pelanggan --}}
                    @if ($user->hasAnyRole(['pengguna', 'admin']))

                        {{-- Kucing terdaftar --}}
                        <div class="user-detail-stat">

                            <div class="user-detail-stat-icon stat-green">

                                <svg width="24" height="24"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M3 11V4l6 4h6l6-4v7"/>
                                    <path d="M3 11a9 9 0 0 0 18 0"/>
                                    <path d="M8 13h.01M16 13h.01"/>
                                    <path d="m10 16 2 2 2-2"/>

                                </svg>

                            </div>

                            <strong>{{ $user->cats_count }}</strong>
                            <p>Kucing Terdaftar</p>
                            <small>Jumlah data kucing milik akun.</small>

                        </div>

                        {{-- Tiket dibuat --}}
                        <div class="user-detail-stat">

                            <div class="user-detail-stat-icon stat-blue">

                                <svg width="24" height="24"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <path d="M4 5h16v4a3 3 0 0 0 0 6v4H4v-4a3 3 0 0 0 0-6z"/>
                                    <path d="M13 5v3M13 11v2M13 16v3"/>

                                </svg>

                            </div>

                            <strong>{{ $user->tickets_count }}</strong>
                            <p>Tiket Dibuat</p>
                            <small>Jumlah pemesanan layanan.</small>

                        </div>

                    @endif

                    {{-- Statistik pekerja --}}
                    @if ($user->hasRole('pekerja'))

                        <div class="user-detail-stat">

                            <div class="user-detail-stat-icon stat-yellow">

                                <svg width="24" height="24"
                                     viewBox="0 0 24 24"
                                     fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <rect x="4" y="4"
                                          width="16" height="17" rx="2"/>
                                    <path d="M9 4V2h6v2"/>
                                    <path d="m8 13 3 3 5-6"/>

                                </svg>

                            </div>

                            <strong>{{ $handledCount }}</strong>
                            <p>Tiket Ditangani</p>
                            <small>Jumlah tiket yang ditugaskan.</small>

                        </div>

                    @endif

                </div>

                @unless ($user->hasAnyRole(['admin', 'pengguna', 'pekerja']))
                    <div class="user-edit-notice">
                        Belum ada statistik aktivitas khusus
                        untuk role akun ini.
                    </div>
                @endunless

            </div>

        </div>

    </div>
</main>
@endsection
