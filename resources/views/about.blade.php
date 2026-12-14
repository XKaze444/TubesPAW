@extends('layouts.app')

@section('title', 'About Us')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/wash.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
@endpush

@section('content')
<div class="about">

    {{-- HERO --}}
    <section class="about-hero">
        <div class="about-hero-text">
            <span class="about-label">TENTANG KAMI</span>
            <h1>Rumah kedua yang aman, nyaman, dan penuh kasih untuk anabul kesayangan.</h1>
            <p>
                Sejak 2019, Miru Pet Hotel &amp; Store hadir di Jakarta Pusat untuk
                memastikan kucing kesayanganmu mendapat perawatan terbaik saat kamu
                bekerja atau bepergian.
            </p>
            <div class="about-actions">
                <a class="about-btn" href="#layanan">Lihat Layanan</a>
                <a class="about-btn about-btn-ghost"
                   href="https://wa.me/6281350007479"
                   target="_blank" rel="noopener">Hubungi Kami</a>
            </div>
        </div>

        <div class="about-hero-logo">
            <img src="{{ asset('images/mirulogo.jpg') }}" alt="Logo Miru Pet Hotel & Store">
        </div>
    </section>

    {{-- CERITA KAMI --}}
    <section class="about-story">
        <h2>Cerita Kami</h2>
        <div class="about-story-body">
            <p>
                Miru Pet Hotel &amp; Store berdiri pada <strong>Desember 2019</strong>
                oleh <strong>Bapak Wildan Andika</strong> di Apartemen Menteng Square,
                Jakarta Pusat.
            </p>
            <p>
                Meninggalkan kucing di rumah saat dinas luar kota atau mudik sering
                bikin pemiliknya cemas: soal kebersihan, pola makan, sampai risiko stres.
                Karena itu Miru dibangun bukan sekadar tempat penitipan biasa, tapi
                ruang menginap yang higienis, terpantau CCTV, dan ditangani tim yang
                paham karakter kucing.
            </p>
        </div>
    </section>

    {{-- ANGKA KEPERCAYAAN --}}
    <section class="about-stats" aria-label="Sekilas Miru">
        <div class="about-stat">
            <strong>2019</strong>
            <span>Mulai melayani</span>
        </div>
        <div class="about-stat">
            <strong>4,9 ★</strong>
            <span>Rating Google Maps</span>
        </div>
        <div class="about-stat">
            <strong>CCTV</strong>
            <span>Pantau dari ponsel</span>
        </div>
        <div class="about-stat">
            <strong>100%</strong>
            <span>Tamu melalui screening</span>
        </div>
    </section>

    {{-- KENAPA MIRU --}}
    <section>
        <h2>Kenapa Memilih Miru?</h2>
        <div class="about-grid about-grid-4">
            <article class="about-card">
                <h3>Transparan</h3>
                <p>Pantau aktivitas kucing lewat CCTV, plus update foto/video harian dari staf.</p>
            </article>
            <article class="about-card">
                <h3>Higienis &amp; Bebas Stres</h3>
                <p>Ruangan full AC dengan air purifier, kamar dibersihkan 2x sehari, ada area bermain dan cat tree house.</p>
            </article>
            <article class="about-card">
                <h3>Protokol Kesehatan</h3>
                <p>Wajib vaksin lengkap dan bebas kutu/jamur. Bila sakit, staf siap membawa ke dokter hewan.</p>
            </article>
            <article class="about-card">
                <h3>Satu Tempat</h3>
                <p>Penginapan, grooming, dan kebutuhan harian kucing ada dalam satu lokasi.</p>
            </article>
        </div>
    </section>

    {{-- LAYANAN --}}
    <section id="layanan">
        <h2>Layanan Kami</h2>
        <div class="about-grid about-grid-3">
            <article class="about-card about-card-accent">
                <h3>Cat Hotel</h3>
                <p>Pilihan Suite Room dan Suite VIP Room dengan CCTV 360°, lengkap dengan sesi playtime harian.</p>
            </article>
            <article class="about-card about-card-accent">
                <h3>Cat Grooming</h3>
                <p>Standard Grooming untuk mandi sehat, dan Medicated Grooming untuk perawatan kulit/bulu khusus.</p>
            </article>
            <article class="about-card about-card-accent">
                <h3>Pet Store</h3>
                <p>Makanan, snack, pasir, dan perlengkapan harian kucing.</p>
            </article>
        </div>
    </section>

    {{-- LOKASI --}}
    <section class="about-visit">
        <div>
            <h2>Kunjungi Kami</h2>
            <p>
                Apartemen Menteng Square, Tower B, Ruko 12,<br>
                Jl. Matraman Raya No. 30E, Kel. Kenari, Kec. Senen,<br>
                Jakarta Pusat 10310
            </p>
            <p><strong>Buka setiap hari</strong>, 09.00 – 17.00 WIB</p>
        </div>

        <div class="about-actions">
            <a class="about-btn about-btn-light"
               href="https://www.google.com/maps/search/?api=1&query=Miru+Pet+Hotel+Menteng+Square+Jakarta"
               target="_blank" rel="noopener">Buka di Google Maps</a>
            <a class="about-btn about-btn-outline"
               href="https://wa.me/6285775406165"
               target="_blank" rel="noopener">Chat WhatsApp</a>
        </div>
    </section>

</div>
@endsection