@extends('layouts.app')

@section('title', 'Dashboard')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
@endpush

@use('App\Models\Wash')

@section('content')
<div class="page">
    <h1>Welcome, {{ auth()->user()->name }}!</h1>

    <section class="stats" aria-labelledby="stat-title">
        <div class="stats-head">
            <h2 id="stat-title">Statistik pencucian</h2>

            <nav class="filter" aria-label="Rentang waktu">
                @foreach ($ranges as $key => $label)
                    <a href="{{ route('dashboard', ['range' => $key]) }}"
                       @if ($range === $key) aria-current="true" @endif>{{ $label }}</a>
                @endforeach
            </nav>
        </div>

        <div class="stats-body">
            <div>
                <p class="stat-number">{{ $total }}</p>
                <p class="stat-caption">cucian, {{ strtolower($ranges[$range]) }}</p>
            </div>

            <dl class="stat-list">
                @foreach ($labels as $key => $label)
                    <div>
                        <dt>{{ $label }}</dt>
                        <dd>{{ $counts[$key] ?? 0 }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    <section aria-labelledby="tiket-title">
        <div class="section-head">
            <h2 id="tiket-title">{{ $isStaff ? 'Tiket terbaru' : 'Tiket saya' }}</h2>
        </div>

        <div class="list">
            @forelse ($tickets as $t)
                <article class="ticket">
                    <div>
                        <p class="ticket-title">Tiket #{{ $t->id }}@if ($isStaff), {{ $t->user->name }}@endif</p>
                        <p class="ticket-meta">Masuk {{ $t->created_at->format('d/m/Y H:i') }}</p>
                    </div>

                    <div>
                        @if ($t->status === Wash::DITOLAK)
                            <div class="bar-rejected"></div>
                            <p class="reason">Ditolak: {{ $t->rejection_reason }}</p>
                        @else
                            <ol class="steps" aria-label="Status tiket">
                                @foreach (Wash::steps() as $key => $label)
                                    <li @class([
                                            'done' => $t->step() >= $loop->iteration,
                                            'current' => $t->step() === $loop->iteration,
                                        ])
                                        @if ($t->step() === $loop->iteration) aria-current="step" @endif>{{ $label }}</li>
                                @endforeach
                            </ol>
                        @endif
                    </div>
                </article>
            @empty
                <p class="empty">
                    Belum ada tiket.
                    @unless ($isStaff)
                        Tekan <a href="{{ url('/wash-now') }}">Wash now</a> untuk mulai mencuci.
                    @endunless
                </p>
            @endforelse
        </div>
    </section>
</div>
@endsection