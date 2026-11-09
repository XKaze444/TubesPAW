@extends('layouts.app')

@section('title', 'To Do List')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
@endpush

@section('content')
<div class="page">
    <h1>To Do List</h1>

    @if (session('status'))
        <p class="notice" role="status">{{ session('status') }}</p>
    @endif

    <section aria-labelledby="menunggu-title">
        <div class="section-head">
            <h2 id="menunggu-title">Menunggu diambil</h2>
            <span class="count">{{ $menunggu->count() }}</span>
        </div>

        <div class="list">
            @forelse ($menunggu as $w)
                <article class="job">
                    <div>
                        <p class="ticket-title">Tiket #{{ $w->id }}, {{ $w->user->name }}</p>
                        <p class="ticket-meta">
                            Masuk {{ $w->created_at->diffForHumans() }}@if ($w->catatan), catatan: {{ $w->catatan }}@endif
                        </p>
                    </div>

                    <form method="POST" action="{{ route('todo.take', $w) }}">
                        @csrf
                        <button type="submit" class="btn">Ambil cucian</button>
                    </form>
                </article>
            @empty
                <p class="empty">Tidak ada cucian yang menunggu.</p>
            @endforelse
        </div>
    </section>

    <section aria-labelledby="dicuci-title">
        <div class="section-head">
            <h2 id="dicuci-title">Sedang dicuci</h2>
            <span class="count">{{ $dicuci->count() }}</span>
        </div>

        <div class="list">
            @forelse ($dicuci as $w)
                <article class="job">
                    <div>
                        <p class="ticket-title">Tiket #{{ $w->id }}, {{ $w->user->name }}</p>
                        <p class="ticket-meta">Dipegang {{ $w->worker?->name ?? 'pekerja' }}, mulai {{ $w->updated_at->diffForHumans() }}</p>
                    </div>
                </article>
            @empty
                <p class="empty">Belum ada cucian yang sedang dicuci.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection