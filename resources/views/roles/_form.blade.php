
@php
    $coreRole = isset($role) && in_array($role->name, ['admin', 'pekerja', 'pengguna'], true);
    $currentIcon = old('icon', $role->icon ?? ($icons[0] ?? null));
    $selectedPermissions = old('permission', $rolePermissions ?? []);
@endphp

{{-- Nama Role --}}
<div class="form-group">
    <label for="name">Nama Role</label>
    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $role->name ?? '') }}"
        {{ $coreRole ? 'readonly' : '' }}
        required
    >

    @if ($coreRole)
        <small>Nama role inti dikunci supaya pengecekan akses tetap berjalan.</small>
    @endif

    @error('name')
        <small class="form-error">{{ $message }}</small>
    @enderror
</div>

{{-- Deskripsi --}}
<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea
        name="description"
        id="description"
        rows="4"
    >{{ old('description', $role->description ?? '') }}</textarea>

    @error('description')
        <small class="form-error">{{ $message }}</small>
    @enderror
</div>

{{-- Icon --}}
<div class="form-group">
    <label>Icon</label>

    <div class="icon-picker">
        @forelse ($icons as $file)
            <label class="icon-option" title="{{ pathinfo($file, PATHINFO_FILENAME) }}">
                <input
                    type="radio"
                    name="icon"
                    value="{{ $file }}"
                    {{ $currentIcon === $file ? 'checked' : '' }}
                >

                <span class="icon-tile">
                    <span
                        class="u-glyph"
                        style="--icon: url('{{ asset('icons/roles/' . $file) }}')"
                    ></span>
                </span>
            </label>
        @empty
            <small>Belum ada file icon di public/icons/roles.</small>
        @endforelse
    </div>

    @error('icon')
        <small class="form-error">{{ $message }}</small>
    @enderror
</div>

{{-- Warna --}}
<div class="form-group">
    <label for="color">Warna</label>
    <input
        type="color"
        name="color"
        id="color"
        value="{{ old('color', $role->bg_color ?? '#d9f5e6') }}"
    >
    <small>Warna icon dan teks menyesuaikan otomatis.</small>

    @error('color')
        <small class="form-error">{{ $message }}</small>
    @enderror
</div>

{{-- Permission --}}
<div class="form-group permission-group">
    <label>Akses (Permission)</label>

    <div class="permission-list">
        @forelse ($permissions as $p)
            <label class="permission-option" for="permission-{{ $p->id }}">
                <input
                    type="checkbox"
                    name="permission[]"
                    id="permission-{{ $p->id }}"
                    value="{{ $p->id }}"
                    {{ in_array($p->id, $selectedPermissions) ? 'checked' : '' }}
                >

                <span>{{ $p->name }}</span>
            </label>
        @empty
            <small>Belum ada permission tersedia.</small>
        @endforelse
    </div>

    @error('permission')
        <small class="form-error">{{ $message }}</small>
    @enderror
</div>