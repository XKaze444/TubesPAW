<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mirupng.png') }}?v=1">

    {{-- Pulihkan status sidebar (desktop) sebelum halaman dirender, biar tidak berkedip --}}
    <script>
        (function () {
            try {
                if (window.innerWidth > 900 && localStorage.getItem('sidebar') === 'closed') {
                    document.documentElement.classList.add('sb-collapsed');
                }
            } catch (e) {}
        })();
    </script>

    <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">

    @stack('styles')

    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

    @include('components.sidebar')
        @include('components.sidebar')
    @include('components.notification-bell')

    <main class="app-main">
        @yield('content')
    </main>

<script>
    (function () {
        var root = document.documentElement;
        var toggle = document.getElementById('sidebarToggle');
        var overlay = document.getElementById('sidebarOverlay');
        var sidebar = document.getElementById('sidebar');
        if (!toggle || !overlay || !sidebar) return;

        var mobile = window.matchMedia('(max-width: 900px)');

        function isOpen() {
            return mobile.matches
                ? root.classList.contains('sb-mobile-open')
                : !root.classList.contains('sb-collapsed');
        }

        function sync() {
            toggle.setAttribute('aria-expanded', isOpen() ? 'true' : 'false');
        }

        function setOpen(open) {
            if (mobile.matches) {
                root.classList.toggle('sb-mobile-open', open);
            } else {
                root.classList.toggle('sb-collapsed', !open);
                try { localStorage.setItem('sidebar', open ? 'open' : 'closed'); } catch (e) {}
            }
            sync();
        }

        toggle.addEventListener('click', function () { setOpen(!isOpen()); });
        overlay.addEventListener('click', function () { setOpen(false); });

        // Di HP/tablet, sidebar menutup sendiri setelah pilih menu
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (mobile.matches) setOpen(false);
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && mobile.matches) setOpen(false);
        });

        mobile.addEventListener('change', function () {
            root.classList.remove('sb-mobile-open');
            sync();
        });

        // Posisi scroll sidebar dipertahankan antar halaman
        try {
            var saved = sessionStorage.getItem('sidebarScroll');
            if (saved) sidebar.scrollTop = parseInt(saved, 10) || 0;
            sidebar.addEventListener('scroll', function () {
                sessionStorage.setItem('sidebarScroll', sidebar.scrollTop);
            }, { passive: true });
        } catch (e) {}

        sync();
    })();
</script>

    @stack('scripts')
</body>
</html>
