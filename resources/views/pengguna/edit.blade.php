@extends('layouts.app')

@section('title', 'Edit Pengguna')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pengguna.css') }}">
@endpush

@section('content')
<main>
    <div class="page">
        <section>
            <div class="section-head">
                <h2>Edit Pengguna: {{ $user->name }}</h2>
            </div>

            <div class="role-form-card">
                <form action="{{ route('pengguna.update', $user->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @include('pengguna._form')

                    <div class="form-actions">
                        <a href="{{ route('pengguna.index') }}" class="role-btn btn-cancel">Batal</a>
                        <button type="submit" class="role-btn btn-edit">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</main>
@endsection
@push('scripts')
    <script src="{{ asset('js/role-select.js') }}"></script>
@endpush