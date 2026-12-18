
@extends('layouts.app')

@section('title', 'Buat Tiket Penitipan')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/creategroom.css') }}">
    <link rel="stylesheet" href="{{ asset('css/createboarding.css') }}">
@endpush

@section('content')
<div class="page boarding-page">

    <div class="cat-header">
        <div>
            <h1>Buat Tiket Penitipan</h1>
            <p>Isi informasi untuk menitipkan kucingmu di petshop kami.</p>
        </div>
    </div>

    <div class="groom-form-card boarding-form-card">
<div class="ticket-hidingcat">
    <picture>
        <source
            media="(max-width: 600px)"
            srcset="{{ asset('images/dashboard-hidingcat.png') }}"
        >

        <img
            src="{{ asset('images/ticket-hidingcat.png') }}"
            alt=""
            aria-hidden="true"
        >
    </picture>
</div>
        <form method="POST" action="{{ route('pengguna.tickets.boarding.store') }}">
            @csrf

            {{-- Informasi Penitipan --}}
            <div class="boarding-form-section">


                <div class="boarding-form-grid">

                    <div class="groom-form-group boarding-full">
                        <label for="cat_id">Kucing <span>*</span></label>
                        <select name="cat_id" id="cat_id" required>
                            <option value="">Pilih kucing</option>
                            @foreach ($cats as $cat)
                                <option value="{{ $cat->id }}"
                                    @selected(old('cat_id') == $cat->id)>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('cat_id')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                        <p class="groom-form-hint">
    Belum punya data kucing?
    <a href="{{ url('/pengguna/cats/create') }}">
        Tambah Kucing di sini
    </a>
</p>
                    </div>

                    

<div class="groom-form-group boarding-full">
    <label>Jenis Kamar <span>*</span></label>

    <div class="room-picker">
        @foreach ($services as $service)
            @php $left = $service->slotsLeft(); @endphp
            <label class="room-option">
                <input type="radio" name="service_id" value="{{ $service->id }}"
                       @checked(old('service_id') == $service->id) required>
                <span class="room-card">
                    <span class="room-top">
                        <span class="room-name">{{ $service->name }}</span>
                        <span class="room-slot {{ $left === 0 ? 'is-full' : '' }}">
                            @if ($left === null) Tersedia
                            @elseif ($left === 0) Penuh hari ini
                            @else Tersisa {{ $left }} slot
                            @endif
                        </span>
                    </span>
                    <span class="room-price">
                        Rp {{ number_format($service->price, 0, ',', '.') }} / hari
                    </span>
                </span>
            </label>
        @endforeach
    </div>

    @error('service_id')
        <p class="groom-form-error">{{ $message }}</p>
    @enderror
</div>

                    <div class="groom-form-group">
                        <label for="check_in_date">Tanggal Masuk <span>*</span></label>
                        <input
                            type="date"
                            name="check_in_date"
                            id="check_in_date"
                            value="{{ old('check_in_date') }}"
                            min="{{ today()->toDateString() }}"
                            required
                        >
                        @error('check_in_date')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="groom-form-group">
                        <label for="check_out_date">Tanggal Keluar <span>*</span></label>
                        <input
                            type="date"
                            name="check_out_date"
                            id="check_out_date"
                            value="{{ old('check_out_date') }}"
                            min="{{ old('check_in_date', today()->toDateString()) }}"
                            required
                        >
                        @error('check_out_date')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Informasi Kontak --}}
            <div class="boarding-form-section">


                <div class="boarding-form-grid">

                    <div class="groom-form-group">
                        <label for="contact_name">Nama Kontak <span>*</span></label>
                        <input
                            type="text"
                            name="contact_name"
                            id="contact_name"
                            value="{{ old('contact_name', auth()->user()->name) }}"
                            placeholder="Masukkan nama kontak"
                            required
                        >
                        @error('contact_name')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="groom-form-group">
                        <label for="contact_phone">Nomor HP <span>*</span></label>
                        <input
                            type="text"
                            name="contact_phone"
                            id="contact_phone"
                            value="{{ old('contact_phone') }}"
                            placeholder="Contoh: 08xxxxxxxxxx"
                            required
                        >
                        @error('contact_phone')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="groom-form-group boarding-full">
                        <label for="pickup_method">Metode Pengantaran <span>*</span></label>
                        <select name="pickup_method" id="pickup_method" required>
                            <option value="">Pilih metode pengantaran</option>
                            @foreach (\App\Enums\PickupMethod::cases() as $method)
                                <option value="{{ $method->value }}"
                                    @selected(old('pickup_method') === $method->value)>
                                    {{ $method->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('pickup_method')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                        <span class="boarding-field-hint" id="pickup-fee-hint" hidden>
                            Penjemputan dikenai ongkir Rp {{ number_format(\App\Enums\PickupMethod::PICKUP_FEE, 0, ',', '.') }} (sekali per tiket).
                        </span>
                    </div>

                    <div class="groom-form-group boarding-full">
                        <label for="address">Alamat</label>
                        <textarea
                            name="address"
                            id="address"
                            rows="3"
                            placeholder="Isi alamat jika kucing ingin dijemput."
                        >{{ old('address') }}</textarea>
                        @error('address')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                        <span class="boarding-field-hint">
                            Wajib diisi apabila memilih metode penjemputan.
                        </span>
                    </div>

                </div>
            </div>

            {{-- Catatan Khusus --}}
            <div class="boarding-form-section">
                <div class="boarding-section-heading">
                    <h3>Catatan Khusus</h3>
                    <p>Informasikan kebutuhan khusus kucing selama penitipan.</p>
                </div>

                <div class="boarding-form-grid">

                    <div class="groom-form-group boarding-full">
                        <label for="food_notes">Catatan Makanan</label>
                        <textarea
                            name="food_notes"
                            id="food_notes"
                            rows="3"
                            placeholder="Contoh: Makan 2 kali sehari, menggunakan makanan khusus."
                        >{{ old('food_notes') }}</textarea>
                        @error('food_notes')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="groom-form-group boarding-full">
                        <label for="medication_notes">Catatan Obat</label>
                        <textarea
                            name="medication_notes"
                            id="medication_notes"
                            rows="3"
                            placeholder="Informasikan obat atau perawatan khusus jika ada."
                        >{{ old('medication_notes') }}</textarea>
                        @error('medication_notes')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="groom-form-group boarding-full">
                        <label for="notes">Catatan Lain</label>
                        <textarea
                            name="notes"
                            id="notes"
                            rows="3"
                            placeholder="Tambahkan informasi lain yang perlu diketahui petugas."
                        >{{ old('notes') }}</textarea>
                        @error('notes')
                            <p class="groom-form-error">{{ $message }}</p>
                        @enderror
                    </div>

                </div>
            </div>

            {{-- Actions --}}
            <div class="groom-form-actions boarding-form-actions">
                <a href="{{ route('pengguna.tickets.index') }}" class="groom-btn">
                    Batal
                </a>

                <button type="submit" class="groom-btn groom-btn-primary">
                    Buat Tiket Penitipan
                </button>
            </div>

        </form>
    </div>

</div>

<script>
    const pickupSelect = document.getElementById('pickup_method');
    const feeHint = document.getElementById('pickup-fee-hint');

    const toggleFeeHint = () => { feeHint.hidden = pickupSelect.value !== 'dijemput'; };

    pickupSelect.addEventListener('change', toggleFeeHint);
    toggleFeeHint();
</script>
@endsection
