<?php

namespace App\Console\Commands;

use App\Models\Guardian;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportSiswa extends Command
{
    protected $signature = 'bk:import-siswa
                            {file=storage/app/import/siswa.csv : Path file CSV (relatif terhadap folder proyek)}
                            {--dry-run : Uji saja, tidak ada yang disimpan}
                            {--update : Timpa data siswa yang NISN-nya sudah ada (default: dilewati)}';

    protected $description = 'Impor data siswa (identitas, profil, orang tua/wali) dari CSV ke Buku Himpunan Data';

    private const STUDENT = ['nama', 'nis', 'kelas', 'tahun_masuk'];

    private const PROFILE = [
        'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'agama', 'anak_ke', 'jumlah_saudara',
        'alamat', 'no_hp', 'tinggal_dengan', 'jarak_ke_sekolah', 'transportasi', 'sekolah_asal',
        'tinggi_badan', 'berat_badan',
    ];

    public function handle(): int
    {
        $path = $this->argument('file');
        if (! is_file($path)) {
            $path = base_path($path);
        }
        if (! is_file($path)) {
            $this->error("File tidak ditemukan: {$this->argument('file')}");
            return self::FAILURE;
        }

        $handle = fopen($path, 'r');

        // Excel berbahasa Indonesia menyimpan CSV dengan titik koma (;), bukan koma.
        // Deteksi pemisah dari baris judul supaya kedua bentuk bisa dibaca.
        $firstLine = (string) fgets($handle);
        rewind($handle);
        $firstLine = ltrim($firstLine, "\xEF\xBB\xBF");
        $delim = collect([',', ';', "\t"])->sortByDesc(fn ($d) => substr_count($firstLine, $d))->first();

        $header = fgetcsv($handle, 0, $delim);
        if (! $header) {
            $this->error('File CSV kosong.');
            return self::FAILURE;
        }
        $header[0] = ltrim($header[0], "\xEF\xBB\xBF"); // buang BOM bila disimpan dari Excel
        $header = array_map('trim', $header);

        foreach (['nama', 'nisn'] as $wajib) {
            if (! in_array($wajib, $header, true)) {
                $this->error("Kolom wajib tidak ada: {$wajib}. Judul kolom terbaca: " . implode(' | ', array_slice($header, 0, 5)));
                return self::FAILURE;
            }
        }

        $dry = (bool) $this->option('dry-run');
        $update = (bool) $this->option('update');
        $stat = ['baru' => 0, 'diperbarui' => 0, 'dilewati' => 0, 'gagal' => 0];
        $errors = [];
        $line = 1;

        DB::beginTransaction();
        try {
            while (($cols = fgetcsv($handle, 0, $delim)) !== false) {
                $line++;
                if (count($cols) !== count($header)) {
                    $stat['gagal']++;
                    $errors[] = "Baris {$line}: jumlah kolom tidak sesuai";
                    continue;
                }
                $row = array_map(fn ($v) => trim($v) === '' ? null : trim($v), array_combine($header, $cols));

                if (! $row['nama'] || ! preg_match('/^\d{10}$/', (string) $row['nisn'])) {
                    $stat['gagal']++;
                    $errors[] = "Baris {$line}: nama kosong atau NISN bukan 10 digit";
                    continue;
                }

                $student = Student::where('nisn', $row['nisn'])->first();
                if ($student && ! $update) {
                    $stat['dilewati']++;
                    continue;
                }

                $student = Student::updateOrCreate(
                    ['nisn' => $row['nisn']],
                    array_merge(array_intersect_key($row, array_flip(self::STUDENT)), ['status' => $student->status ?? 'aktif'])
                );
                $student->wasRecentlyCreated ? $stat['baru']++ : $stat['diperbarui']++;

                $profil = array_intersect_key($row, array_flip(self::PROFILE));
                if (! empty($profil['tanggal_lahir'])) {
                    try {
                        $profil['tanggal_lahir'] = Carbon::createFromFormat('Y-m-d', $profil['tanggal_lahir'])->toDateString();
                    } catch (\Throwable) {
                        $profil['tanggal_lahir'] = null;
                    }
                }
                $student->profile()->updateOrCreate([], $profil);

                foreach (['ayah', 'ibu', 'wali'] as $hubungan) {
                    if ($row["{$hubungan}_nama"]) {
                        Guardian::updateOrCreate(
                            ['student_id' => $student->id, 'hubungan' => $hubungan],
                            [
                                'nama' => $row["{$hubungan}_nama"],
                                'pekerjaan' => $row["{$hubungan}_pekerjaan"] ?? null,
                                'pendidikan' => $row["{$hubungan}_pendidikan"] ?? null,
                            ]
                        );
                    }
                }
            }
            $dry ? DB::rollBack() : DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->error('Impor dibatalkan, tidak ada data yang tersimpan. Penyebab: ' . $e->getMessage());
            return self::FAILURE;
        } finally {
            fclose($handle);
        }

        $this->info(($dry ? '[DRY-RUN, tidak disimpan] ' : '') . sprintf(
            'Baru: %d | Diperbarui: %d | Dilewati (NISN sudah ada): %d | Gagal: %d',
            $stat['baru'], $stat['diperbarui'], $stat['dilewati'], $stat['gagal']
        ));
        foreach (array_slice($errors, 0, 20) as $e) {
            $this->warn($e);
        }

        return $stat['gagal'] > 0 ? self::FAILURE : self::SUCCESS;
    }
}
