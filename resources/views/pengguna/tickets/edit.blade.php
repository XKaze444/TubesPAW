@extends('layouts.app')
@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
@endpush
@section('content')
    <h1>Edit Tiket {{ $ticket->code }}</h1>

    <form method="POST" action="{{ route('pengguna.tickets.update', $ticket) }}">
        @method('PUT')
        @include('pengguna.tickets._form')
        <button type="submit" class="groom-btn groom-btn-primary">Simpan</button>
    </form>
@endsection