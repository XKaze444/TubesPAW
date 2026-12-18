@php $room = $room ?? null; @endphp

<div class="boarding-form-grid">

    <div class="groom-form-group boarding-full">
        <label for="name">Nama Kamar <span>*</span></label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $room->name ?? '') }}" required>
        @error('name') <p class="groom-form-error">{{ $message }}</p> @enderror
    </div>

    <div class="groom-form-group">
        <label for="price">Harga per Hari (Rp) <span>*</span></label>
        <input type="number" name="price" id="price" min="0" step="1000"
               value="{{ old('price', $room->price ?? '') }}" required>
        @error('price') <p class="groom-form-error">{{ $message }}</p> @enderror
    </div>

    <div class="groom-form-group">
        <label for="capacity">Kapasitas (slot)</label>
        <input type="number" name="capacity" id="capacity" min="0"
               value="{{ old('capacity', $room->capacity ?? '') }}"
               placeholder="Kosongkan = tanpa batas">
        @error('capacity') <p class="groom-form-error">{{ $message }}</p> @enderror
        <span class="boarding-field-hint">
            Sisa slot dihitung otomatis dari kapasitas dikurangi kucing yang sedang menginap.
        </span>
    </div>

    <div class="groom-form-group boarding-full">
        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="3">{{ old('description', $room->description ?? '') }}</textarea>
        @error('description') <p class="groom-form-error">{{ $message }}</p> @enderror
    </div>

    <div class="groom-form-group boarding-full">
        <label style="display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="is_active" value="1" style="width:auto;"
                   @checked(old('is_active', $room->is_active ?? true))>
            Aktif (tampil di form penitipan pengguna)
        </label>
    </div>

</div>