<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Support\AkunSiswa;

/** Guru BK membuat akun satu siswa atau menyetel ulang sandinya (lupa sandi). */
class AkunSiswaController extends Controller
{
    public function store(Student $student)
    {
        if (blank($student->nisn)) {
            return back()->with('error', 'Isi NISN siswa dulu (menu Data Siswa), karena NISN dipakai untuk login.');
        }

        $baru = ! $student->user_id;
        $sandi = AkunSiswa::buat($student);

        return back()->with('sandi_baru', [
            'nisn' => $student->nisn,
            'sandi' => $sandi,
            'baru' => $baru,
        ]);
    }
}
