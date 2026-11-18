<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Perkembangan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Siswa melaporkan perkembangannya setelah konseling. Siswa hanya melihat tanggal dan
 * nomor pertemuan; isi jurnal konseling tetap rahasia dan tidak ditampilkan di sini.
 */
class PerkembanganController extends Controller
{
    use KenalSiswa;

    public function index(Request $request)
    {
        $student = $this->siswa($request);

        $pertemuan = $student->journals()->orderByDesc('tanggal')->orderByDesc('id')
            ->get(['id', 'tanggal', 'pertemuan_ke']);

        return view('siswa.perkembangan.index', [
            'pertemuan' => $pertemuan,
            'riwayat' => $student->perkembangan()->with('journal:id,tanggal,pertemuan_ke')->latest('id')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $student = $this->siswa($request);

        $idJurnal = $student->journals()->pluck('id');
        if ($idJurnal->isEmpty()) {
            return back()->withErrors(['journal_id' => 'Belum ada konseling yang tercatat untukmu.']);
        }

        $data = $request->validate([
            'journal_id' => ['required', Rule::in($idJurnal->all())],
            'kondisi' => ['required', 'integer', 'between:1,5'],
            'perubahan' => ['required', Rule::in(array_keys(Perkembangan::PERUBAHAN))],
            'sudah_mencoba' => ['nullable', 'string', 'max:1000'],
            'kendala' => ['nullable', 'string', 'max:1000'],
            'ingin_bertemu' => ['nullable', 'boolean'],
        ], [
            'journal_id.required' => 'Pilih konseling yang kamu maksud.',
            'journal_id.in' => 'Pilihan konseling tidak valid.',
            'kondisi.required' => 'Pilih bagaimana keadaanmu sekarang.',
            'perubahan.required' => 'Pilih apakah ada perubahan setelah konseling.',
        ]);

        $student->perkembangan()->create([
            'journal_id' => $data['journal_id'],
            'kondisi' => $data['kondisi'],
            'perubahan' => $data['perubahan'],
            'sudah_mencoba' => $data['sudah_mencoba'] ?? null,
            'kendala' => $data['kendala'] ?? null,
            'ingin_bertemu' => $request->boolean('ingin_bertemu'),
        ]);

        return redirect()->route('siswa.perkembangan.index')
            ->with('success', 'Terima kasih sudah mengisi. Guru BK akan membacanya.');
    }
}
