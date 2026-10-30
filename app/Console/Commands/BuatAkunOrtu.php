<?php

namespace App\Console\Commands;

use App\Models\Student;
use App\Support\AkunOrtu;
use Illuminate\Console\Command;

class BuatAkunOrtu extends Command
{
    protected $signature = 'bk:buat-akun-ortu
        {--kelas= : Hanya kelas ini, mis. VII-A}
        {--ulang : Buat ulang sandi SEMUA akun orang tua yang sudah ada (sandi lama tidak berlaku lagi)}
        {--dry-run : Hanya hitung, tidak membuat apa pun}
        {--out= : Lokasi CSV (default storage/app/akun/akun-ortu-TANGGAL.csv)}';

    protected $description = 'Buat akun portal orang tua (satu per anak; nama pengguna ortu+NISN) dari data keluarga yang sudah ada, dan simpan daftar sandi awalnya ke CSV.';

    public function handle(): int
    {
        $query = Student::query()->with('guardians.user')->where('status', 'aktif')
            ->whereNotNull('nisn')->where('nisn', '!=', '')
            ->when($this->option('kelas'), fn ($q, $k) => $q->where('kelas', $k))
            ->orderBy('kelas')->orderBy('nama');

        // Hanya siswa yang punya data orang tua dan belum punya akun orang tua
        $target = $query->get()->filter(function ($s) {
            $w = AkunOrtu::wali($s);

            // Akun yang user_id-nya menunjuk ke akun yang sudah tidak ada dianggap belum punya akun
            return $w && ($this->option('ulang') || ! $w->user_id || ! $w->user);
        });

        $tanpaWali = $query->get()->filter(fn ($s) => ! AkunOrtu::wali($s))->count();
        if ($tanpaWali) {
            $this->warn("$tanpaWali siswa dilewati karena data orang tua/wali belum diisi.");
        }
        if ($target->isEmpty()) {
            $this->info('Tidak ada akun orang tua yang perlu dibuat.');

            return self::SUCCESS;
        }
        if ($this->option('dry-run')) {
            $this->info('[DRY-RUN] Akan dibuat: ' . $target->count() . ' akun orang tua.');

            return self::SUCCESS;
        }

        $file = $this->option('out') ?: storage_path('app/akun/akun-ortu-' . now()->format('Ymd-His') . '.csv');
        @mkdir(dirname($file), 0775, true);
        $fh = fopen($file, 'w');
        fwrite($fh, "\xEF\xBB\xBF");
        fputcsv($fh, ['Kelas', 'Nama Siswa', 'Nama Orang Tua/Wali', 'Hubungan', 'Nama pengguna', 'Sandi awal'], ';');

        $bar = $this->output->createProgressBar($target->count());
        $bar->start();
        foreach ($target as $s) {
            $w = AkunOrtu::wali($s);
            $sandi = AkunOrtu::buat($s, $w);
            // Nama pengguna ditulis sebagai teks agar Excel tidak membuang angka 0 di depan
            fputcsv($fh, [$s->kelas, $s->nama, $w->nama, $w->hubungan, AkunOrtu::username($s->nisn), $sandi], ';');
            $bar->advance();
        }
        fclose($fh);
        $bar->finish();

        $this->newLine(2);
        $this->info('Selesai: ' . $target->count() . ' akun orang tua dibuat.');
        $this->line("Daftar sandi awal: $file");
        $this->warn('File ini berisi sandi. Bagikan lewat wali kelas lalu hapus. Jangan di-commit.');

        return self::SUCCESS;
    }
}
