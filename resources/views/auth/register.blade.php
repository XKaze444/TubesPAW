
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar | {{ config('app.name') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/mirupng.png') }}?v=1">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
<main class="login">

    <section class="brand">
        <p class="brand-name">{{ config('app.name') }}</p>
        <h1>Buat akun baru.</h1>

        <!-- Kucing mengintip di panel desktop -->
        <img src="{{ asset('images/login-hidingcat.png') }}"
     alt="Maskot kucing MiruPAW sedang mengintip"
     class="hiding-cat">
    </section>

    <section class="panel">

        <!-- Kucing untuk tampilan tablet dan mobile -->
        <img src="{{ asset('images/login-catstuff.png') }}"
     alt="Maskot kucing MiruPAW"
     class="mobile-cat">

        <form method="POST" action="{{ route('register.store') }}" novalidate>
            @csrf

            <h2>Daftar</h2>

            <div class="field">
                <label for="name">Nama</label>
                <input id="name" name="name" type="text"
                       value="{{ old('name') }}"
                       autocomplete="name" required autofocus
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <p class="error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email"
                       value="{{ old('email') }}"
                       autocomplete="email" required
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password"
                       autocomplete="new-password" required
                       aria-describedby="password-rule"
                       @error('password') aria-invalid="true" @enderror>
                <p class="hint" id="password-rule">Minimal 8 karakter.</p>
                @error('password')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Ulangi kata sandi</label>
                <input id="password_confirmation"
                       name="password_confirmation"
                       type="password"
                       autocomplete="new-password" required>
            </div>

            <button type="submit" class="submit">Daftar</button>

            <p class="switch">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk</a>
            </p>
        </form>
    </section>
</main>
</body>
</html>
