
@csrf

<div class="cat-form-group">
    <label for="name">Nama Kucing <span>*</span></label>
    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name', $cat->name ?? '') }}"
        placeholder="Contoh: Mochi"
        required
    >
    @error('name')
        <small class="cat-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="cat-form-group">
    <label for="breed">Ras</label>
    <input
        type="text"
        id="breed"
        name="breed"
        value="{{ old('breed', $cat->breed ?? '') }}"
        placeholder="Contoh: Persian, Anggora, Domestic"
    >
    @error('breed')
        <small class="cat-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="cat-form-group">
    <label for="birth_date">Tanggal Lahir</label>
    <input
        type="date"
        id="birth_date"
        name="birth_date"
        value="{{ old('birth_date', isset($cat) ? $cat->birth_date?->format('Y-m-d') : '') }}"
    >
    @error('birth_date')
        <small class="cat-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="cat-form-group">
    <label for="special_notes">Catatan Khusus</label>
    <textarea
        id="special_notes"
        name="special_notes"
        rows="4"
        placeholder="Contoh: Memiliki alergi makanan tertentu, sifat pemalu, dan lainnya."
    >{{ old('special_notes', $cat->special_notes ?? '') }}</textarea>
    @error('special_notes')
        <small class="cat-form-error">{{ $message }}</small>
    @enderror
</div>
