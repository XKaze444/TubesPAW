@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Foto Ras Kucing</h1>

    <a href="{{ route('article') }}">Kembali ke Article</a>

    <div class="row mt-4">
        @forelse ($images as $image)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img
                        src="{{ $image['url'] }}"
                        class="card-img-top"
                        alt="Cat Image"
                        style="height: 250px; object-fit: cover;"
                    >
                </div>
            </div>
        @empty
            <p>Belum ada foto untuk ras kucing ini.</p>
        @endforelse
    </div>
</div>
@endsection