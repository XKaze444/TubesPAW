@extends('layouts.app')

@section('content')
    <h1>Edit Tiket {{ $ticket->code }}</h1>

    <form method="POST" action="{{ route('pengguna.tickets.update', $ticket) }}">
        @method('PUT')
        @include('pengguna.tickets._form')
        <button type="submit">Simpan</button>
    </form>
@endsection