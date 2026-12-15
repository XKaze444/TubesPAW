
@csrf

<div class="cat-form-group">
    <label for="photo">Foto Kucing</label>

    @if(isset($cat) && $cat->photo_path)
        <div style="margin-bottom: 12px;">
            <img
                src="{{ asset('storage/' . $cat->photo_path) }}"
                alt="Foto {{ $cat->name }}"
                style="width: 150px; height: 150px; object-fit: cover; border-radius: 12px;"
            >
        </div>
    @endif

    <input
        type="file"
        id="photo"
        name="photo"
        accept="image/jpeg,image/png,image/webp"
    >

    <small>Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</small>

    @error('photo')
        <small class="cat-form-error">{{ $message }}</small>
    @enderror
</div>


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
    <label for="gender">Jenis Kelamin</label>
    <select id="gender" name="gender">
        <option value="">-- Pilih jenis kelamin --</option>
        <option value="Jantan" @selected(old('gender', $cat->gender ?? '') == 'Jantan')>
            Jantan
        </option>
        <option value="Betina" @selected(old('gender', $cat->gender ?? '') == 'Betina')>
            Betina
        </option>
    </select>
    @error('gender')
        <small class="cat-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="cat-form-group">
    <label for="weight">Berat Badan (kg)</label>
    <input
        type="number"
        id="weight"
        name="weight"
        step="0.01"
        min="0.01"
        max="999.99"
        value="{{ old('weight', $cat->weight ?? '') }}"
        placeholder="Contoh: 3.50"
    >
    @error('weight')
        <small class="cat-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="cat-form-group">
    <label for="birth_date">Tanggal Lahir <span>*</span></label>
    <input
        type="date"
        name="birth_date"
        id="birth_date"
        value="{{ old('birth_date', $cat->birth_date ?? '') }}"
        max="{{ date('Y-m-d') }}"
        required
    >

    @error('birth_date')
        <small class="error-message">{{ $message }}</small>
    @enderror
</div>

<div class="cat-form-group">
    <label>Usia Kucing</label>
    <input
        type="text"
        id="cat_age"
        value=""
        placeholder="Otomatis berdasarkan tanggal lahir"
        readonly
    >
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


<script>
document.addEventListener('DOMContentLoaded', function () {
    const birthDateInput = document.getElementById('birth_date');
    const ageInput = document.getElementById('cat_age');

    function calculateAge() {
        const value = birthDateInput.value;

        if (!value) {
            ageInput.value = '';
            return;
        }

        const [year, month, day] = value.split('-').map(Number);
        const today = new Date();

        let years = today.getFullYear() - year;
        let months = today.getMonth() - (month - 1);

        if (today.getDate() < day) {
            months--;
        }

        if (months < 0) {
            years--;
            months += 12;
        }

        if (years > 0) {
            ageInput.value = years + ' tahun ' + months + ' bulan';
        } else if (months > 0) {
            ageInput.value = months + ' bulan';
        } else {
            const start = new Date(year, month - 1, day);
            const end = new Date(
                today.getFullYear(),
                today.getMonth(),
                today.getDate()
            );

            const totalDays = Math.floor(
                (end - start) / (1000 * 60 * 60 * 24)
            );

            ageInput.value = totalDays + ' hari';
        }
    }

    birthDateInput.addEventListener('change', calculateAge);
    calculateAge();
});
</script>
