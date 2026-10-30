# BK Terpadu — SMPN 27 Bandung

**Rancang Bangun Aplikasi BK Terpadu untuk Pengelolaan Buku Himpunan Data, Jurnal Konseling, dan Portal Orang Tua di SMPN 27 Bandung.**

Dikembangkan dari aplikasi SoftSkills (Laravel 12 + Breeze + SB Admin 2). Modul asesmen soft skills lama tetap ada sebagai instrumen tambahan di menu admin.

## Modul

| Modul | Pengguna | Isi |
|---|---|---|
| Buku Himpunan Data Pribadi Siswa | Admin, Guru BK | Mengikuti buku fisik SMPN 27 (17 hlm.): pernyataan siswa; Data Bimbingan Pribadi, Sosial, Belajar, Karir; Rekomendasi Peminatan; Mutasi; tanda tangan. Isian per bab di `config/buku.php`; cetak mengikuti urutan buku |
| Jurnal Konseling | Admin, Guru BK | Catatan layanan per siswa: bidang (pribadi/sosial/belajar/karir), jenis layanan, keluhan, hasil, tindak lanjut, status |
| Portal Orang Tua | Orang tua | Melihat data anak dan **hanya** ringkasan jurnal yang sengaja dibagikan guru BK |
| Asesmen Soft Skills | Admin, Siswa | Modul lama (pertanyaan, jawaban, hasil tes) |

Istilah bidang dan jenis layanan mengacu pada *Panduan Operasional Penyelenggaraan BK SMP* (Kemdikbud, 2016) dan dapat diubah di `config/bk.php` tanpa mengubah kode.

## Aturan privasi (penting)

- Seluruh bab Buku Himpunan (psikis, tes psikologis, ekonomi, dst.) hanya untuk guru BK dan tidak tampil di portal orang tua.
- Isi konseling (`keluhan`, `hasil`, `tindak lanjut`) dan `catatan_khusus` bersifat internal BK: **tidak** tampil di portal orang tua dan **tidak** ikut dicetak.
- Orang tua hanya melihat jurnal dengan `bagikan_ke_ortu = true`, dan yang tampil hanya `ringkasan_ortu` (wajib diisi saat dibagikan).
- Orang tua hanya bisa membuka anaknya sendiri (relasi tabel `guardians`).
- Jurnal hanya dapat diubah oleh penulisnya atau admin; hanya admin yang boleh menghapus siswa.
- Registrasi publik selalu menghasilkan role `siswa`; akun guru/orang tua dibuat admin lewat Manajemen User.

## Menjalankan di lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite          # default memakai SQLite
php artisan migrate --seed              # seed demo hanya jalan di environment local
npm run build
php artisan serve
```

Untuk MySQL, ubah blok `DB_*` di `.env`, lalu `php artisan migrate`.

Akun demo (hanya environment `local`, password `password`):

| Role | Email |
|---|---|
| Admin | admin@bk.test |
| Guru BK | guru@bk.test |
| Orang tua | ortu@bk.test |

**Produksi:** jangan jalankan seeder demo. Buat akun admin lewat `php artisan tinker`, dan atur `APP_ENV=production`, `APP_DEBUG=false`, `SCHOOL_NAME` di `.env`.

## Impor data siswa (Dapodik)

1. Siapkan `storage/app/import/siswa.csv` (kolom: nama, nis, nisn, kelas, tahun_masuk, jenis_kelamin, tempat_lahir, tanggal_lahir, agama, anak_ke, jumlah_saudara, alamat, no_hp, tinggal_dengan, jarak_ke_sekolah, transportasi, sekolah_asal, tinggi_badan, berat_badan, ayah_*, ibu_*, wali_* (nama, pekerjaan, pendidikan)).
2. Uji dulu: `php artisan bk:import-siswa --dry-run`
3. Impor: `php artisan bk:import-siswa`
4. NISN yang sudah ada dilewati; tambahkan `--update` untuk menimpa.

Folder `storage/app/import/` masuk `.gitignore`. **Jangan pernah commit file data siswa ke GitHub.**

## Tes

```bash
php artisan test
```

## Struktur utama

```
app/Http/Controllers/Bk/      StudentController, StudentProfileController, GuardianController, JournalController
app/Http/Controllers/Ortu/    PortalController
app/Models/                   Student, StudentProfile, Guardian, CounselingJournal
config/bk.php                 daftar pilihan (bidang, layanan, status, agama, dst.)
resources/views/bk/           buku himpunan data, jurnal, cetak
resources/views/ortu/         portal orang tua
tests/Feature/BkTest.php      tes hak akses dan privasi
```
