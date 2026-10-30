<?php

namespace App\Support;

use App\Models\Student;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Akun login siswa. Login memakai NISN; di balik layar disimpan sebagai email
 * "{nisn}@siswa.bk.local" supaya tidak perlu mengubah tabel users.
 */
class AkunSiswa
{
    public const DOMAIN = 'siswa.bk.local';

    public static function email(string $nisn): string
    {
        return $nisn . '@' . self::DOMAIN;
    }

    /** Masukan login berupa NISN (hanya angka) diubah ke email internalnya. */
    public static function identitasLogin(string $input): string
    {
        $input = trim($input);

        // Orang tua: "ortu" + NISN anak, mis. ortu0114007128
        if (preg_match('/^ortu\s*(\d{6,10})$/i', $input, $m)) {
            return AkunOrtu::email(str_pad($m[1], 10, '0', STR_PAD_LEFT));
        }

        if (preg_match('/^\d{6,10}$/', $input)) {
            // Excel membuang angka 0 di depan NISN; NISN selalu 10 digit, jadi lengkapi lagi.
            return self::email(str_pad($input, 10, '0', STR_PAD_LEFT));
        }

        return preg_match('/^\d{11,20}$/', $input) ? self::email($input) : $input;
    }

    /** Sandi awal acak 8 karakter tanpa karakter yang mudah tertukar (0/O, 1/l/I). */
    public static function sandiAcak(int $panjang = 8): string
    {
        $abjad = 'abcdefghjkmnpqrstuvwxyzABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $s = '';
        for ($i = 0; $i < $panjang; $i++) {
            $s .= $abjad[random_int(0, strlen($abjad) - 1)];
        }

        return $s;
    }

    /**
     * Buat akun untuk siswa (atau setel ulang sandinya bila sudah ada).
     * Mengembalikan sandi awal (teks biasa; tampilkan sekali lalu jangan disimpan).
     */
    public static function buat(Student $student): string
    {
        abort_if(blank($student->nisn), 422, 'Siswa ini belum punya NISN.');

        $sandi = self::sandiAcak();

        DB::transaction(function () use ($student, $sandi) {
            $user = $student->user;
            if (! $user) {
                $user = User::where('email', self::email($student->nisn))->first() ?? new User();
            }

            $user->name = $student->nama;
            $user->email = self::email($student->nisn);
            $user->role = 'siswa';
            $user->password = $sandi;                // di-hash oleh cast model
            $user->must_change_password = true;
            $user->save();

            if ($student->user_id !== $user->id) {
                $student->forceFill(['user_id' => $user->id])->save();
            }
        });

        return $sandi;
    }
}
