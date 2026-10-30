<?php

namespace Database\Seeders;

use App\Models\CounselingJournal;
use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Data contoh (fiktif) untuk mencoba aplikasi. Semua password: "password".
 * Login demo: admin@bk.test, guru@bk.test, ortu@bk.test
 */
class BkDemoSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['email' => 'admin@bk.test'], ['name' => 'Admin Sekolah', 'password' => 'password', 'role' => 'admin']);
        $guru = User::updateOrCreate(['email' => 'guru@bk.test'], ['name' => 'Guru BK Demo', 'password' => 'password', 'role' => 'guru']);
        $ortu = User::updateOrCreate(['email' => 'ortu@bk.test'], ['name' => 'Orang Tua Demo', 'password' => 'password', 'role' => 'ortu']);

        $siswa = [
            ['Aditya Pratama', '2501', '0123456701', 'VII-A'],
            ['Bunga Lestari', '2502', '0123456702', 'VII-A'],
            ['Citra Ayu Ningrum', '2401', '0123456703', 'VIII-B'],
            ['Dimas Saputra', '2301', '0123456704', 'IX-C'],
        ];

        foreach ($siswa as [$nama, $nis, $nisn, $kelas]) {
            $s = Student::firstOrCreate(['nisn' => $nisn], [
                'nama' => $nama, 'nis' => $nis, 'kelas' => $kelas, 'tahun_masuk' => '2025/2026', 'status' => 'aktif',
            ]);
            $s->profile()->firstOrCreate([], [
                'jenis_kelamin' => str_starts_with($nama, 'Aditya') || str_starts_with($nama, 'Dimas') ? 'L' : 'P',
                'tempat_lahir' => 'Bandung', 'tanggal_lahir' => '2012-05-14', 'agama' => 'Islam',
                'alamat' => 'Jl. Contoh No. 1, Bandung', 'cita_cita' => 'Belum ditentukan',
            ]);
        }

        // Hubungkan akun ortu demo ke Aditya
        $aditya = Student::where('nisn', '0123456701')->first();
        Guardian::updateOrCreate(
            ['student_id' => $aditya->id, 'hubungan' => 'ibu'],
            ['nama' => 'Ibu Aditya', 'pekerjaan' => 'Wiraswasta', 'user_id' => $ortu->id]
        );

        if (! CounselingJournal::exists()) {
            CounselingJournal::create([
                'student_id' => $aditya->id, 'guru_id' => $guru->id, 'tanggal' => now()->subDays(3)->toDateString(),
                'bidang' => 'belajar', 'jenis_layanan' => 'konseling_individual', 'pertemuan_ke' => 1, 'durasi_menit' => 30,
                'keluhan' => 'Sulit berkonsentrasi saat pelajaran (CATATAN RAHASIA DEMO).',
                'hasil' => 'Disepakati jadwal belajar harian.', 'tindak_lanjut' => 'Pantau dua minggu.',
                'status' => 'proses', 'bagikan_ke_ortu' => true,
                'ringkasan_ortu' => 'Ananda mengikuti sesi konseling tentang kebiasaan belajar. Mohon dukungan jadwal belajar di rumah.',
            ]);
        }
    }
}
