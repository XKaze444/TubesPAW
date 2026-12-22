<?php

/*
 | Daftar hak akses fitur per role inti, dipakai halaman Role > Show.
 | Isinya mengikuti pembatasan di routes/web.php dan Policy, jadi kalau
 | aturan route berubah, daftar ini ikut diperbarui.
 | Role buatan sendiri tidak ada di sini, hak aksesnya murni dari permission Spatie.
 */
return [
    'Umum' => [
        ['Dashboard', 'Melihat dashboard dan ringkasan tiket', ['admin', 'pekerja', 'pengguna']],
        ['Profil', 'Melihat dan mengubah profil sendiri', ['admin', 'pekerja', 'pengguna']],
        ['Article dan About Us', 'Membuka halaman informasi', ['admin', 'pekerja', 'pengguna']],
        ['Notifikasi', 'Melihat dan membaca notifikasi tiket milik sendiri', ['admin', 'pekerja', 'pengguna']],
    ],

    'Tiket pelanggan' => [
        ['Membuat tiket', 'Tiket grooming dan penitipan', ['admin', 'pengguna']],
        ['Kelola data kucing', 'Tambah, ubah, dan hapus data kucing', ['admin', 'pengguna']],
        ['Edit atau hapus tiket sendiri', 'Hanya selama tiket belum diambil pekerja', ['pengguna']],
        ['Bayar tiket', 'Pembayaran simulasi', ['admin', 'pengguna']],
        ['Riwayat tiket', 'Melihat tiket yang sudah selesai atau ditolak', ['admin', 'pengguna']],
    ],

    'Pengerjaan tiket' => [
        ['Lihat daftar To Do', 'Melihat tiket menunggu, diambil, dan dikerjakan', ['admin', 'pekerja']],
        ['Ambil tiket', 'Mengambil tiket (tiket dijemput berstatus Diambil)', ['pekerja']],
        ['Ubah status tiket', 'Dikerjakan, Selesai, atau batalkan tiket yang dipegang', ['pekerja']],
        ['Riwayat pengerjaan', 'Melihat tiket yang pernah dikerjakan sendiri', ['pekerja']],
        ['Edit atau hapus tiket siapa pun', 'Mengubah status, pekerja, dan menghapus tiket', ['admin']],
    ],

    'Administrasi' => [
        ['Manajemen role', 'Buat, ubah, hapus, dan urutkan role', ['admin']],
        ['Daftar pengguna', 'Melihat, mengubah, dan menghapus akun pengguna', ['admin']],
        ['Kelola penitipan', 'Atur harga, kapasitas, dan status kamar penitipan', ['admin']],
        ['Kelola grooming', 'Tambah, ubah, hapus, dan atur harga layanan grooming', ['admin']],
    ],
];
