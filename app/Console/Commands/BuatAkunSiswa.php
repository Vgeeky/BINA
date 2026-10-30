<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Support\AkunSiswa;
use Illuminate\Console\Command;

class BuatAkunSiswa extends Command
{
    protected $signature = 'bk:buat-akun-siswa
        {--kelas= : Hanya kelas ini, mis. VII-A}
        {--dry-run : Hanya hitung, tidak membuat apa pun}
        {--out= : Lokasi file daftar sandi (default storage/app/akun/akun-siswa-TANGGAL.csv)}';

    protected $description = 'Buat akun login (NISN + sandi acak) untuk siswa yang belum punya akun, dan simpan daftar sandi awalnya ke CSV.';

    public function handle(): int
    {
        $query = Student::query()->where('status', 'aktif')->whereNull('user_id')
            ->whereNotNull('nisn')->where('nisn', '!=', '')
            ->when($this->option('kelas'), fn ($q, $k) => $q->where('kelas', $k))
            ->orderBy('kelas')->orderBy('nama');

        $jumlah = $query->count();
        $tanpaNisn = Student::where('status', 'aktif')->whereNull('user_id')
            ->where(fn ($q) => $q->whereNull('nisn')->orWhere('nisn', ''))->count();

        if ($tanpaNisn) {
            $this->warn("$tanpaNisn siswa aktif tanpa NISN dilewati (isi NISN dulu lewat menu Data Siswa).");
        }
        if ($jumlah === 0) {
            $this->info('Tidak ada siswa yang perlu dibuatkan akun.');

            return self::SUCCESS;
        }
        if ($this->option('dry-run')) {
            $this->info("[DRY-RUN] Akan dibuat: $jumlah akun.");

            return self::SUCCESS;
        }

        $file = $this->option('out') ?: storage_path('app/akun/akun-siswa-' . now()->format('Ymd-His') . '.csv');
        @mkdir(dirname($file), 0775, true);
        $fh = fopen($file, 'w');
        fwrite($fh, "\xEF\xBB\xBF"); // BOM supaya Excel membaca UTF-8
        fputcsv($fh, ['Kelas', 'Nama', 'NISN (nama pengguna)', 'Sandi awal'], ';');

        $bar = $this->output->createProgressBar($jumlah);
        $bar->start();
        $query->chunkById(100, function ($siswa) use ($fh, $bar) {
            foreach ($siswa as $s) {
                $sandi = AkunSiswa::buat($s);
                fputcsv($fh, [$s->kelas, $s->nama, $s->nisn, $sandi], ';');
                $bar->advance();
            }
        });
        fclose($fh);
        $bar->finish();

        $this->newLine(2);
        $this->info("Selesai: $jumlah akun dibuat.");
        $this->line("Daftar sandi awal: $file");
        $this->warn('File ini berisi sandi. Bagikan lewat wali kelas lalu hapus. Jangan di-commit atau dikirim lewat chat umum.');

        return self::SUCCESS;
    }
}
