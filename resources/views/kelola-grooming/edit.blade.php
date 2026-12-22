@extends('layouts.app')

@section('title', 'Edit Kamar Penitipan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/createboarding.css') }}">
@endpush

@section('content')
<div class="page boarding-page">
    <div class="cat-header">
        <div><h1>Edit {{ $service->name }}</h1></div>
    </div>

    <div class="groom-form-card boarding-form-card">
        <form method="POST" action="{{ route('kelola-grooming.update', $service) }}">
            @csrf
            @method('PUT')
            @include('kelola-grooming._form')

            <div class="groom-form-actions boarding-form-actions">
                <a href="{{ route('kelola-grooming.index') }}" class="groom-btn">Batal</a>
                <button type="submit" class="groom-btn groom-btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection