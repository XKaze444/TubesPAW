@php
    $selectedRole = old('role', $currentRole ?? 'pengguna');
    $editing = isset($user);
@endphp

@if (session('error'))
    <div class="notice role-error">{{ session('error') }}</div>
@endif

<div class="form-group">
    <label for="name">Nama</label>
    <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? '') }}" required>
    @error('name') <small class="form-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="email">Email</label>
    <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" required>
    @error('email') <small class="form-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="role">Role</label>
    <select name="role" id="role" required>
        @foreach ($roles as $r)
            <option value="{{ $r->name }}" {{ $selectedRole === $r->name ? 'selected' : '' }}>
                {{ ucfirst($r->name) }}
            </option>
        @endforeach
    </select>
    @error('role') <small class="form-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="password">Password</label>
    <input type="password" name="password" id="password" autocomplete="new-password" {{ $editing ? '' : 'required' }}>
    @if ($editing)
        <small>Kosongkan jika tidak ingin mengganti password.</small>
    @endif
    @error('password') <small class="form-error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="password_confirmation">Konfirmasi Password</label>
    <input type="password" name="password_confirmation" id="password_confirmation" autocomplete="new-password" {{ $editing ? '' : 'required' }}>
</div>