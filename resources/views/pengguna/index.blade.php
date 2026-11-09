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
            <a href="{{ route('pengguna.create') }}" class="u-btn" style="margin-left: auto;">+ Tambah Pengguna</a>
        </div>

        @foreach ($groups as $key => $group)
            @php $role = $group['role']; @endphp

            <div class="u-group" style="{{ $role->color_style }}">
                <div class="u-group-head">
                    <h3>{{ $group['label'] }}</h3>
                    <span class="u-count">{{ $group['users']->count() }}</span>
                </div>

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
            </div>
        @endforeach

    </div>
</main>
@endsection