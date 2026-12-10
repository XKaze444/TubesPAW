<header class="nav">
    <div class="nav-top">
        <button
            type="button"
            class="nav-toggle"
            id="navToggle"
            aria-label="Buka menu navigasi"
            aria-controls="navPanel"
            aria-expanded="false"
        >
            <span></span>
            <span></span>
            <span></span>
        </button>

        <a class="nav-brand" href="{{ route('dashboard') }}">
            TUBES
        </a>

        <a class="nav-mobile-profile" href="{{ route('profile.index') }}"
           aria-label="Profile">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                 stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="8" r="4"/>
                <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
            </svg>
        </a>
    </div>

    <div class="nav-overlay" id="navOverlay"></div>

    <div class="nav-panel" id="navPanel">
        <nav class="nav-links" aria-label="Navigasi utama">

            <a href="{{ route('dashboard') }}"
               @if (request()->routeIs('dashboard')) aria-current="page" @endif>
                Dashboard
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
                    To Do List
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

        <div class="nav-end">
            @if (auth()->user()->hasRole('pengguna'))
                <a class="nav-action"
                   href="{{ route('pengguna.cats.index') }}"
                   @if (request()->routeIs('pengguna.cats.*')) aria-current="page" @endif>
                    Kucing
                </a>
            @endif

            <a class="nav-icon" href="{{ route('profile.index') }}"
               @if (request()->routeIs('profile.*')) aria-current="page" @endif>
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     stroke-linecap="round" stroke-linejoin="round"
                     aria-hidden="true">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21c0-4.4 3.6-7 8-7s8 2.6 8 7"/>
                </svg>
                <span>Profile</span>
            </a>
        </div>
    </div>
</header>