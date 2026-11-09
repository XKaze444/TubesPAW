@extends('layouts.app')

@section('title', 'Edit Role')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page">
        <section>
            <div class="section-head">
                <h2>Edit Role: {{ $role->name }}</h2>
            </div>

            <div class="role-form-card">
                <form action="{{ route('roles.update', $role->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('roles._form')

                    <div class="form-actions">
                        <a href="{{ route('roles.index') }}" class="role-btn btn-cancel">Batal</a>
                        <button type="submit" class="role-btn btn-edit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>
@endsection