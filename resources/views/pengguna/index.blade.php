
@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')

@php
    $isAdmin = auth()->user()?->hasRole('admin');
    $adminCount = $users->filter(fn ($account) =>
        $account->hasRole('admin')
    )->count();
@endphp

<main>
    <div class="page user-edit-page user-index-page">

        {{-- Notifikasi --}}
        @if (session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="notice role-error">{{ session('error') }}</div>
        @endif

        {{-- HEADER --}}
        <div class="user-index-header">

            <div class="user-edit-header">
                <h2>Daftar Pengguna</h2>
                <p>Kelola akun, informasi, dan hak akses pengguna.</p>
            </div>

            @if ($isAdmin)
                <a href="{{ route('pengguna.create') }}"
                   class="user-edit-btn-save">

                    <svg width="19" height="19"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M19 8v6M16 11h6"/>
                    </svg>

                    Tambah Pengguna
                </a>
            @endif

        </div>

        {{-- SUMMARY CARDS --}}
        <div class="user-index-stats">

            {{-- Total akun --}}
            <div class="user-index-stat">

                <div class="user-index-stat-icon">
                    <svg width="25" height="25"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M2 21v-2a7 7 0 0 1 14 0v2"/>
                        <path d="M17 4a4 4 0 0 1 0 8"/>
                        <path d="M22 21v-2a7 7 0 0 0-4-6"/>
                    </svg>
                </div>

                <p>Total Akun</p>
                <strong>{{ $users->count() }}</strong>
                <small>Seluruh akun terdaftar</small>

            </div>

            {{-- Statistik setiap role --}}
            @foreach ($groups as $key => $group)

                @php $role = $group['role']; @endphp

                <div class="user-index-stat"
                     style="{{ $role->color_style }}">

                    <div class="user-index-stat-icon user-index-role-icon">
                        <span class="u-glyph"
                              style="--icon: url('{{ asset('icons/roles/' . ($role->icon ?? 'profile.svg')) }}')">
                        </span>
                    </div>

                    <p>{{ ucfirst($role->name) }}</p>
                    <strong>{{ $group['users']->count() }}</strong>
                    <small>Akun dalam grup {{ $role->name }}</small>

                </div>

            @endforeach

        </div>

        {{-- SEARCH DAN FILTER --}}
        <div class="user-index-panel">

            <div class="user-index-toolbar">

                {{-- Search --}}
                <div class="user-index-search">

                    <svg width="20" height="20"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                    </svg>

                    <input type="search"
                           id="userSearch"
                           placeholder="Cari nama atau email..."
                           aria-label="Cari nama atau email pengguna">

                </div>

                {{-- Filter role --}}
                <select id="userRoleFilter"
                        class="user-index-select"
                        aria-label="Filter berdasarkan role">

                    <option value="">Semua Role</option>

                    @foreach ($groups as $group)
                        <option value="{{ $group['role']->name }}">
                            {{ ucfirst($group['role']->name) }}
                        </option>
                    @endforeach

                </select>

                {{-- Sorting --}}
                <select id="userSort"
                        class="user-index-select"
                        aria-label="Urutkan pengguna">

                    <option value="name-asc">Nama A-Z</option>
                    <option value="name-desc">Nama Z-A</option>
                    <option value="newest">Terbaru</option>
                    <option value="oldest">Terlama</option>

                </select>

                {{-- Reset --}}
                <button type="button"
                        id="resetUserFilters"
                        class="user-index-reset">

                    <svg width="16" height="16"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M3 12a9 9 0 1 1 3 7"/>
                        <path d="M3 4v8h8"/>
                    </svg>

                    Reset
                </button>

            </div>

            {{-- RESULT COUNTER --}}
            <div class="user-index-result">

                <p id="userResultCount" aria-live="polite">
                    Menampilkan {{ $users->count() }}
                    dari {{ $users->count() }} akun
                </p>

                <button type="button"
                        class="user-index-reset"
                        id="toggleAllGroups">
                    Buka Daftar
                </button>

            </div>

            {{-- DAFTAR PENGGUNA --}}
            <div class="user-index-groups">

                @foreach ($groups as $key => $group)

                    @php $role = $group['role']; @endphp

                    <div class="user-index-group-container"
                         data-role="{{ $role->name }}"
                         style="{{ $role->color_style }}">

                        {{-- Pengurutan posisi grup --}}
                        @if ($isAdmin)
                            <div class="user-index-move">

                                <form action="{{ route('roles.move', [$role->id, 'up']) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="user-index-move-btn"
                                            title="Naikkan posisi grup"
                                            aria-label="Naikkan posisi grup {{ $role->name }}"
                                            {{ $loop->first ? 'disabled' : '' }}>
                                        ↑
                                    </button>
                                </form>

                                <form action="{{ route('roles.move', [$role->id, 'down']) }}"
                                      method="POST">
                                    @csrf

                                    <button type="submit"
                                            class="user-index-move-btn"
                                            title="Turunkan posisi grup"
                                            aria-label="Turunkan posisi grup {{ $role->name }}"
                                            {{ $loop->last ? 'disabled' : '' }}>
                                        ↓
                                    </button>
                                </form>

                            </div>
                        @endif

                        <details class="u-group user-index-group"
                                 data-role="{{ $role->name }}"
                                 open>

                            <summary class="u-group-head user-index-group-head">

                                <span class="u-chevron"
                                      aria-hidden="true"></span>

                                <div class="user-index-group-icon">
                                    <span class="u-glyph"
                                          style="--icon: url('{{ asset('icons/roles/' . ($role->icon ?? 'profile.svg')) }}')">
                                    </span>
                                </div>

                                <h3>{{ $group['label'] }}</h3>

                                <span class="u-count user-index-group-count">
                                    {{ $group['users']->count() }}
                                </span>

                            </summary>

                            <div class="u-list user-index-list">

                                @forelse ($group['users'] as $user)

                                    @php
                                        $isSelf = $user->id === auth()->id();

                                        $isLastAdmin =
                                            $user->hasRole('admin')
                                            && $adminCount <= 1;

                                        $cannotDelete =
                                            $isSelf || $isLastAdmin;
                                    @endphp

                                    <div class="u-card user-index-card"
                                         data-name="{{ $user->name }}"
                                         data-email="{{ $user->email }}"
                                         data-created="{{ $user->created_at?->timestamp ?? 0 }}"
                                         data-id="{{ $user->id }}">

                                        {{-- Nomor urut --}}
                                        <span class="u-no user-index-number">
                                            {{ $loop->iteration }}.
                                        </span>

                                        {{-- Avatar --}}
                                        <div class="user-index-avatar">

                                            @if ($user->photo_path)
                                                <img
                                                    src="{{ asset('storage/' . $user->photo_path) }}"
                                                    alt="Foto Profil {{ $user->name }}"
                                                    class="user-index-avatar-image"
                                                >
                                            @else
                                                {{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}
                                            @endif

                                        </div>

                                        {{-- Informasi akun --}}
                                        <div class="u-info">

                                            <p class="u-name">
                                                {{ $user->name }}

                                                @if ($isSelf)
                                                    <span class="user-index-self">
                                                        Anda
                                                    </span>
                                                @endif
                                            </p>

                                            <p class="u-email">
                                                {{ $user->email }}
                                            </p>

                                        </div>

                                        {{-- Badge role --}}
                                        <span class="u-badge">
                                            {{ ucfirst($role->name) }}
                                        </span>

                                        {{-- Action Buttons --}}
                                        @if ($isAdmin)

                                            <div class="user-index-actions">

                                                {{-- Detail --}}
                                                <a href="{{ route('pengguna.show', $user->id) }}"
                                                   class="user-index-action"
                                                   title="Lihat detail"
                                                   aria-label="Lihat detail {{ $user->name }}">

                                                    <svg width="18" height="18"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.8"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">
                                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z"/>
                                                        <circle cx="12" cy="12" r="3"/>
                                                    </svg>

                                                </a>

                                                {{-- Edit --}}
                                                <a href="{{ route('pengguna.edit', $user->id) }}"
                                                   class="user-index-action action-edit"
                                                   title="Edit pengguna"
                                                   aria-label="Edit {{ $user->name }}">

                                                    <svg width="18" height="18"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.8"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">
                                                        <path d="m16 3 5 5"/>
                                                        <path d="M4 20l4-1 13-13-4-4L4 15z"/>
                                                    </svg>

                                                </a>

                                                {{-- Delete --}}
                                                <form action="{{ route('pengguna.destroy', $user->id) }}"
                                                      method="POST"
                                                      class="user-delete-form"
                                                      data-user-name="{{ $user->name }}">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="user-index-action action-delete"
                                                            title="{{ $cannotDelete ? 'Akun tidak dapat dihapus' : 'Hapus pengguna' }}"
                                                            aria-label="Hapus {{ $user->name }}"
                                                            {{ $cannotDelete ? 'disabled' : '' }}>

                                                        <svg width="18" height="18"
                                                             viewBox="0 0 24 24"
                                                             fill="none"
                                                             stroke="currentColor"
                                                             stroke-width="1.8"
                                                             stroke-linecap="round"
                                                             stroke-linejoin="round">
                                                            <path d="M3 6h18"/>
                                                            <path d="M5 6l1 15h12l1-15"/>
                                                            <path d="M9 6V3h6v3"/>
                                                            <path d="M10 10v7M14 10v7"/>
                                                        </svg>

                                                    </button>

                                                </form>

                                            </div>

                                        @endif

                                    </div>

                                @empty

                                    <div class="u-empty">
                                        Belum ada pengguna dengan
                                        role {{ $role->name }}.
                                    </div>

                                @endforelse

                            </div>

                        </details>

                    </div>

                @endforeach

            </div>

            {{-- EMPTY STATE --}}
            <div id="userEmptyState"
                 class="user-index-empty"
                 hidden>

                <div class="user-index-empty-icon">

                    <svg width="36" height="36"
                         viewBox="0 0 24 24"
                         fill="none" stroke="currentColor"
                         stroke-width="1.5"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m20 20-4-4"/>
                        <path d="M8 11h6"/>
                    </svg>

                </div>

                <h3>Pengguna tidak ditemukan</h3>

                <p>Coba gunakan kata kunci atau filter role yang berbeda.</p>

                <button type="button"
                        id="emptyResetFilters"
                        class="user-edit-btn-save">
                    Reset Pencarian
                </button>

            </div>

        </div>

    </div>
</main>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {

    const search = document.getElementById('userSearch');
    const roleFilter = document.getElementById('userRoleFilter');
    const sort = document.getElementById('userSort');
    const reset = document.getElementById('resetUserFilters');
    const toggle = document.getElementById('toggleAllGroups');
    const result = document.getElementById('userResultCount');
    const emptyState = document.getElementById('userEmptyState');
    const emptyReset = document.getElementById('emptyResetFilters');

    const groups = [...document.querySelectorAll(
        '.user-index-group-container'
    )];

    const totalUsers = {{ $users->count() }};

    // Penyimpanan status buka/tutup grup
    const store = {
        get(key) {
            try {
                return localStorage.getItem(key);
            } catch (e) {
                return null;
            }
        },
        set(key, value) {
            try {
                localStorage.setItem(key, value);
            } catch (e) {}
        }
    };

    const keyOf = group => 'grp-' + group.dataset.role;

    const hasFilter = () =>
        search.value.trim() !== '' || roleFilter.value !== '';

    const visibleGroups = () =>
        groups.filter(group => !group.hidden);

    function updateToggleText() {

        const visible = visibleGroups();

        const allOpen = visible.length > 0 &&
            visible.every(group =>
                group.querySelector('details').open
            );

        toggle.textContent = allOpen
            ? 'Tutup Daftar'
            : 'Buka Daftar';

        toggle.disabled = visible.length === 0;
    }

    // Pulihkan status grup sebelumnya
    groups.forEach(group => {

        const details = group.querySelector('details');

        details.open = store.get(keyOf(group)) !== 'closed';

        // Simpan status saat pengguna membuka/menutup grup
        details.querySelector('summary')
            .addEventListener('click', () => {

                if (!hasFilter()) {
                    store.set(
                        keyOf(group),
                        details.open ? 'closed' : 'open'
                    );
                }

            });

        details.addEventListener('toggle', updateToggleText);

    });

    function applyFilters() {

        const keyword = search.value.trim().toLowerCase();
        const selectedRole = roleFilter.value;
        const sortBy = sort.value;

        let visibleCount = 0;

        groups.forEach(group => {

            const list = group.querySelector('.user-index-list');
            const details = group.querySelector('details');
            const count = group.querySelector(
                '.user-index-group-count'
            );

            const cards = [...list.querySelectorAll(
                '.user-index-card'
            )];

            // Sorting dilakukan di dalam masing-masing grup
            cards.sort((a, b) => {

                switch (sortBy) {

                    case 'name-desc':
                        return b.dataset.name.localeCompare(
                            a.dataset.name, 'id'
                        );

                    case 'newest':
                        return Number(b.dataset.created) -
                               Number(a.dataset.created) ||
                               Number(b.dataset.id) -
                               Number(a.dataset.id);

                    case 'oldest':
                        return Number(a.dataset.created) -
                               Number(b.dataset.created) ||
                               Number(a.dataset.id) -
                               Number(b.dataset.id);

                    default:
                        return a.dataset.name.localeCompare(
                            b.dataset.name, 'id'
                        );
                }

            });

            let groupCount = 0;

            const matchesRole =
                selectedRole === '' ||
                group.dataset.role === selectedRole;

            cards.forEach(card => {

                list.appendChild(card);

                const name = card.dataset.name.toLowerCase();
                const email = card.dataset.email.toLowerCase();

                const matchesSearch =
                    name.includes(keyword) ||
                    email.includes(keyword);

                const visible =
                    matchesRole && matchesSearch;

                card.hidden = !visible;

                if (visible) {

                    groupCount++;
                    visibleCount++;

                    card.querySelector(
                        '.user-index-number'
                    ).textContent = groupCount + '.';
                }

            });

            count.textContent = groupCount;

            // Grup kosong tetap terlihat saat tidak mencari
            group.hidden =
                !matchesRole ||
                (keyword !== '' && groupCount === 0);

            // Buka hasil pencarian secara otomatis
            if (hasFilter() && !group.hidden) {
                details.open = true;
            }

        });

        result.textContent =
            `Menampilkan ${visibleCount} dari ${totalUsers} akun`;

        emptyState.hidden =
            visibleCount !== 0 ||
            (!hasFilter() && totalUsers === 0 &&
             groups.length > 0);

        // Jangan tampilkan tombol ubah posisi ketika filter aktif
        document.querySelectorAll('.user-index-move')
            .forEach(element => {
                element.hidden = hasFilter();
            });

        document.querySelector('.user-index-page')
            .classList.toggle('is-filtering', hasFilter());

        updateToggleText();
    }

    function restoreGroupState() {

        groups.forEach(group => {

            group.querySelector('details').open =
                store.get(keyOf(group)) !== 'closed';

        });
    }

    function handleFilterChange() {

        applyFilters();

        if (!hasFilter()) {
            restoreGroupState();
        }
    }

    function resetFilters() {

        search.value = '';
        roleFilter.value = '';
        sort.value = 'name-asc';

        applyFilters();
        restoreGroupState();

        search.focus();
    }

    search.addEventListener('input', handleFilterChange);
    roleFilter.addEventListener('change', handleFilterChange);
    sort.addEventListener('change', applyFilters);

    reset.addEventListener('click', resetFilters);
    emptyReset.addEventListener('click', resetFilters);

    // Buka/tutup seluruh grup yang terlihat
    toggle.addEventListener('click', () => {

        const visible = visibleGroups();

        const allOpen = visible.every(group =>
            group.querySelector('details').open
        );

        visible.forEach(group => {

            const details = group.querySelector('details');

            details.open = !allOpen;

            if (!hasFilter()) {

                store.set(
                    keyOf(group),
                    details.open ? 'open' : 'closed'
                );

            }

        });

        updateToggleText();
    });

    // Konfirmasi penghapusan akun
    document.querySelectorAll('.user-delete-form')
        .forEach(form => {

            form.addEventListener('submit', event => {

                const name = form.dataset.userName;

                const confirmed = window.confirm(
                    `Apakah Anda yakin ingin menghapus akun "${name}"?\n\nTindakan ini tidak dapat dibatalkan.`
                );

                if (!confirmed) {
                    event.preventDefault();
                }

            });

        });

    applyFilters();

});
</script>
@endpush
