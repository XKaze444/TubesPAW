<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') | {{ config('app.name') }}</title>

    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">

    @stack('styles')

    <link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
</head>
<body>

    @include('components.navbar')

    <main>
        @yield('content')
    </main>

<script>
    (function () {
        console.log('[nav] init'); // hapus setelah kebukti jalan

        const toggle = document.getElementById('navToggle');
        const overlay = document.getElementById('navOverlay');
        const panel = document.getElementById('navPanel');

        if (!toggle || !overlay || !panel) return;

        function setOpen(open) {
            document.body.classList.toggle('nav-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            toggle.setAttribute('aria-label', open ? 'Tutup menu navigasi' : 'Buka menu navigasi');
        }

        toggle.addEventListener('click', function () {
            setOpen(!document.body.classList.contains('nav-open'));
        });

        overlay.addEventListener('click', function () { setOpen(false); });

        panel.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () { setOpen(false); });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setOpen(false);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 900) setOpen(false);
        });
    })();
</script>

    @stack('scripts')
</body>
</html>