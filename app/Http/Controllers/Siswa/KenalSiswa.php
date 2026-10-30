<?php

namespace App\Http\Controllers\Siswa;

use App\Models\Student;
use Illuminate\Http\Request;

trait KenalSiswa
{
    /** Data siswa milik akun yang login; 403 bila akun belum dihubungkan ke data siswa. */
    protected function siswa(Request $request): Student
    {
        $student = $request->user()->student;

        abort_unless($student, 403, 'Akun Anda belum terhubung ke data siswa. Hubungi guru BK.');

        return $student;
    }
}
