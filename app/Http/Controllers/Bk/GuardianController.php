<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Data keluarga (ayah, ibu, wali) dan penghubung ke akun portal orang tua.
 * Satu form menyimpan ketiganya; blok dengan nama kosong dianggap tidak ada.
 */
class GuardianController extends Controller
{
    public function edit(Student $student)
    {
        return view('bk.students.family', [
            'student' => $student,
            'guardians' => $student->guardians()->get()->keyBy('hubungan'),
            'ortuUsers' => User::where('role', 'ortu')->orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $hubungan = array_keys(config('bk.hubungan_keluarga'));

        $rules = [];
        foreach ($hubungan as $h) {
            $rules["{$h}.nama"] = ['nullable', 'string', 'max:255'];
            $rules["{$h}.tempat_tanggal_lahir"] = ['nullable', 'string', 'max:150'];
            $rules["{$h}.kode_pos"] = ['nullable', 'string', 'max:10'];
            $rules["{$h}.jabatan"] = ['nullable', 'string', 'max:100'];
            $rules["{$h}.alamat_kantor"] = ['nullable', 'string', 'max:1000'];
            $rules["{$h}.telepon_kantor"] = ['nullable', 'string', 'max:20'];
            $rules["{$h}.pekerjaan"] = ['nullable', 'string', 'max:100'];
            $rules["{$h}.pendidikan"] = ['nullable', 'string', 'max:50'];
            $rules["{$h}.no_hp"] = ['nullable', 'string', 'max:20'];
            $rules["{$h}.alamat"] = ['nullable', 'string', 'max:1000'];
            $rules["{$h}.user_id"] = ['nullable', Rule::exists('users', 'id')->where('role', 'ortu')];
        }

        $validated = $request->validate($rules);

        foreach ($hubungan as $h) {
            $row = $validated[$h] ?? [];

            if (blank($row['nama'] ?? null)) {
                $student->guardians()->where('hubungan', $h)->delete();
                continue;
            }

            $student->guardians()->updateOrCreate(
                ['hubungan' => $h],
                [
                    'nama' => $row['nama'],
                    'tempat_tanggal_lahir' => $row['tempat_tanggal_lahir'] ?? null,
                    'kode_pos' => $row['kode_pos'] ?? null,
                    'jabatan' => $row['jabatan'] ?? null,
                    'alamat_kantor' => $row['alamat_kantor'] ?? null,
                    'telepon_kantor' => $row['telepon_kantor'] ?? null,
                    'pekerjaan' => $row['pekerjaan'] ?? null,
                    'pendidikan' => $row['pendidikan'] ?? null,
                    'no_hp' => $row['no_hp'] ?? null,
                    'alamat' => $row['alamat'] ?? null,
                    'user_id' => $row['user_id'] ?? null,
                ]
            );
        }

        return redirect()->route('bk.students.show', $student)->with('success', 'Data keluarga disimpan.');
    }
}
