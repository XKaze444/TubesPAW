@extends('layouts.app')

@section('title', 'Tambah Kamar Penitipan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/createboarding.css') }}">
@endpush

@section('content')
<div class="page boarding-page">
    <div class="cat-header">
        <div><h1>Tambah Kamar Penitipan</h1></div>
    </div>

    <div class="groom-form-card boarding-form-card">
        <form method="POST" action="{{ route('kelola-penitipan.store') }}">
            @csrf
            @include('kelola-penitipan._form')

            <div class="groom-form-actions boarding-form-actions">
                <a href="{{ route('kelola-penitipan.index') }}" class="groom-btn">Batal</a>
                <button type="submit" class="groom-btn groom-btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection