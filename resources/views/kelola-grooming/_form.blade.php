@php $service = $service ?? null; @endphp

<div class="boarding-form-grid">

    <div class="groom-form-group boarding-full">
        <label for="name">Nama Layanan <span>*</span></label>
        <input type="text" name="name" id="name"
               value="{{ old('name', $service->name ?? '') }}" required>
        @error('name') <p class="groom-form-error">{{ $message }}</p> @enderror
    </div>

    <div class="groom-form-group">
        <label for="price">Harga (Rp) <span>*</span></label>
        <input type="number" name="price" id="price" min="0" step="1000"
               value="{{ old('price', $service->price ?? '') }}" required>
        @error('price') <p class="groom-form-error">{{ $message }}</p> @enderror
    </div>

    <div class="groom-form-group boarding-full">
        <label for="description">Deskripsi</label>
        <textarea name="description" id="description" rows="3">{{ old('description', $service->description ?? '') }}</textarea>
        @error('description') <p class="groom-form-error">{{ $message }}</p> @enderror
    </div>

    <div class="groom-form-group boarding-full">
        <label style="display:flex; align-items:center; gap:8px;">
            <input type="checkbox" name="is_active" value="1" style="width:auto;"
                   @checked(old('is_active', $service->is_active ?? true))>
            Aktif (tampil di form grooming pengguna)
        </label>
    </div>

</div>