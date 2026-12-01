@extends('layouts.app')

@section('title', 'Riwayat Pekerjaan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/todo.css') }}">
@endpush

@section('content')
<div class="page todo-page">

    <div class="todo-header">
        <div>
            <h1>Riwayat Pekerjaan</h1>
            <p>Tiket yang sudah selesai kamu kerjakan.</p>
        </div>
        <a href="{{ route('todo.index') }}" class="todo-btn">Kembali ke To Do</a>
    </div>

    <section class="todo-section">
        <div class="todo-section-head">
            <h2>Selesai</h2>
            <span class="todo-count">{{ $tickets->total() }}</span>
        </div>

        <div class="todo-list">
            @forelse ($tickets as $ticket)
                <article class="todo-card">
                    <div class="todo-info">
                        <p class="todo-title">
                            {{ $ticket->code }}
                            <span>·</span>
                            {{ $ticket->user->name }}
                        </p>

                        <p class="todo-meta">
                            {{ $ticket->cat->name ?? '-' }}
                            <span>·</span>
                            {{ $ticket->service->name ?? '-' }}
                            <span>·</span>
                            Selesai {{ $ticket->completed_at?->format('d/m/Y H:i') ?? '-' }}
                        </p>

                        <div class="todo-badges">
                            <span class="todo-tag">{{ $ticket->type->name }}</span>
                            @include('todo._payment-badge', ['ticket' => $ticket])
                        </div>
                    </div>

                    <div class="todo-actions">
                        <a href="{{ route('todo.show', $ticket) }}" class="todo-btn">Detail</a>
                    </div>
                </article>
            @empty
                <div class="todo-empty">Belum ada tiket yang selesai kamu kerjakan.</div>
            @endforelse
        </div>

        @if ($tickets->hasPages())
            <div class="groom-pagination">{{ $tickets->links() }}</div>
        @endif
    </section>

</div>
@endsection