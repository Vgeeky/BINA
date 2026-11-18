<?php

/*
|--------------------------------------------------------------------------
| Instrumen Asesmen Siswa (disusun mengikuti 4 asesmen Aku Pintar)
|--------------------------------------------------------------------------
| Area Potensi Cakap, Dinamika Interaksi, Gaya Serap Belajar, Peta Arah Minat.
| BUKAN tes psikologi baku; tidak ada jawaban benar/salah. Hasil dipakai sebagai
| bahan percakapan dengan guru BK.
|
| CATATAN: kunci penilaian resmi Aku Pintar tidak terlihat di tangkapan layar.
| Pengelompokan butir ke dimensi di bawah memakai konsep baku (Gardner, DISC,
| VAK, Holland/RIASEC). Silakan ubah di sini bila sekolah punya kunci sendiri.
|
| tipe 'skala'   : tiap butir [kode_dimensi, teks], dijawab 1..N pada 'skala'.
| tipe 'pilihan' : tiap butir [pertanyaan, [opsi_1, opsi_2, opsi_3]], opsi ke-n = dimensi ke-n.
| tipe 'pk'      : tiap butir = 4 kata [kata, kode_dimensi]; siswa memilih 1 paling
|                  sesuai (P) dan 1 paling tidak sesuai (K).
*/

$skalaSetuju = [1 => 'Sangat tidak sesuai', 2 => 'Kurang sesuai', 3 => 'Sesuai', 4 => 'Sangat sesuai'];
$skalaSuka   = [1 => 'Sangat tidak suka', 2 => 'Tidak suka', 3 => 'Ragu-ragu / netral', 4 => 'Suka', 5 => 'Sangat suka'];

return [

    'potensi' => [
        'judul' => 'Area Potensi Cakap',
        'sub' => 'Kecenderungan 8 kecerdasan (kecerdasan majemuk)',
        'tipe' => 'skala',
        'ikon' => 'fa-puzzle-piece',
        'warna' => 'success',
        'petunjuk' => 'Seberapa sesuai pernyataan berikut dengan dirimu? Tidak ada jawaban benar atau salah.',
        'skala' => $skalaSetuju,
        'awalan' => '',
        'dimensi' => [
            'LIN' => ['nama' => 'Linguistik', 'uraian' => 'Peka terhadap kata dan bahasa; mudah belajar lewat membaca, menulis, dan bercerita.', 'contoh' => 'Penulis, jurnalis, guru bahasa, penyiar'],
            'LOG' => ['nama' => 'Logis-Matematis', 'uraian' => 'Mudah bernalar, menghitung, dan mencari pola atau sebab-akibat.', 'contoh' => 'Ilmuwan, insinyur, akuntan, programmer'],
            'VIS' => ['nama' => 'Visual-Spasial', 'uraian' => 'Mudah membayangkan bentuk, ruang, warna, dan membaca gambar atau peta.', 'contoh' => 'Arsitek, desainer, pilot, fotografer'],
            'KIN' => ['nama' => 'Kinestetik', 'uraian' => 'Belajar paling baik dengan bergerak dan praktik langsung; terampil menggunakan tubuh dan tangan.', 'contoh' => 'Atlet, penari, ahli bedah, pengrajin'],
            'MUS' => ['nama' => 'Musikal', 'uraian' => 'Peka terhadap nada, irama, dan suara; mudah mengingat lagu.', 'contoh' => 'Musisi, penyanyi, komposer, produser musik'],
            'INTER' => ['nama' => 'Interpersonal', 'uraian' => 'Mudah memahami dan bekerja sama dengan orang lain.', 'contoh' => 'Guru, konselor, pemimpin, diplomat'],
            'INTRA' => ['nama' => 'Intrapersonal', 'uraian' => 'Mengenal diri sendiri dengan baik; mandiri dan reflektif.', 'contoh' => 'Peneliti, penulis, psikolog, wirausahawan'],
            'NAT' => ['nama' => 'Naturalis', 'uraian' => 'Peka terhadap alam, tumbuhan, hewan, dan lingkungan.', 'contoh' => 'Ahli biologi, dokter hewan, petani, pecinta lingkungan'],
        ],
        // Pernyataan no. 1 belum ada di tangkapan layar (kemungkinan Linguistik). Tambahkan di sini bila ada.
        'item' => [
            ['INTRA', 'Saya lebih suka bekerja sendiri dan mandiri.'],
            ['KIN', 'Saya paling baik belajar dengan cara melakukan atau mempraktikkan sesuatu secara langsung.'],
            ['LOG', 'Saya cenderung mencari pola, keteraturan, atau urutan logis dalam berbagai hal.'],
            ['KIN', 'Saya menikmati olahraga, menari, atau aktivitas fisik lainnya.'],
            ['INTRA', 'Saya sering meluangkan waktu untuk merenung atau memikirkan tentang tujuan hidup saya.'],
            ['MUS', 'Saya bisa memainkan alat musik atau suka bernyanyi.'],
            ['MUS', 'Saya menikmati mendengarkan musik dalam kehidupan sehari-hari.'],
            ['NAT', 'Saya suka menghabiskan waktu di alam, seperti di taman, gunung, atau pantai.'],
            ['LOG', 'Saya suka melakukan eksperimen untuk melihat apa yang akan terjadi.'],
            ['LIN', 'Saya menikmati permainan kata seperti teka-teki silang atau scrabble.'],
            ['KIN', 'Saya pandai menggunakan tangan untuk menciptakan atau memperbaiki sesuatu.'],
            ['INTER', 'Saya mudah memahami perasaan atau sudut pandang orang lain.'],
            ['NAT', 'Saya peduli terhadap isu-isu lingkungan dan konservasi alam.'],
            ['INTER', 'Saya suka bekerja dalam kelompok daripada sendirian.'],
            ['VIS', 'Saya mudah membaca peta, denah, atau diagram.'],
            ['INTRA', 'Saya sangat memahami kekuatan dan kelemahan diri saya.'],
            ['NAT', 'Saya pandai mengenali dan mengklasifikasikan berbagai jenis flora atau fauna.'],
            ['LOG', 'Saya suka bekerja dengan angka dan memecahkan soal matematika.'],
            ['VIS', 'Saya suka menggambar, melukis, atau membuat karya seni visual lainnya.'],
            ['NAT', 'Saya tertarik untuk mempelajari tentang tumbuhan, hewan, dan lingkungan.'],
            ['LOG', 'Saya menikmati permainan strategi seperti catur atau sudoku.'],
            ['LIN', 'Saya lebih mudah mengingat informasi dari penjelasan lisan atau tulisan daripada dari gambar.'],
            ['MUS', 'Saya sering mengetuk-ngetukkan jari atau bersenandung mengikuti irama.'],
            ['VIS', 'Saya pandai menyusun puzzle atau membongkar-pasang benda.'],
            ['LIN', 'Orang lain bilang saya pandai bercerita atau menjelaskan sesuatu dengan kata-kata.'],
            ['MUS', 'Saya mudah mengenali atau mengingat melodi sebuah lagu.'],
            ['INTER', 'Saya memiliki banyak teman dan suka bersosialisasi.'],
            ['INTER', 'Orang lain sering datang kepada saya untuk meminta nasihat.'],
            ['INTRA', 'Saya memiliki pendirian yang kuat dan tidak mudah terpengaruh oleh orang lain.'],
            ['VIS', 'Saya memiliki imajinasi yang jelas dan sering membayangkan sesuatu dalam bentuk gambar.'],
            ['KIN', 'Saya merasa perlu banyak bergerak dan sulit untuk duduk diam dalam waktu lama.'],
        ],
    ],

    'interaksi' => [
        'judul' => 'Dinamika Interaksi',
        'sub' => 'Gaya berinteraksi (D-I-S-C)',
        'tipe' => 'pk',
        'ikon' => 'fa-users',
        'warna' => 'primary',
        'petunjuk' => 'Pada tiap nomor ada 4 kata. Pilih 1 kata yang PALING menggambarkan dirimu (P) dan 1 kata yang PALING TIDAK menggambarkan dirimu (K). Satu kata tidak boleh dipilih untuk keduanya.',
        'dimensi' => [
            'D' => ['nama' => 'Dominan', 'uraian' => 'Tegas, berorientasi hasil, berani mengambil keputusan dan risiko, suka tantangan.', 'contoh' => 'Cocok memimpin, mengambil inisiatif, dan bekerja dengan target jelas'],
            'I' => ['nama' => 'Influens', 'uraian' => 'Ramah, ekspresif, antusias, mudah bergaul dan memengaruhi orang lain.', 'contoh' => 'Cocok bekerja dengan banyak orang, tampil di depan, dan membangun suasana'],
            'S' => ['nama' => 'Stabil', 'uraian' => 'Sabar, setia, pendengar yang baik, suka suasana tenang dan kerja sama.', 'contoh' => 'Cocok mendukung tim, menjaga keharmonisan, dan bekerja konsisten'],
            'C' => ['nama' => 'Cermat', 'uraian' => 'Teliti, analitis, rapi, mengikuti aturan, dan memikirkan segala sesuatu dengan hati-hati.', 'contoh' => 'Cocok pada pekerjaan yang butuh ketepatan, analisis, dan sistem'],
        ],
        'item' => [
            [['Bersemangat', 'I'], ['Puas', 'S'], ['Terkendali', 'C'], ['Berani Berpendapat', 'D']],
            [['Pemaaf', 'S'], ['Teguh', 'D'], ['Patuh', 'C'], ['Menarik', 'I']],
            [['Antusias', 'I'], ['Tegas', 'D'], ['Akurat', 'C'], ['Stabil', 'S']],
            [['Berani', 'D'], ['Teliti', 'C'], ['Ramah', 'I'], ['Sabar', 'S']],
            [['Berorientasi Hasil', 'D'], ['Analitis', 'C'], ['Konsisten', 'S'], ['Inspiratif', 'I']],
            [['Sosial', 'I'], ['Tertutup', 'C'], ['Dominan', 'D'], ['Pemalu', 'S']],
            [['Percaya Diri', 'I'], ['Sistematis', 'C'], ['Langsung', 'D'], ['Baik Hati', 'S']],
            [['Mendukung', 'S'], ['Ekspresif', 'I'], ['Perfeksionis', 'C'], ['Pengambil Risiko', 'D']],
            [['Logis', 'C'], ['Pendengar Baik', 'S'], ['Ceria', 'I'], ['Berkemauan Keras', 'D']],
            [['Mandiri', 'D'], ['Setia', 'S'], ['Rapi', 'C'], ['Suka Bergaul', 'I']],
            [['Optimis', 'I'], ['Hati-hati', 'C'], ['Tenang', 'S'], ['Kompetitif', 'D']],
            [['Populer', 'I'], ['Damai', 'S'], ['Tepat', 'C'], ['Cepat Tanggap', 'D']],
        ],
    ],

    'gaya' => [
        'judul' => 'Gaya Serap Belajar',
        'sub' => 'Gaya belajar Visual, Auditori, Kinestetik',
        'tipe' => 'pilihan',
        'ikon' => 'fa-book-reader',
        'warna' => 'info',
        'petunjuk' => 'Pilih satu jawaban yang paling menggambarkan caramu belajar atau mengingat. Tidak ada jawaban benar atau salah.',
        'dimensi' => [
            'V' => ['nama' => 'Visual', 'uraian' => 'Paling mudah menyerap lewat penglihatan: gambar, diagram, warna, dan video.', 'contoh' => 'Tips: buat peta konsep, tandai catatan dengan warna, tonton video penjelasan.'],
            'A' => ['nama' => 'Auditori', 'uraian' => 'Paling mudah menyerap lewat pendengaran: penjelasan lisan, diskusi, dan suara.', 'contoh' => 'Tips: belajar sambil berdiskusi, baca materi dengan suara keras, rekam lalu dengarkan ulang.'],
            'K' => ['nama' => 'Kinestetik', 'uraian' => 'Paling mudah menyerap lewat gerak dan praktik langsung.', 'contoh' => 'Tips: banyak praktik, belajar sambil bergerak, buat model atau percobaan sendiri.'],
        ],
        'item' => [
            ['Kamu ingin mengingat nomor telepon temanmu. Bagaimana caramu?', ['Membayangkan bentuk angka-angka tersebut di kepalamu.', 'Mengulang-ulang nomor tersebut dengan suara keras.', 'Menekan angka-angka tersebut di ponsel beberapa kali.']],
            ['Kamu ingin belajar cara memasak resep baru. Apa yang kamu pilih?', ['Menonton video masak yang menunjukkan setiap langkahnya.', 'Mendengarkan podcast atau acara radio tentang masak.', 'Langsung praktik di dapur dan mengikuti resep sambil jalan.']],
            ['Saat kamu menjelaskan sesuatu kepada teman, kamu cenderung...', ['Menggunakan gambar atau coretan untuk membantu penjelasan.', 'Menjelaskannya secara lisan dengan detail.', 'Menggunakan gerakan tangan dan bahasa tubuh.']],
            ['Apa yang membuatmu paling mudah mengingat nama seseorang?', ['Mengingat wajah orang tersebut.', 'Mengulang-ulang namanya setelah berkenalan.', 'Berjabat tangan atau berinteraksi fisik dengannya.']],
            ['Kamu harus memberikan presentasi di depan kelas. Bagaimana kamu mempersiapkannya?', ['Membuat slide presentasi yang penuh dengan gambar dan diagram.', 'Berlatih mengucapkan isi presentasimu berulang kali.', 'Berlatih sambil berjalan-jalan atau menggunakan gerakan tangan.']],
            ['Saat kamu membaca sebuah cerita, apa yang paling kamu bayangkan?', ['Wajah para tokoh dan pemandangan tempat kejadiannya.', 'Suara para tokoh saat mereka berbicara.', 'Merasakan apa yang dirasakan oleh tokoh utama.']],
            ['Saat guru menjelaskan pelajaran penting, apa yang paling membantumu mengerti?', ['Melihat diagram, gambar, atau grafik yang ditampilkan guru.', 'Mendengarkan penjelasan lisan dari guru dengan saksama.', 'Melakukan percobaan atau aktivitas langsung yang berkaitan dengan pelajaran.']],
            ['Kamu sedang belajar cara menggunakan aplikasi baru di ponsel. Apa yang akan kamu lakukan?', ['Melihat video tutorial yang menunjukkan langkah-langkahnya.', 'Mendengarkan teman yang menjelaskan cara menggunakannya.', 'Langsung mencoba-coba sendiri semua fiturnya.']],
            ['Kamu sedang berlibur di pantai. Apa yang paling kamu nikmati?', ['Pemandangan matahari terbenam dan birunya laut.', 'Suara deburan ombak dan angin.', 'Merasakan pasir di kakimu dan berenang di air.']],
            ['Kamu sedang merakit sebuah mainan atau model. Apa yang akan kamu lakukan?', ['Mengikuti gambar atau diagram petunjuk perakitan.', 'Meminta seseorang membacakan instruksinya untukmu.', 'Langsung mencoba menyatukan bagian-bagiannya berdasarkan feeling.']],
            ['Kamu akan pergi ke tempat baru. Bagaimana caramu mengetahui arahnya?', ['Melihat peta atau aplikasi peta di ponsel.', 'Meminta seseorang untuk menjelaskan arah jalannya kepadamu.', 'Mengikuti petunjuk arah sambil berjalan atau berkendara.']],
            ['Kamu sedang berada di museum. Apa yang paling menarik perhatianmu?', ['Lukisan, patung, dan tampilan visual lainnya.', 'Mendengarkan pemandu wisata atau audio guide yang menjelaskan tentang pameran.', 'Menyentuh benda-benda pameran yang interaktif (jika diizinkan).']],
            ['Saat kamu bosan di kelas, apa yang biasanya kamu lakukan?', ['Menggambar atau mencoret-coret di buku catatanmu.', 'Berbisik atau mengobrol pelan dengan teman sebangku.', 'Mengetuk-ngetukkan jari atau pulpen ke meja.']],
            ['Kamu sedang belajar sebuah tarian baru. Bagaimana cara tercepatmu untuk bisa?', ['Menonton video penari yang melakukannya berulang-ulang.', 'Mendengarkan instruktur yang memberi aba-aba hitungan dan gerakan.', 'Langsung ikut bergerak dan menirukan gerakannya.']],
            ['Apa yang paling kamu ingat dari sebuah film yang baru kamu tonton?', ['Pemandangan indah atau efek visual yang keren.', 'Musik, dialog, atau efek suara yang mengesankan.', 'Perasaan tegang atau gembira yang kamu rasakan saat menonton.']],
        ],
    ],

    'minat' => [
        'judul' => 'Peta Arah Minat',
        'sub' => 'Minat karir (model Holland / RIASEC)',
        'tipe' => 'skala',
        'ikon' => 'fa-compass',
        'warna' => 'warning',
        'petunjuk' => 'Seberapa suka kamu melakukan aktivitas berikut? Jawab sesuai perasaanmu, bukan apa yang menurutmu "seharusnya".',
        'skala' => $skalaSuka,
        'awalan' => '',
        'dimensi' => [
            'R' => ['nama' => 'Realistis', 'uraian' => 'Suka kegiatan praktis dan bekerja dengan alat, mesin, tanaman, atau hewan.', 'contoh' => 'Teknisi, montir, petani, atlet, pilot, arsitek lapangan'],
            'I' => ['nama' => 'Investigatif', 'uraian' => 'Suka mencari tahu, meneliti, dan memecahkan masalah dengan berpikir.', 'contoh' => 'Peneliti, dokter, ilmuwan, programmer, analis data'],
            'A' => ['nama' => 'Artistik', 'uraian' => 'Suka berkarya, berimajinasi, dan mengekspresikan diri secara bebas.', 'contoh' => 'Desainer, penulis, musisi, animator, fotografer'],
            'S' => ['nama' => 'Sosial', 'uraian' => 'Suka membantu, mengajar, dan bekerja dengan orang lain.', 'contoh' => 'Guru, konselor, perawat, psikolog, pekerja sosial'],
            'E' => ['nama' => 'Enterprising', 'uraian' => 'Suka memimpin, meyakinkan orang, dan mengambil inisiatif.', 'contoh' => 'Pengusaha, manajer, pengacara, pemasar, politisi'],
            'C' => ['nama' => 'Konvensional', 'uraian' => 'Suka keteraturan, ketelitian, dan bekerja dengan data atau aturan yang jelas.', 'contoh' => 'Akuntan, administrator, pustakawan, auditor, sekretaris'],
        ],
        // Aktivitas no. 1 belum ada di tangkapan layar (kemungkinan Investigatif). Tambahkan di sini bila ada.
        'item' => [
            ['I', 'Melakukan penelitian atau eksperimen tentang tumbuhan atau hewan.'],
            ['R', 'Memasang lantai keramik atau ubin.'],
            ['E', 'Mengelola operasional sebuah acara, hotel, atau toko.'],
            ['A', 'Memainkan sebuah alat musik di sebuah band atau orkestra.'],
            ['A', 'Mendesain sebuah poster, sampul buku, atau konten visual untuk media sosial.'],
            ['C', 'Menyusun dan menyimpan dokumen atau catatan secara rapi dan teratur.'],
            ['S', 'Membantu orang lain dalam menyelesaikan masalah pribadi atau keluarga mereka.'],
            ['R', 'Bekerja dengan perkakas (misal: palu, bor) untuk membuat sesuatu dari kayu.'],
            ['E', 'Memimpin sebuah tim untuk mencapai target tertentu.'],
            ['S', 'Menjadi relawan untuk membantu komunitas atau kegiatan sosial.'],
            ['I', 'Menganalisis data untuk menemukan sebuah pola atau solusi.'],
            ['S', 'Mengajar anak-anak atau orang dewasa suatu keterampilan baru.'],
            ['R', 'Merakit perabot atau produk dari buku petunjuk.'],
            ['C', 'Mengelola data inventaris barang menggunakan spreadsheet atau software.'],
            ['E', 'Menjual suatu produk atau ide kepada orang lain.'],
            ['A', 'Menulis sebuah cerita pendek, puisi, atau lirik lagu.'],
            ['S', 'Memberikan bimbingan atau konseling karir kepada orang lain.'],
            ['A', 'Menjadi sutradara atau aktor dalam sebuah pertunjukan drama atau film.'],
            ['R', 'Memperbaiki kerusakan keran atau peralatan rumah tangga.'],
            ['I', 'Mempelajari cara kerja tubuh manusia atau sistem biologi.'],
            ['C', 'Membuat laporan keuangan atau anggaran secara detail.'],
            ['E', 'Memulai dan menjalankan sebuah bisnis atau proyek baru.'],
            ['C', 'Memeriksa detail pekerjaan untuk memastikan tidak ada kesalahan (quality control).'],
        ],
    ],

];
