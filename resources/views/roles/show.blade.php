@extends('layouts.app')

@section('title', 'Detail Role')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
    <link rel="stylesheet" href="{{ asset('css/roleshow.css') }}">
@endpush

@section('content')
<div class="page rs-page">

    <div class="rs-header">
        <div>
            <h1>Detail Role</h1>
            <p>Informasi role dan hak akses yang dimilikinya.</p>
        </div>

        <div class="rs-header-actions">
            <a href="{{ route('roles.index') }}" class="u-btn">Kembali</a>
            <a href="{{ route('roles.edit', $role->id) }}" class="u-btn">Edit</a>
        </div>
    </div>

    {{-- RINGKASAN ROLE --}}
    <section class="rs-card rs-summary" style="{{ $role->color_style }}">
        <div class="u-icon u-{{ $role->name }}">
            <span class="u-glyph"
                  style="--icon: url('{{ asset('icons/roles/' . ($role->icon ?? 'profile.svg')) }}')"></span>
        </div>

        <div class="rs-summary-info">
            <h2>{{ ucfirst($role->name) }}</h2>
            <p>{{ $role->description ?: 'Tidak ada deskripsi role.' }}</p>
        </div>

        <span class="u-badge u-{{ $role->name }}">{{ $role->users_count }} Pengguna</span>
    </section>

    {{-- INFORMASI --}}
    <section class="rs-card">
        <h3>Informasi Role</h3>

        <dl class="rs-grid">
            <div class="rs-item">
                <dt>Nama role</dt>
                <dd>{{ $role->name }}</dd>
            </div>
            <div class="rs-item">
                <dt>Jenis</dt>
                <dd>{{ $isCore ? 'Role inti (nama dikunci, tidak bisa dihapus)' : 'Role kustom' }}</dd>
            </div>
            <div class="rs-item">
                <dt>Jumlah pengguna</dt>
                <dd>{{ $role->users_count }}</dd>
            </div>
            <div class="rs-item">
                <dt>Jumlah permission</dt>
                <dd>{{ $role->permissions->count() }} dari {{ $allPermissions->count() }}</dd>
            </div>
            <div class="rs-item">
                <dt>Dibuat</dt>
                <dd>{{ $role->created_at?->format('d M Y, H:i') ?? '-' }}</dd>
            </div>
            <div class="rs-item">
                <dt>Terakhir diubah</dt>
                <dd>{{ $role->updated_at?->format('d M Y, H:i') ?? '-' }}</dd>
            </div>
        </dl>

        @if ($users->isNotEmpty())
            <div class="rs-divider"></div>
            <h3>Pengguna dengan role ini</h3>
            <ul class="rs-users">
                @foreach ($users as $user)
                    <li><strong>{{ $user->name }}</strong> <span>{{ $user->email }}</span></li>
                @endforeach
            </ul>
            @if ($role->users_count > $users->count())
                <p class="rs-note">dan {{ $role->users_count - $users->count() }} pengguna lainnya.
                    <a href="{{ route('pengguna.index') }}">Lihat Daftar Pengguna</a></p>
            @endif
        @endif
    </section>

    {{-- HAK AKSES FITUR --}}
    <section class="rs-card">
        <h3>Hak Akses Fitur</h3>

        @if ($isCore)
            @if ($role->name === 'admin')
                <p class="rs-note">Admin otomatis lolos semua pengecekan hak akses (Gate), jadi daftar di bawah adalah fitur yang memang disediakan untuk admin.</p>
            @endif

            @foreach ($features as $group => $items)
                <div class="rs-group">
                    <h4>{{ $group }}</h4>
                    <ul class="rs-access">
                        @foreach ($items as $item)
                            <li class="{{ $item['allowed'] ? 'is-allowed' : 'is-denied' }}">
                                <span class="rs-mark" aria-hidden="true">{{ $item['allowed'] ? '✓' : '✕' }}</span>
                                <div>
                                    <strong>{{ $item['name'] }}</strong>
                                    <small>{{ $item['detail'] }}</small>
                                </div>
                                <span class="rs-state">{{ $item['allowed'] ? 'Boleh' : 'Tidak boleh' }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        @else
            <p class="rs-note">Role kustom tidak punya daftar fitur bawaan. Hak aksesnya ditentukan oleh permission di bawah.</p>
        @endif
    </section>

    {{-- PERMISSION --}}
    <section class="rs-card">
        <h3>Permission Manajemen Role</h3>
        <p class="rs-note">Permission ini dipakai untuk membatasi akses ke halaman Manajemen Role.</p>

        <ul class="rs-perms">
            @forelse ($allPermissions as $permission)
                @php $has = in_array($permission->id, $grantedIds, true); @endphp
                <li class="{{ $has ? 'is-allowed' : 'is-denied' }}">
                    <span class="rs-mark" aria-hidden="true">{{ $has ? '✓' : '✕' }}</span>
                    <code>{{ $permission->name }}</code>
                </li>
            @empty
                <li class="rs-note">Belum ada permission yang terdaftar.</li>
            @endforelse
        </ul>
    </section>

</div>
@endsection
