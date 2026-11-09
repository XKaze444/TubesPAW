@extends('layouts.app')

@section('title', 'Detail Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page">
        <section>
            <div class="section-head">
                <h2>{{ $user->name }}</h2>
                <span class="u-badge" style="{{ $role?->color_style }}">{{ ucfirst($roleName) }}</span>
            </div>

            <div class="role-form-card">
                <dl class="detail-list">
                    <div><dt>Nama</dt><dd>{{ $user->name }}</dd></div>
                    <div><dt>Email</dt><dd>{{ $user->email }}</dd></div>
                    <div><dt>Role</dt><dd>{{ ucfirst($roleName) }}</dd></div>
                    <div><dt>Terdaftar</dt><dd>{{ $user->created_at?->translatedFormat('d F Y, H:i') }}</dd></div>
                </dl>

                <div class="form-actions">
                    <a href="{{ route('pengguna.index') }}" class="role-btn btn-cancel">Kembali</a>
                    <a href="{{ route('pengguna.edit', $user->id) }}" class="role-btn btn-edit">Edit</a>
                </div>
            </div>
        </section>
    </div>
</main>
@endsection