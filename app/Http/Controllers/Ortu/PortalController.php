<?php

namespace App\Http\Controllers\Ortu;

use App\Http\Controllers\Controller;
use App\Models\Student;
use Illuminate\Http\Request;

/**
 * Portal Orang Tua. Hanya-baca, dan hanya untuk anak yang terhubung ke akun
 * lewat tabel guardians. Isi jurnal konseling TIDAK pernah dikirim ke sini;
 * yang tampil hanya ringkasan_ortu dari jurnal yang dibagikan guru BK.
 */
class PortalController extends Controller
{
    public function dashboard(Request $request)
    {
        $children = $request->user()->children()->with('profile')->orderBy('nama')->get();

        return view('ortu.dashboard', compact('children'));
    }

    public function show(Request $request, Student $student)
    {
        $this->authorizeChild($request, $student);

        $student->load(['profile', 'guardians']);

        return view('ortu.show', [
            'student' => $student,
            'profile' => $student->profile ?? $student->profile()->make(),
            'journals' => $student->journals()->sharedWithParents()
                ->select(['id', 'student_id', 'tanggal', 'bidang', 'jenis_layanan', 'ringkasan_ortu'])
                ->latest('tanggal')->latest('id')->get(),
        ]);
    }

    private function authorizeChild(Request $request, Student $student): void
    {
        abort_unless(
            $request->user()->children()->whereKey($student->id)->exists(),
            403,
            'Anda tidak memiliki akses ke data siswa ini.'
        );
    }
}
