<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\MateriHasil;
use Illuminate\Http\Request;

/** Materi bimbingan dari guru BK + soal latihan per materi (terpisah dari asesmen). */
class MateriController extends Controller
{
    use KenalSiswa;

    public function index(Request $request)
    {
        $student = $this->siswa($request);

        $materi = Materi::untukSiswa($student)->withCount(['soals', 'berkas'])->latest('id')->get();

        return view('siswa.materi.index', [
            'materi' => $materi,
            'hasil' => $student->materiHasils()->whereIn('materi_id', $materi->pluck('id'))->get()->keyBy('materi_id'),
        ]);
    }

    public function show(Request $request, Materi $materi)
    {
        $student = $this->siswa($request);
        $this->boleh($student, $materi);

        return view('siswa.materi.show', [
            'materi' => $materi->load(['soals', 'berkas']),
            'hasil' => $student->materiHasils()->where('materi_id', $materi->id)->first(),
        ]);
    }

    public function kerjakan(Request $request, Materi $materi)
    {
        $student = $this->siswa($request);
        $this->boleh($student, $materi);

        $soals = $materi->soals;
        abort_if($soals->isEmpty(), 404);

        $request->validate(['jawaban' => ['required', 'array']], ['jawaban.required' => 'Jawab semua soal terlebih dahulu.']);

        $jawaban = [];
        foreach ($soals as $soal) {
            $v = $request->input("jawaban.{$soal->id}");
            if ($v === null || ! in_array((int) $v, range(0, count($soal->opsi) - 1), true)) {
                return back()->withInput()->withErrors(['jawaban' => 'Masih ada soal yang belum dijawab.']);
            }
            $jawaban[$soal->id] = (int) $v;
        }

        $benar = $soals->filter(fn ($s) => $jawaban[$s->id] === $s->jawaban_benar)->count();
        $total = $soals->count();
        $nilai = (int) round($benar / $total * 100);

        $lama = MateriHasil::where('materi_id', $materi->id)->where('student_id', $student->id)->first();

        MateriHasil::updateOrCreate(
            ['materi_id' => $materi->id, 'student_id' => $student->id],
            [
                'benar' => $benar, 'total' => $total, 'nilai' => $nilai,
                'nilai_terbaik' => max($nilai, $lama->nilai_terbaik ?? 0),
                'percobaan' => ($lama->percobaan ?? 0) + 1,
                'jawaban' => $jawaban,
            ]
        );

        return redirect()->route('siswa.materi.hasil', $materi);
    }

    public function hasil(Request $request, Materi $materi)
    {
        $student = $this->siswa($request);
        $this->boleh($student, $materi);

        $hasil = $student->materiHasils()->where('materi_id', $materi->id)->first();

        return $hasil
            ? view('siswa.materi.hasil', ['materi' => $materi->load('soals'), 'hasil' => $hasil])
            : redirect()->route('siswa.materi.show', $materi);
    }

    private function boleh($student, Materi $materi): void
    {
        abort_unless(
            Materi::untukSiswa($student)->whereKey($materi->id)->exists(),
            404
        );
    }
}
