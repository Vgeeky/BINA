<?php

/*
|--------------------------------------------------------------------------
| Konfigurasi Aplikasi BK Terpadu
|--------------------------------------------------------------------------
| Daftar pilihan di bawah mengacu pada Panduan Operasional Penyelenggaraan
| Bimbingan dan Konseling SMP (Kemdikbud, 2016). Ubah di sini jika sekolah
| memakai istilah lain; tidak perlu mengubah kode.
*/

return [

    'school_name' => env('SCHOOL_NAME', 'SMPN 27 Bandung'),

    // Bidang layanan (Panduan BK SMP, Bab III.B.1.g)
    'bidang' => [
        'pribadi' => 'Pribadi',
        'sosial'  => 'Sosial',
        'belajar' => 'Belajar',
        'karir'   => 'Karir',
    ],

    // Jenis layanan langsung (Panduan BK SMP, Bab IV.B)
    'layanan' => [
        'konseling_individual' => 'Konseling Individual',
        'konseling_kelompok'   => 'Konseling Kelompok',
        'bimbingan_kelompok'   => 'Bimbingan Kelompok',
        'bimbingan_klasikal'   => 'Bimbingan Klasikal',
        'konsultasi'           => 'Konsultasi',
        'kolaborasi'           => 'Kolaborasi',
        'alih_tangan_kasus'    => 'Alih Tangan Kasus (Referal)',
        'kunjungan_rumah'      => 'Kunjungan Rumah',
        'advokasi'             => 'Advokasi',
        'konferensi_kasus'     => 'Konferensi Kasus',
    ],

    'status_jurnal' => [
        'proses'  => 'Dalam Proses',
        'selesai' => 'Selesai',
        'rujuk'   => 'Dirujuk / Alih Tangan',
    ],

    'status_siswa' => [
        'aktif'  => 'Aktif',
        'lulus'  => 'Lulus',
        'pindah' => 'Pindah',
        'keluar' => 'Keluar',
    ],

    'hubungan_keluarga' => [
        'ayah' => 'Ayah',
        'ibu'  => 'Ibu',
        'wali' => 'Wali',
    ],

    'agama' => ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'],

    'golongan_darah' => ['A', 'B', 'AB', 'O'],

    'kelas' => ['VII', 'VIII', 'IX'],
];
