<button
    type="button"
    class="sidebar-toggle"
    id="sidebarToggle"
    aria-label="Buka/tutup sidebar"
    aria-controls="sidebar"
    aria-expanded="true"
>
    <span></span>
    <span></span>
    <span></span>
</button>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<aside class="sidebar" id="sidebar" aria-label="Sidebar">
   
    <div class="sidebar-head">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">MiruPAW</a>

@php $unreadCount = auth()->user()->unreadNotifications()->count(); @endphp

<a href="{{ route('notifications.index') }}"
   class="sidebar-notification"
   aria-label="Notifikasi{{ $unreadCount ? ', ' . $unreadCount . ' belum dibaca' : '' }}">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
         stroke="currentColor" stroke-width="1.8"
         stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
        <path d="M10 21h4"/>
    </svg>

    @if ($unreadCount > 0)
        <span class="notification-badge" aria-hidden="true">{{ $unreadCount > 99 ? '99+' : $unreadCount }}</span>
    @endif
</a>
    </div>

    <nav class="sidebar-nav" aria-label="Navigasi utama">

        <a href="{{ route('dashboard') }}"
           @if (request()->routeIs('dashboard')) aria-current="page" @endif>
            Beranda
        </a>

        @if (auth()->user()->hasRole('admin'))
            <a href="{{ route('roles.index') }}"
               @if (request()->routeIs('roles.*')) aria-current="page" @endif>
                Role
            </a>

            <a href="{{ route('pengguna.index') }}"
               @if (request()->routeIs('pengguna.*')) aria-current="page" @endif>
                Daftar Pengguna
            </a>

            <a href="{{ route('laporan.index') }}"
               @if (request()->routeIs('laporan.*')) aria-current="page" @endif>
                Lihat Laporan
            </a>
        @endif

        @if (auth()->user()->hasRole('admin') || auth()->user()->hasRole('pekerja'))
            <a href="{{ route('todo.index') }}"
               @if (request()->routeIs('todo.*')) aria-current="page" @endif>
                Daftar Tiket
            </a>
        @endif

         @if (!auth()->user()->hasRole('admin'))
            <a href="{{ route('article') }}"
            @if (request()->routeIs('article')) aria-current="page" @endif>
                Article
            </a>

            <a href="{{ route('about') }}"
        @if (request()->routeIs('about')) aria-current="page" @endif>
            About Us
            </a>
        @endif

        @if (auth()->user()->hasRole('pengguna'))
            <a href="{{ route('pengguna.tickets.create') }}"
               @if (request()->routeIs('pengguna.tickets.create')) aria-current="page" @endif>
                Grooming
            </a>

            <a href="{{ route('pengguna.tickets.boarding.create') }}"
               @if (request()->routeIs('pengguna.tickets.boarding.create')) aria-current="page" @endif>
                Penitipan
            </a>

            <a href="{{ route('pengguna.tickets.index') }}"
               @if (request()->routeIs('pengguna.tickets.index', 'pengguna.tickets.show', 'pengguna.tickets.edit')) aria-current="page" @endif>
                Tiket Saya
            </a>
        @endif
    </nav>

    <div class="sidebar-foot">
        @if (auth()->user()->hasRole('pengguna'))
            <a class="sidebar-action"
               href="{{ route('pengguna.cats.index') }}"
               @if (request()->routeIs('pengguna.cats.*')) aria-current="page" @endif>
                Kucing
            </a>
        @endif

        <a class="sidebar-profile" href="{{ route('profile.index') }}"
           @if (request()->routeIs('profile.*')) aria-current="page" @endif>
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2"
                 stroke-linecap="round" stroke-linejoin="round"
                 aria-hidden="true">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
            </svg>
            <span>Profile</span>
        </a>
    </div>
</aside>
