
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mirupng.png') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<main class="login">
    <section class="brand">
        <p class="brand-name">{{ config('app.name') }}</p>

        <h1>Masuk untuk melanjutkan.</h1>

        <!-- Kucing yang mengintip: desktop -->
        <img
            src="{{ asset('images/login-hidingcat.png') }}"
            alt=""
            class="hiding-cat"
            aria-hidden="true"
        >
    </section>

    <section class="panel">
        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <!-- Dekorasi kucing: mobile -->
            <img
                src="{{ asset('images/login-catstuff.png') }}"
                alt=""
                class="mobile-cat"
                aria-hidden="true"
            >

            <h2>Selamat datang kembali</h2>

            @if (session('success'))
                <p role="status">{{ session('success') }}</p>
            @endif

            <div class="field">
                <label for="email">Email</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                >
                @error('email')
                    <p class="error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            

<div class="field">
    <label for="password">Kata sandi</label>

    <div class="password-wrapper">
        <input id="password" name="password" type="password"
               autocomplete="current-password" required>

        <button type="button" class="password-toggle"
                data-toggle-password="password"
                aria-label="Tampilkan kata sandi"
                aria-pressed="false">

            <svg class="eye-icon" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor"
                 stroke-width="1.8" stroke-linecap="round"
                 stroke-linejoin="round">
                <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/>
                <circle cx="12" cy="12" r="3"/>
            </svg>
        </button>
    </div>
</div>


            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="submit">Masuk</button>

            <p class="switch">
                Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
            </p>
        </form>
    </section>
</main>


<script>
document.querySelectorAll('[data-toggle-password]').forEach((button) => {
    const input = document.getElementById(button.dataset.togglePassword);

    const eye = button.querySelector('svg');

    button.addEventListener('click', () => {
        const show = input.type === 'password';

        input.type = show ? 'text' : 'password';

        button.setAttribute(
            'aria-label',
            show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
        );

        button.setAttribute('aria-pressed', String(show));

        eye.innerHTML = show
            ? '<path d="M3 3l18 18"/><path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.5 10.5 0 0 1 12 5c6.4 0 10 7 10 7a15 15 0 0 1-4 4.8"/><path d="M6.2 6.2C3.5 8.1 2 12 2 12s3.6 7 10 7a10 10 0 0 0 4-.8"/>'
            : '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/>';
    });
});
</script>

</body>
</html>
