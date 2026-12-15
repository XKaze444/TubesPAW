@extends('layouts.app')

@section('title', 'Edit Kucing')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/cat.css') }}">
@endpush

@section('content')
<div class="page cat-page">

    <div class="cat-header">
        <div>
            <h1>Edit Kucing</h1>
            <p>Perbarui informasi kucing peliharaanmu.</p>
        </div>

    </div>

    <div class="cat-form-card">
        <form method="POST" action="{{ route('pengguna.cats.update', $cat) }}" enctype="multipart/form-data">
            @method('PUT')

            @include('pengguna.cats._form')

            <div class="cat-form-actions">
                <a href="{{ route('pengguna.cats.index') }}" class="cat-btn">
                    Batal
                </a>

                <button type="submit" class="cat-btn cat-btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection