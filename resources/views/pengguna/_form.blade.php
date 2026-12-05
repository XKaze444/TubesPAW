
@php
    $selectedRole = old('role', $currentRole ?? 'pengguna');
    $editing = isset($user);
@endphp

@if (session('error'))
    <div class="notice role-error">
        {{ session('error') }}
    </div>
@endif

<div class="user-form-wrapper">

    {{-- BAGIAN 1: INFORMASI PRIBADI --}}
    <div class="user-form-section">

        <div class="user-form-section-header">
            <div class="user-form-icon">
                <svg width="22" height="22" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="8" r="4"/>
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                </svg>
            </div>

            <div>
                <h4>Informasi Pribadi</h4>
                <p>Kelola identitas dan informasi pengguna.</p>
            </div>
        </div>

        <div class="user-form-grid">

            {{-- Nama --}}
            <div class="form-group">
                <label for="name">
                    Nama Lengkap <span class="user-required">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       placeholder="Masukkan nama lengkap"
                       value="{{ old('name', $user->name ?? '') }}"
                       required>

                @error('name')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Email --}}
            <div class="form-group">
                <label for="email">
                    Alamat Email <span class="user-required">*</span>
                </label>

                <input type="email"
                       name="email"
                       id="email"
                       placeholder="contoh@email.com"
                       value="{{ old('email', $user->email ?? '') }}"
                       required>

                @error('email')
                    <small class="form-error">{{ $message }}</small>
                @enderror
            </div>

            {{-- Role: Hanya dapat diakses oleh Admin --}}
            @if (auth()->user()?->hasRole('admin'))

                <div class="form-group user-form-full">
                    <label for="role">
                        Role Pengguna <span class="user-required">*</span>
                    </label>

                    <select name="role" id="role" required>
                        @foreach ($roles as $r)
                            <option value="{{ $r->name }}"
                                @selected($selectedRole === $r->name)>
                                {{ ucfirst($r->name) }}
                            </option>
                        @endforeach
                    </select>

                    <small class="user-form-hint">
                        Role menentukan hak akses pengguna terhadap sistem.
                    </small>

                    @error('role')
                        <small class="form-error">{{ $message }}</small>
                    @enderror
                </div>

            @endif

        </div>

    </div>

    <div class="user-form-divider"></div>

    {{-- BAGIAN 2: KEAMANAN AKUN --}}
    <div class="user-form-section">

        <div class="user-form-section-header">
            <div class="user-form-icon">
                <svg width="22" height="22" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor"
                     stroke-width="1.8" stroke-linecap="round"
                     stroke-linejoin="round">
                    <rect x="3" y="11" width="18" height="11" rx="2"/>
                    <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                </svg>
            </div>

            <div>
                <h4>Keamanan Akun</h4>
                <p>Atur kata sandi untuk melindungi akun pengguna.</p>
            </div>
        </div>

        @if ($editing)
            <div class="user-password-notice">
                Kosongkan kolom password apabila tidak ingin
                mengubah password pengguna.
            </div>
        @else
            <div class="user-password-notice">
                Gunakan password minimal 8 karakter untuk
                menjaga keamanan akun pengguna.
            </div>
        @endif
            
       

        <div class="user-form-grid">

            {{-- Password --}}
            <div class="form-group">

                <label for="password">
                    {{ $editing ? 'Password Baru' : 'Password' }}

                    @unless ($editing)
                        <span class="user-required">*</span>
                    @endunless
                </label>

                <div class="user-password-wrapper">

                    <input type="password"
                           name="password"
                           id="password"
                           placeholder="Masukkan password"
                           autocomplete="new-password"
                           {{ $editing ? '' : 'required' }}>

                    <button type="button"
                            class="user-password-toggle"
                            data-target="password"
                            aria-controls="password"
                            aria-label="Tampilkan password"
                            aria-pressed="false">

                        <svg width="19" height="19"
                             viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7
                                     10 7 10 7-3.5 7-10 7
                                     -10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>

                </div>

                @error('password')
                    <small class="form-error">{{ $message }}</small>
                @enderror

            </div>

            {{-- Konfirmasi Password --}}
            <div class="form-group">

                <label for="password_confirmation">
                    Konfirmasi Password

                    @unless ($editing)
                        <span class="user-required">*</span>
                    @endunless
                </label>

                <div class="user-password-wrapper">

                    <input type="password"
                           name="password_confirmation"
                           id="password_confirmation"
                           placeholder="Ulangi password"
                           autocomplete="new-password"
                           {{ $editing ? '' : 'required' }}>

                    <button type="button"
                            class="user-password-toggle"
                            data-target="password_confirmation"
                            aria-controls="password_confirmation"
                            aria-label="Tampilkan password"
                            aria-pressed="false">

                        <svg width="19" height="19"
                             viewBox="0 0 24 24"
                             fill="none" stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M2 12s3.5-7 10-7
                                     10 7 10 7-3.5 7-10 7
                                     -10-7-10-7z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                    </button>

                </div>

                @error('password_confirmation')
                    <small class="form-error">{{ $message }}</small>
                @enderror

            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', () => {

        const toggleButtons = document.querySelectorAll(
            '.user-password-toggle'
        );

        toggleButtons.forEach(button => {

            button.addEventListener('click', () => {

                const input = document.getElementById(
                    button.dataset.target
                );

                if (!input) return;

                const isHidden = input.type === 'password';

                input.type = isHidden ? 'text' : 'password';

                button.classList.toggle('is-visible', isHidden);

                button.setAttribute(
                    'aria-label',
                    isHidden
                        ? 'Sembunyikan password'
                        : 'Tampilkan password'
                );

                button.setAttribute(
                    'aria-pressed',
                    String(isHidden)
                );

            });

        });

    });
</script>
@endpush
