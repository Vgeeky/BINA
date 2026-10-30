<?php

/*
|--------------------------------------------------------------------------
| Buku Himpunan Data Pribadi Siswa SMP — Kegiatan Bimbingan dan Konseling
|--------------------------------------------------------------------------
| Struktur di bawah disusun dari foto buku fisik SMPN 27 Bandung (hlm. 1-17).
| Ubah label/baris di sini bila format buku sekolah berubah; tidak perlu
| mengubah kode. Jangan mengubah KEY (nama indeks) bagian yang sudah berisi
| data, karena key dipakai sebagai kunci penyimpanan.
|
| Tipe bagian:
|   grid   : baris x kolom pilihan (radio) atau isian teks. 'per_kelas' membuat
|            kolom VII/VIII/IX. 'note' menambah kolom keterangan.
|   table  : baris isian dengan beberapa kolom. 'rows' = daftar label tetap
|            (atau angka), 'custom_rows' = jumlah baris berlabel isian bebas.
|   fields : daftar isian tunggal (text/textarea/date/radio/number).
|   lines  : beberapa kelompok baris isian bebas (mis. prestasi).
|
| Seluruh bagian ini BERSIFAT INTERNAL guru BK dan tidak tampil di portal
| orang tua.
*/

$kelas = ['VII' => 'Kelas VII', 'VIII' => 'Kelas VIII', 'IX' => 'Kelas IX'];

$yKkT = ['Y' => 'Y', 'KK' => 'KK', 'T' => 'T'];
$bsbck = ['BS' => 'BS', 'B' => 'B', 'C' => 'C', 'K' => 'K'];
$bsbskks = ['BS' => 'BS', 'B' => 'B', 'S' => 'S', 'K' => 'K', 'KS' => 'KS'];
$rsTs = ['RS' => 'RS', 'R' => 'R', 'S' => 'S', 'T' => 'T', 'TS' => 'TS'];
$mTm = ['M' => 'M', 'TM' => 'TM'];
$tanggalTtd = [
    'kota' => ['label' => 'Kota', 'type' => 'text'],
    'tanggal' => ['label' => 'Tanggal', 'type' => 'date'],
    'nama_konselor' => ['label' => 'Nama Guru BK / Konselor', 'type' => 'text'],
    'nip' => ['label' => 'NIP', 'type' => 'text'],
];

return [

    'kelas' => $kelas,

    'bab' => [
        'pribadi' => 'Data Bimbingan Pribadi',
        'sosial' => 'Data Bimbingan Sosial',
        'belajar' => 'Data Bimbingan Belajar',
        'karir' => 'Data Bimbingan Karir',
        'peminatan' => 'Rekomendasi Peminatan',
        'administrasi' => 'Mutasi & Tanda Tangan',
    ],

    // Pilihan isian identitas (hlm. 1-2)
    'tinggal_dengan' => [
        'Ayah dan Ibu kandung', 'Ayah kandung saja', 'Ibu kandung saja',
        'Ayah kandung dan Ibu tiri', 'Ayah tiri dan Ibu kandung', 'Wali',
        'Numpang di keluarga lain', 'Menyewa kamar/kost', 'Panti Asuhan',
    ],
    'status_rumah' => ['Pribadi', 'Rumah Dinas', 'Kontrak', 'Menumpang'],
    'pendidikan' => ['SD', 'SMP', 'SMA', 'SMK', 'S1', 'S2', 'S3'],

    'sections' => [

        // ------------------------------------------------------------ PRIBADI
        'kesehatan' => [
            'bab' => 'pribadi', 'title' => 'III. Keadaan Jasmani dan Kesehatan', 'type' => 'table',
            'rows' => 3,
            'columns' => [
                'kelainan' => ['label' => 'Catatan Khusus Kelainan Jasmani'],
                'penyakit' => ['label' => 'Penyakit Berat yang Pernah Diderita'],
                'lamanya' => ['label' => 'Lamanya'],
                'tahun' => ['label' => 'Tahun / Keterangan'],
            ],
        ],
        'psikis' => [
            'bab' => 'pribadi', 'title' => 'IV. Keadaan Psikis Siswa (Berdasarkan Hasil Pengamatan)', 'type' => 'grid',
            'per_kelas' => ['options' => $yKkT],
            'legend' => 'Y = Ya, KK = kadang-kadang, T = Tidak',
            'rows' => [
                'Sulit berkonsentrasi', 'Mudah terpengaruh orang lain', 'Mudah marah', 'Mudah lelah',
                'Suka mengantuk', 'Suka melamun', 'Suka menyendiri', 'Suka menangis',
                'Suka melawan', 'Suka mengganggu teman',
            ],
        ],
        'riwayat_pendidikan' => [
            'bab' => 'pribadi', 'title' => 'V. Riwayat Pendidikan', 'type' => 'fields',
            'fields' => [
                'tk_nama' => ['label' => 'TK — Nama TK', 'type' => 'text'],
                'tk_lama' => ['label' => 'TK — Lama belajar (tahun)', 'type' => 'text'],
                'sd_nama' => ['label' => 'SD/MI — Nama SD/MI', 'type' => 'text'],
                'sd_lama' => ['label' => 'SD/MI — Lama belajar (tahun)', 'type' => 'text'],
                'sd_tidak_naik' => ['label' => 'SD/MI — Pernah tidak naik di kelas', 'type' => 'text'],
                'smp_masuk' => ['label' => 'SMP — Masuk SMP ini mulai tanggal', 'type' => 'date'],
                'smp_kelas' => ['label' => 'SMP — Di kelas', 'type' => 'text'],
                'smp_pindahan' => ['label' => 'SMP — Pindahan dari SMP', 'type' => 'text'],
            ],
        ],

        // ------------------------------------------------------------- SOSIAL
        'etika' => [
            'bab' => 'sosial', 'title' => 'I. Etika / Tatakrama di Sekolah', 'type' => 'grid',
            'per_kelas' => ['options' => $bsbck],
            'legend' => 'BS = Baik Sekali, B = Baik, C = Cukup, K = Kurang',
            'rows' => [
                'Ketaatan beribadah', 'Sikap dalam mengikuti pelajaran di kelas', 'Kedisiplinan',
                'Sikap dan cara berbicara', 'Sikap bergaul dengan teman',
                'Sikap dalam mematuhi tata tertib di sekolah', 'Cara berpakaian',
                'Sikap kepada Guru / Karyawan', 'Sopan santun',
            ],
        ],
        'ekonomi' => [
            'bab' => 'sosial', 'title' => 'II. Keadaan Ekonomi Keluarga', 'type' => 'grid',
            'groups' => ['penilaian' => ['label' => 'Keadaan Ekonomi', 'options' => ['BS' => 'BS', 'B' => 'B', 'C' => 'C', 'K' => 'K', 'KS' => 'KS']]],
            'legend' => 'BS = Baik Sekali, B = Baik, C = Cukup, K = Kurang, KS = Kurang Sekali',
            'rows' => [['key' => 'VII', 'label' => 'Kelas VII'], ['key' => 'VIII', 'label' => 'Kelas VIII'], ['key' => 'IX', 'label' => 'Kelas IX']],
        ],

        // ------------------------------------------------------------ BELAJAR
        'prestasi_istimewa' => [
            'bab' => 'belajar', 'title' => 'I. Prestasi Istimewa yang Pernah Diraih Siswa', 'type' => 'lines',
            'items' => [
                'tk' => ['label' => 'TK', 'n' => 3],
                'sd_akademis' => ['label' => 'SD/MI — Akademis', 'n' => 4],
                'sd_non' => ['label' => 'SD/MI — Non Akademis', 'n' => 4],
                'smp_akademis' => ['label' => 'SMP/MTs — Akademis', 'n' => 4],
                'smp_non' => ['label' => 'SMP/MTs — Non Akademis', 'n' => 4],
            ],
        ],
        'situasi_belajar' => [
            'bab' => 'belajar', 'title' => 'II. Situasi Belajar di Rumah', 'type' => 'grid',
            'groups' => ['nilai' => ['label' => 'Penilaian', 'options' => $bsbskks]],
            'note' => true,
            'legend' => 'BS = Baik Sekali, B = Baik, S = Sedang, K = Kurang, KS = Kurang Sekali',
            'rows' => [
                'Situasi rumah', 'Kesehatan keluarga umumnya', 'Fasilitas belajar', 'Perhatian Orang tua',
                'Interaksi antar anggota keluarga', 'Sikap Orang tua terhadap sekolah',
                'Status sosial dalam masyarakat', 'Keadaan ekonomi keluarga',
            ],
        ],
        'kebiasaan_belajar' => [
            'bab' => 'belajar', 'title' => 'III. Kebiasaan Belajar Siswa', 'type' => 'grid',
            'per_kelas' => ['options' => $yKkT],
            'legend' => 'Y = Ya, K = Kadang-kadang, T = Tidak',
            'rows' => [
                'Belajar mandiri', 'Belajar kelompok', 'Belajar dibantu Orang Tua', 'Belajar dibantu saudara',
                'Inisiatif, kreatif belajar di kelas', 'Belajar di perpustakaan', 'Belajar melalui media',
                'Belajar di bimbel', 'Belajar privat',
            ],
        ],
        'minat_hobi' => [
            'bab' => 'belajar', 'title' => 'IV. Pengembangan Bakat, Minat, dan Hobby', 'type' => 'grid',
            'per_kelas' => ['input' => 'text'],
            'rows' => [
                'Pelajaran yang paling disukai', 'Nama club yang diikuti', 'Cabang olah raga yang diikuti',
                'Kesenian yang diikuti', 'Lomba yang diikuti', 'Organisasi luar sekolah yang diikuti',
                'Hobby yang disukai', 'Kegiatan dalam liburan', 'SLTA yang diikuti',
                'Jurusan yang diinginkan di PT', 'Pekerjaan yang dicita-citakan',
            ],
            'custom_rows' => 1,
        ],
        'organisasi' => [
            'bab' => 'belajar', 'title' => 'V. Aktivitas dalam Organisasi Sekolah', 'type' => 'grid',
            'groups' => ['jabatan' => ['label' => 'Sebagai', 'options' => ['Ketua' => 'Ketua', 'Sekretaris' => 'Sekretaris', 'Bendahara' => 'Bendahara', 'Anggota' => 'Anggota']]],
            'rows' => [
                'Organisasi Siswa Intra Sekolah (OSIS) / MPK',
                ['key' => 'remaja_masjid', 'label' => 'Organisasi keagamaan: Ikatan Remaja Masjid'],
                'Kepramukaan', 'PMR', 'Paskibra / Pasukan Kibar Bendera',
            ],
            'custom_rows' => 2,
            'custom_hint' => 'Nama organisasi (mis. organisasi keagamaan lain / lain-lain)',
        ],
        'psikotes_umum' => [
            'bab' => 'belajar', 'title' => 'VI. Hasil Tes Psikologis — Deskripsi Hasil Pemeriksaan', 'type' => 'fields',
            'note' => 'Diisi jika sekolah menyelenggarakan psikotes bagi siswanya; jika tidak, biarkan kosong.',
            'fields' => [
                'intelegensi' => ['label' => 'Kemampuan umum (Inteligensi)', 'type' => 'radio', 'options' => [
                    'sangat_cerdas' => 'Sangat cerdas', 'cerdas' => 'Cerdas', 'di_atas_rata' => 'Di atas rata-rata',
                    'rata' => 'Rata-rata', 'di_bawah_rata' => 'Di bawah rata-rata',
                ]],
                'tafsiran_sma' => ['label' => 'Tafsiran kelanjutan studi setelah SMP — Sekolah Menengah Atas', 'type' => 'text'],
                'tafsiran_smk' => ['label' => 'Tafsiran kelanjutan studi setelah SMP — Sekolah Menengah Kejuruan', 'type' => 'text'],
            ],
        ],
        'psikotes_profil' => [
            'bab' => 'belajar', 'title' => 'VI. Hasil Tes Psikologis — Profil', 'type' => 'grid',
            'groups' => ['kualifikasi' => ['label' => 'Kualifikasi', 'options' => $rsTs]],
            'legend' => 'RS = Rendah Sekali, R = Rendah, S = Sedang, T = Tinggi, TS = Tinggi Sekali',
            'rows' => [
                ['heading' => 'Bakat'],
                'Kemampuan realitas', 'Kemampuan bahasa', 'Fleksibilitas berfikir', 'Kemampuan abstraksi', 'Daya ingat',
                'Kemampuan hitung teoritis', 'Kemampuan hitung praktis', 'Kemampuan analisis dan sintesis', 'Kemampuan tiga dimensi',
                ['heading' => 'Kepribadian'],
                'Kesungguhan belajar', 'Patuh terhadap perintah', 'Keteraturan kerja', 'Senang menonjolkan diri',
                'Kemandirian', 'Kerjasama', 'Senang memperhatikan orang', 'Ketekunan kerja', 'Heteroseksual',
                'Agresifitas', 'Kemantapan pribadi',
            ],
        ],

        // -------------------------------------------------------------- KARIR
        'pengembangan_diri' => [
            'bab' => 'karir', 'title' => 'I. Pengembangan Diri', 'type' => 'grid',
            'groups' => [
                'sikap' => ['label' => 'Sikap', 'options' => ['senang' => 'Senang', 'kurang_senang' => 'Kurang Senang', 'tidak_senang' => 'Tidak Senang']],
                'prestasi' => ['label' => 'Prestasi', 'options' => ['baik' => 'Baik', 'cukup' => 'Cukup', 'kurang' => 'Kurang']],
                'fasilitas' => ['label' => 'Fasilitas / Kesempatan, alat-alat, biaya, dll', 'options' => ['memadai' => 'Memadai', 'kurang' => 'Kurang', 'tidak_memadai' => 'Tidak memadai', 'tidak_ada' => 'Tidak ada']],
            ],
            'rows' => [
                ['heading' => 'Bidang Akademis'],
                'Membuat karya tulis', 'Mengarang', 'Mengadakan penelitian', 'Mendengar berita', 'Berdiskusi',
                ['sub' => 'Membaca buku:'],
                ['key' => 'baca_sosial', 'label' => 'Sosial', 'indent' => true],
                ['key' => 'baca_ekonomi', 'label' => 'Ekonomi', 'indent' => true],
                ['key' => 'baca_teknik', 'label' => 'Teknik', 'indent' => true],
                ['key' => 'baca_biologi', 'label' => 'Biologi', 'indent' => true],
                ['key' => 'baca_fisika', 'label' => 'Fisika', 'indent' => true],
                ['key' => 'baca_kesehatan', 'label' => 'Kesehatan', 'indent' => true],
                ['key' => 'baca_sastra', 'label' => 'Sastra dll', 'indent' => true],
                'Mengumpulkan data/Portofolio', 'Mengikuti bimbingan belajar',
                ['heading' => 'Non Akademis'],
                'Melukis', 'Menari', 'Memasak', 'Menjahit', 'Menyanyi', 'Memainkan Alat Musik', 'Modelling', 'Olah Raga',
                'Kerajinan Tangan', 'Berorganisasi', 'Mendaki Gunung', 'Bercocok Tanam', 'Berdagang', 'Nonton film',
                'Mempelajari Bhs. Asing', 'Bongkar pasang mesin',
                ['heading' => 'Keagamaan'],
                'Mengurus tempat ibadah', 'Mengikuti pengajian', 'Ceramah keagamaan',
            ],
            'custom_rows' => 3,
            'custom_hint' => 'Kegiatan keagamaan lain',
        ],
        'pertimbangan_lanjut' => [
            'bab' => 'karir', 'title' => 'II. Pertimbangan Melanjutkan Pendidikan', 'type' => 'grid',
            'groups' => [
                'fisik' => ['label' => 'Fisik', 'options' => $mTm],
                'ekonomi' => ['label' => 'Ekonomi', 'options' => $mTm],
                'sarana' => ['label' => 'Sarana Belajar', 'options' => $mTm],
                'kemampuan' => ['label' => 'Kemampuan', 'options' => $mTm],
                'bakat' => ['label' => 'Bakat', 'options' => $mTm],
                'dukungan' => ['label' => 'Dukungan Orangtua', 'options' => $mTm],
                'kesimpulan' => ['label' => 'Kesimpulan', 'options' => $mTm],
            ],
            'legend' => 'M = Memungkinkan, TM = Tidak Memungkinkan',
            'rows' => [['key' => 'sma', 'label' => 'SMA'], ['key' => 'ma', 'label' => 'MA'], ['key' => 'smk', 'label' => 'SMK']],
        ],
        'rekomendasi_guru' => [
            'bab' => 'karir', 'title' => 'Rekomendasi Guru Pembimbing untuk Pengembangan Potensi Siswa', 'type' => 'fields',
            'fields' => ['rekomendasi' => ['label' => 'Rekomendasi', 'type' => 'textarea']] + $tanggalTtd,
        ],

        // ---------------------------------------------------------- PEMINATAN
        'prestasi_akademik' => [
            'bab' => 'peminatan', 'title' => 'A. Prestasi Akademik yang Menonjol', 'type' => 'table',
            'rows' => ['Kelas VII — 1', 'Kelas VII — 2', 'Kelas VIII — 1', 'Kelas VIII — 2', 'Kelas IX — 1', 'Kelas IX — 2'],
            'columns' => ['mapel' => ['label' => 'Mata Pelajaran Terbaik'], 'nilai' => ['label' => 'Nilai']],
        ],
        'prestasi_non_akademik' => [
            'bab' => 'peminatan', 'title' => 'B. Prestasi Non Akademik yang Menonjol', 'type' => 'table',
            'rows' => ['Keolahragaan', 'Kesenian', 'Keorganisasian', 'Kesehatan', 'Keilmuan', 'Keagamaan'],
            'custom_rows' => 1,
            'columns' => ['kategori' => ['label' => 'Kategori Prestasi / Jenis'], 'nilai' => ['label' => 'Nilai']],
        ],
        'bakat_menonjol' => [
            'bab' => 'peminatan', 'title' => 'C. Bakat yang Menonjol', 'type' => 'table',
            'rows' => 3,
            'columns' => ['aspek' => ['label' => 'Aspek Bakat'], 'kualifikasi' => ['label' => 'Kualifikasi']],
        ],
        'harapan_ortu' => [
            'bab' => 'peminatan', 'title' => 'D. Harapan Orang Tua', 'type' => 'fields',
            'fields' => ['harapan' => ['label' => 'Harapan orang tua', 'type' => 'textarea']],
        ],
        'bidang_minat' => [
            'bab' => 'peminatan', 'title' => 'E. Bidang yang Diminati Peserta Didik (Minat)', 'type' => 'table',
            'rows' => 3,
            'legend' => 'T = Tinggi, S = Sedang, R = Rendah',
            'columns' => [
                'bidang' => ['label' => 'Bidang Peminatan'],
                'persen' => ['label' => '%', 'type' => 'number', 'min' => 0, 'max' => 100],
                'kualifikasi' => ['label' => 'Kualifikasi', 'type' => 'select', 'options' => ['T' => 'T', 'S' => 'S', 'R' => 'R']],
            ],
        ],
        'kesimpulan_minat' => [
            'bab' => 'peminatan', 'title' => 'F. Kesimpulan — siswa ini cenderung meminati', 'type' => 'fields',
            'fields' => [
                'minat_1' => ['label' => '1.', 'type' => 'text'],
                'minat_2' => ['label' => '2.', 'type' => 'text'],
                'minat_3' => ['label' => '3.', 'type' => 'text'],
            ],
        ],
        'rekomendasi_sekolah' => [
            'bab' => 'peminatan', 'title' => 'G. Rekomendasi', 'type' => 'grid',
            'groups' => ['jawaban' => ['label' => 'Rekomendasi', 'options' => ['Ya' => 'YA', 'Tidak' => 'TIDAK']]],
            'rows' => [['key' => 'sma', 'label' => 'SMA'], ['key' => 'ma', 'label' => 'MA'], ['key' => 'smk', 'label' => 'SMK/MAK']],
        ],
        'peminatan_ttd' => [
            'bab' => 'peminatan', 'title' => 'Pengesahan Rekomendasi Peminatan', 'type' => 'fields',
            'fields' => $tanggalTtd,
        ],

        // ------------------------------------------------------- ADMINISTRASI
        'mutasi' => [
            'bab' => 'administrasi', 'title' => 'Mutasi Sekolah', 'type' => 'table',
            'rows' => 3,
            'columns' => [
                'tanggal' => ['label' => 'Tanggal/Bulan/Tahun', 'type' => 'date'],
                'pindah_ke' => ['label' => 'Pindah ke (Nama dan Alamat Sekolah)'],
                'kelas' => ['label' => 'Kelas'],
                'alasan' => ['label' => 'Alasan Kepindahan'],
                'kepala_sekolah' => ['label' => 'Nama & NIP Kepala Sekolah (cap dan tanda tangan manual)'],
            ],
        ],
        'ttd_wali' => [
            'bab' => 'administrasi', 'title' => 'Tanda Tangan Konselor dan Wali Kelas', 'type' => 'table',
            'rows' => ['Kelas VII', 'Kelas VIII', 'Kelas IX'],
            'columns' => [
                'wali_kelas' => ['label' => 'Nama Wali Kelas'],
                'konselor' => ['label' => 'Nama Pembimbing / Konselor'],
                'nip' => ['label' => 'NIP'],
                'tanggal' => ['label' => 'Tanggal', 'type' => 'date'],
            ],
        ],
        'tamat' => [
            'bab' => 'administrasi', 'title' => 'Tamat Belajar dan Mendapatkan Ijazah', 'type' => 'fields',
            'fields' => [
                'tahun_ijazah' => ['label' => 'Tamat belajar dan mendapatkan ijazah tahun', 'type' => 'text'],
                'kota' => ['label' => 'Kota', 'type' => 'text'],
                'tanggal' => ['label' => 'Tanggal', 'type' => 'date'],
                'kepala_sekolah' => ['label' => 'Nama Kepala SMP', 'type' => 'text'],
                'nip_kepsek' => ['label' => 'NIP Kepala SMP', 'type' => 'text'],
            ],
        ],
    ],
];
