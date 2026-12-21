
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

    <div class="password-wrapper">
        <input id="password" name="password" type="password"
               autocomplete="new-password" required
               aria-describedby="password-rule"
               @error('password') aria-invalid="true" @enderror>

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

    <p class="hint" id="password-rule">Minimal 8 karakter.</p>

<div class="password-strength">
    <div class="strength-bar">
        <div id="strength-fill"></div>
    </div>
    <p id="strength-text" aria-live="polite"></p>
</div>


    @error('password')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="field">
    <label for="password_confirmation">Ulangi kata sandi</label>

    <div class="password-wrapper">
        <input id="password_confirmation"
               name="password_confirmation"
               type="password"
               autocomplete="new-password" required>

        <button type="button" class="password-toggle"
                data-toggle-password="password_confirmation"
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
    <p id="password-match-message" class="error" aria-live="polite"></p>
</div>


            <button type="submit" class="submit">Daftar</button>

            <p class="switch">
                Sudah punya akun?
                <a href="{{ route('login') }}">Masuk</a>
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

<script>
const passwordInput = document.getElementById('password');
const confirmInput = document.getElementById('password_confirmation');
const matchMessage = document.getElementById('password-match-message');

function checkPasswordMatch() {
    if (!passwordInput.value || !confirmInput.value) {
        matchMessage.textContent = '';
        confirmInput.removeAttribute('aria-invalid');
        return;
    }

    if (passwordInput.value !== confirmInput.value) {
        matchMessage.textContent = 'Kata sandi tidak cocok.';
        confirmInput.setAttribute('aria-invalid', 'true');
    } else {
        matchMessage.textContent = 'Kata sandi cocok.';
        confirmInput.removeAttribute('aria-invalid');
    }
}

passwordInput.addEventListener('input', checkPasswordMatch);
confirmInput.addEventListener('input', checkPasswordMatch);
</script>

<script>
const passwordField = document.getElementById('password');
const strengthFill = document.getElementById('strength-fill');
const strengthText = document.getElementById('strength-text');

passwordField.addEventListener('input', function () {
    const length = this.value.length;

    if (length === 0) {
        strengthFill.style.width = '0';
        strengthText.textContent = '';
    } else if (length < 8) {
        strengthFill.style.width = '30%';
        strengthFill.style.background = '#e05252';
        strengthText.textContent = 'Password terlalu pendek';
        strengthText.style.color = '#e05252';
    } else if (length < 12) {
        strengthFill.style.width = '65%';
        strengthFill.style.background = '#e5a329';
        strengthText.textContent = 'Password cukup';
        strengthText.style.color = '#e5a329';
    } else {
        strengthFill.style.width = '100%';
        strengthFill.style.background = '#31936b';
        strengthText.textContent = 'Password lebih kuat';
        strengthText.style.color = '#31936b';
    }
});
</script>

</body>
</html>
