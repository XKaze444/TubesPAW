@extends('layouts.app')

@section('title', 'Notifikasi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/notifications.css') }}">
@endpush

@section('content')
<div class="page notif-page">

    <div class="groom-header">
        <div>
            <h1>Notifikasi</h1>
            <p>Kabar terbaru soal tiket.</p>
        </div>

        @if ($unreadCount > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="groom-btn">Tandai semua dibaca</button>
            </form>
        @endif
    </div>

    @if (session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="notice" role="alert">{{ session('error') }}</div>
    @endif

    <nav class="notif-tabs" aria-label="Filter notifikasi">
        <a href="{{ route('notifications.index') }}"
           @if ($filter === 'all') aria-current="page" @endif>Semua</a>
        <a href="{{ route('notifications.index', ['filter' => 'unread']) }}"
           @if ($filter === 'unread') aria-current="page" @endif>
            Belum dibaca @if ($unreadCount > 0) ({{ $unreadCount }}) @endif
        </a>
    </nav>

    <div class="notif-card">
        @forelse ($notifications as $n)
            @php $unread = is_null($n->read_at); @endphp

            <article class="notif-item {{ $unread ? 'is-unread' : '' }}">
                <a class="notif-link" href="{{ route('notifications.open', $n->id) }}">
                    <span class="notif-dot" aria-hidden="true"></span>
                    <span class="notif-body">
                        <strong class="notif-title">
                            {{ $n->data['title'] ?? 'Notifikasi' }}
                            @if ($unread) <span class="sr-only">(belum dibaca)</span> @endif
                        </strong>
                        <span class="notif-msg">{{ $n->data['message'] ?? '' }}</span>
                        <time class="notif-time"
                              datetime="{{ $n->created_at->toIso8601String() }}"
                              title="{{ $n->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') }} WIB">
                            {{ $n->created_at->locale('id')->diffForHumans() }}
                        </time>
                    </span>
                </a>

                @if ($unread)
                    <form class="notif-read-form" method="POST" action="{{ route('notifications.read', $n->id) }}">
                        @csrf
                        <button type="submit" class="notif-read-btn">Tandai dibaca</button>
                    </form>
                @endif
            </article>
        @empty
            <p class="notif-empty">
                {{ $filter === 'unread' ? 'Tidak ada notifikasi yang belum dibaca.' : 'Belum ada notifikasi.' }}
            </p>
        @endforelse
    </div>

    @if ($notifications->hasPages())
        <div class="notif-pager">
            @if ($notifications->previousPageUrl())
                <a href="{{ $notifications->previousPageUrl() }}">&larr; Sebelumnya</a>
            @else
                <span></span>
            @endif

            @if ($notifications->nextPageUrl())
                <a href="{{ $notifications->nextPageUrl() }}">Berikutnya &rarr;</a>
            @endif
        </div>
    @endif

</div>
@endsection