@extends('layouts.app')

@section('title', 'Daftar Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page">

        @if (session('success'))
            <div class="notice">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="notice role-error">{{ session('error') }}</div>
        @endif

<div class="section-head">
    <h2>Daftar Pengguna</h2>
    <span class="count">{{ $users->count() }}</span>

    <div class="u-header-actions">
        <button type="button" class="u-btn" id="toggleAllGroups">
            Buka Daftar
        </button>

        <a href="{{ route('pengguna.create') }}" class="u-btn">
            + Tambah Pengguna
        </a>
    </div>
</div>

@foreach ($groups as $key => $group)
    @php $role = $group['role']; @endphp

    <details class="u-group" style="{{ $role->color_style }}" data-role="{{ $role->name }}">
                <summary class="u-group-head">
            <span class="u-chevron" aria-hidden="true"></span>
            <h3>{{ $group['label'] }}</h3>
            <span class="u-count">{{ $group['users']->count() }}</span>

            @if (auth()->user()->hasRole('admin'))
                <span class="u-move">
                    <form action="{{ route('roles.move', [$role->id, 'up']) }}" method="POST">
                        @csrf
                        <button class="u-btn u-move-btn" title="Naikkan" {{ $loop->first ? 'disabled' : '' }}>↑</button>
                    </form>
                    <form action="{{ route('roles.move', [$role->id, 'down']) }}" method="POST">
                        @csrf
                        <button class="u-btn u-move-btn" title="Turunkan" {{ $loop->last ? 'disabled' : '' }}>↓</button>
                    </form>
                </span>
            @endif
        </summary>

<div class="u-list">
    @forelse ($group['users'] as $user)
        <div class="u-card">
            <span class="u-no">{{ $loop->iteration }}.</span>

            <div class="u-icon">
                <span class="u-glyph"
                      style="--icon: url('{{ asset('icons/roles/' . ($role->icon ?? 'profile.svg')) }}')"></span>
            </div>

            <div class="u-info">
                <p class="u-name">{{ $user->name }}</p>
                <p class="u-email">{{ $user->email }}</p>
            </div>

            <span class="u-badge">{{ ucfirst($role->name) }}</span>

            <div class="u-actions">
                <a href="{{ route('pengguna.show', $user->id) }}" class="u-btn">Show</a>
                <a href="{{ route('pengguna.edit', $user->id) }}" class="u-btn">Edit</a>

                <form action="{{ route('pengguna.destroy', $user->id) }}" method="POST"
                      onsubmit="return confirm('Hapus pengguna {{ $user->name }}?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="u-btn u-btn-danger"
                            {{ $user->id === auth()->id() ? 'disabled' : '' }}>Delete</button>
                </form>
            </div>
        </div>
    @empty
        <div class="u-empty">Belum ada pengguna dengan role {{ $role->name }}.</div>
    @endforelse
</div>
    </details>
@endforeach

    </div>
</main>
<script>
(function () {
    const groups = [...document.querySelectorAll('details.u-group')];
    const toggleButton = document.getElementById('toggleAllGroups');

    if (!toggleButton) return;

    // localStorage bisa melempar error kalau diblokir browser, jadi dibungkus try/catch
    const store = {
        get(key) {
            try { return localStorage.getItem(key); } catch (e) { return null; }
        },
        set(key, value) {
            try { localStorage.setItem(key, value); } catch (e) { /* abaikan */ }
        },
    };

    const keyOf = (group) => 'grp-' + group.dataset.role;
    const allOpen = () => groups.length > 0 && groups.every((group) => group.open);

    const updateButtonText = () => {
        toggleButton.textContent = allOpen() ? 'Tutup Daftar' : 'Buka Daftar';
    };

    // Pasang tombol dulu supaya tetap jalan walau bagian lain gagal
    toggleButton.addEventListener('click', () => {
        const open = !allOpen();

        groups.forEach((group) => {
            group.open = open;
            store.set(keyOf(group), open ? 'open' : 'closed');
        });

        updateButtonText();
    });

    // Pulihkan status tiap grup, lalu simpan setiap kali dibuka atau ditutup
    groups.forEach((group) => {
        group.open = store.get(keyOf(group)) === 'open';

        group.addEventListener('toggle', () => {
            store.set(keyOf(group), group.open ? 'open' : 'closed');
            updateButtonText();
        });
    });

    updateButtonText();
})();
</script>
@endsection