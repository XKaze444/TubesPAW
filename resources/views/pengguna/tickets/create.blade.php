
@extends('layouts.app')

@section('title', 'Buat Appointment')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
@endpush

@section('content')
<div class="page">

    <div class="cat-header">
        <div>
            <h1>Buat Appointment</h1>
            <p>Isi informasi untuk melakukan pemesanan layanan petshop.</p>
        </div>
    </div>

    <div class="groom-form-card">
        <form method="POST" action="{{ route('pengguna.tickets.store') }}">
            @include('pengguna.tickets._form')

            <div class="groom-form-actions">
                <a href="{{ url('/dashboard') }}" class="groom-btn">
                    Batal
                </a>

                <button type="submit" class="groom-btn groom-btn-primary">
                    Buat Appointment
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
