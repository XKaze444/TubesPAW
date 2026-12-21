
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
                <div class="password">
                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        required
                        @error('password') aria-invalid="true" aria-describedby="password-error" @enderror
                    >
                    <button
                        type="button"
                        class="toggle"
                        id="toggle"
                        aria-controls="password"
                        aria-pressed="false"
                    >
                        Tampilkan
                    </button>
                </div>
                @error('password')
                    <p class="error" id="password-error">{{ $message }}</p>
                @enderror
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
   const input = document.getElementById('password');
const toggle = document.getElementById('toggle');

toggle.addEventListener('click', () => {
    const hidden = input.type === 'password';

    input.type = hidden ? 'text' : 'password';
    toggle.textContent = hidden ? 'Sembunyikan' : 'Tampilkan';
    toggle.setAttribute('aria-pressed', hidden ? 'true' : 'false');
});
</script>
</body>
</html>
