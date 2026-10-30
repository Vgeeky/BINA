<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Mengisi bagian identitas, kesehatan, dan perkembangan di Buku Himpunan Data.
 */
class StudentProfileController extends Controller
{
    public function edit(Student $student)
    {
        return view('bk.students.profile', [
            'student' => $student,
            'profile' => $student->profile ?? $student->profile()->make(),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'nama_panggilan' => ['nullable', 'string', 'max:60'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date', 'before:today'],
            'agama' => ['nullable', Rule::in(config('bk.agama'))],
            'suku_bangsa' => ['nullable', 'string', 'max:50'],
            'kewarganegaraan' => ['nullable', 'string', 'max:30'],
            'anak_ke' => ['nullable', 'integer', 'between:1,30'],
            'jumlah_saudara' => ['nullable', 'integer', 'between:0,30'],
            'bahasa_sehari_hari' => ['nullable', 'string', 'max:50'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'telepon_rumah' => ['nullable', 'string', 'max:20'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'pindah_alamat' => ['nullable', 'string', 'max:1000'],
            'tinggal_dengan' => ['nullable', 'string', 'max:50'],
            'alasan_tidak_tinggal_ortu' => ['nullable', 'string', 'max:500'],
            'jumlah_anggota_serumah' => ['nullable', 'integer', 'between:1,50'],
            'status_rumah' => ['nullable', 'string', 'max:50'],
            'jarak_ke_sekolah' => ['nullable', 'string', 'max:50'],
            'transportasi' => ['nullable', 'string', 'max:50'],
            'sekolah_asal' => ['nullable', 'string', 'max:150'],

            'tinggi_badan' => ['nullable', 'integer', 'between:50,250'],
            'berat_badan' => ['nullable', 'integer', 'between:10,200'],
            'golongan_darah' => ['nullable', Rule::in(config('bk.golongan_darah'))],
            'riwayat_penyakit' => ['nullable', 'string', 'max:2000'],
            'kelainan_jasmani' => ['nullable', 'string', 'max:2000'],

            'hobi' => ['nullable', 'string', 'max:255'],
            'cita_cita' => ['nullable', 'string', 'max:255'],
            'bakat_minat' => ['nullable', 'string', 'max:2000'],
            'prestasi' => ['nullable', 'string', 'max:2000'],
            'catatan_khusus' => ['nullable', 'string', 'max:2000'],
        ]);

        $student->profile()->updateOrCreate(['student_id' => $student->id], $data);

        return redirect()->route('bk.students.show', $student)->with('success', 'Data pribadi siswa disimpan.');
    }
}
