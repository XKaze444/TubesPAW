
@csrf

<div class="groom-form-group">
    <label for="cat_id">Kucing <span>*</span></label>

    <select name="cat_id" id="cat_id" required>
        <option value="">-- Pilih kucing --</option>

        @foreach ($cats as $cat)
            <option value="{{ $cat->id }}"
                @selected(old('cat_id', $ticket->cat_id ?? '') == $cat->id)>
                {{ $cat->name }}
            </option>
        @endforeach

      
    </select>

@error('cat_id')
    <small class="groom-form-error">{{ $message }}</small>
@enderror

<p class="groom-form-hint">
    Belum punya data kucing?
    <a href="{{ url('/pengguna/cats/create') }}">
        Tambah Kucing di sini
    </a>
</p>

<div class="groom-form-group">
    <label for="service_id">Layanan <span>*</span></label>

    <select name="service_id" id="service_id" required>
        <option value="">-- Pilih layanan --</option>

        @foreach ($services as $service)
            <option value="{{ $service->id }}"
                @selected(old('service_id', $ticket->service_id ?? '') == $service->id)>
                {{ $service->name }} (Rp {{ number_format($service->price, 0, ',', '.') }})
            </option>
        @endforeach
    </select>

    @error('service_id')
        <small class="groom-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="groom-form-group">
    <label for="contact_name">Nama Kontak <span>*</span></label>

    <input
        type="text"
        id="contact_name"
        name="contact_name"
        value="{{ old('contact_name', $ticket->contact_name ?? auth()->user()->name) }}"
        placeholder="Nama pemilik kucing"
        required
    >

    @error('contact_name')
        <small class="groom-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="groom-form-group">
    <label for="contact_phone">No. Telepon <span>*</span></label>

    <input
        type="text"
        id="contact_phone"
        name="contact_phone"
        value="{{ old('contact_phone', $ticket->contact_phone ?? '') }}"
        placeholder="Contoh: 081234567890"
        required
    >

    @error('contact_phone')
        <small class="groom-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="groom-form-group">
    <label for="pickup_method">Metode <span>*</span></label>

    <select name="pickup_method" id="pickup_method" required>
        <option value="antar_sendiri"
            @selected(old('pickup_method', isset($ticket) ? $ticket->pickup_method->value : '') === 'antar_sendiri')>
            Antar sendiri ke petshop
        </option>

        <option value="dijemput"
            @selected(old('pickup_method', isset($ticket) ? $ticket->pickup_method->value : '') === 'dijemput')>
            Dijemput staff
        </option>
    </select>

    @error('pickup_method')
        <small class="groom-form-error">{{ $message }}</small>
    @enderror

    <p class="groom-form-hint" id="pickup-fee-hint" hidden>
        Penjemputan dikenai ongkir Rp {{ number_format(\App\Enums\PickupMethod::PICKUP_FEE, 0, ',', '.') }}.
    </p>
</div>

<div class="groom-form-group" id="groom-address-wrap">
    <label for="address">Alamat <span id="address-required"></span></label>

    <textarea
        name="address"
        id="address"
        rows="3"
        placeholder="Masukkan alamat penjemputan"
    >{{ old('address', $ticket->address ?? '') }}</textarea>

    @error('address')
        <small class="groom-form-error">{{ $message }}</small>
    @enderror
</div>

<div class="groom-form-group">
    <label for="notes">Catatan</label>

    <textarea
        name="notes"
        id="notes"
        rows="3"
        placeholder="Catatan tambahan untuk petugas (opsional)"
    >{{ old('notes', $ticket->notes ?? '') }}</textarea>

    @error('notes')
        <small class="groom-form-error">{{ $message }}</small>
    @enderror
</div>

<script>
    const method = document.getElementById('pickup_method');
    const wrap = document.getElementById('groom-address-wrap');
    const address = document.getElementById('address');
    const requiredLabel = document.getElementById('address-required');

    const toggleAddress = () => {
        const isPickup = method.value === 'dijemput';

        wrap.style.display = isPickup ? 'flex' : 'none';
        address.required = isPickup;
        requiredLabel.textContent = isPickup ? '*' : '';
        document.getElementById('pickup-fee-hint').hidden = !isPickup;
    };

    method.addEventListener('change', toggleAddress);
    toggleAddress();
</script>
