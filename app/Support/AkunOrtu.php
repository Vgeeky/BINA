<?php

namespace App\Support;

use App\Models\Guardian;
use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Akun portal orang tua: satu akun per anak. Nama pengguna = "ortu" + NISN anak
 * (disimpan sebagai email internal "ortu.{nisn}@ortu.bk.local"). Akun dihubungkan
 * ke satu baris keluarga (ibu, kalau tidak ada ayah, kalau tidak ada wali).
 */
class AkunOrtu
{
    public const DOMAIN = 'ortu.bk.local';

    public static function email(string $nisn): string
    {
        return 'ortu.' . $nisn . '@' . self::DOMAIN;
    }

    public static function username(string $nisn): string
    {
        return 'ortu' . $nisn;
    }

    /** Baris keluarga yang dipakai untuk akun portal. */
    public static function wali(Student $student): ?Guardian
    {
        $gs = $student->guardians()->whereNotNull('nama')->where('nama', '!=', '')->get();

        foreach (['ibu', 'ayah', 'wali'] as $h) {
            if ($g = $gs->firstWhere('hubungan', $h)) {
                return $g;
            }
        }

        return null;
    }

    /** Buat akun (atau setel ulang sandinya). Mengembalikan sandi awal. */
    public static function buat(Student $student, Guardian $wali): string
    {
        $sandi = AkunSiswa::sandiAcak();

        DB::transaction(function () use ($student, $wali, $sandi) {
            $user = $wali->user ?? User::where('email', self::email($student->nisn))->first() ?? new User();

            $user->name = $wali->nama;
            $user->email = self::email($student->nisn);
            $user->role = 'ortu';
            $user->password = $sandi;
            $user->must_change_password = true;
            $user->save();

            if ($wali->user_id !== $user->id) {
                $wali->forceFill(['user_id' => $user->id])->save();
            }
        });

        return $sandi;
    }
}
