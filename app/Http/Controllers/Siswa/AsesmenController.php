<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\AsesmenHasil;
use App\Support\Asesmen;
use Illuminate\Http\Request;

class AsesmenController extends Controller
{
    use KenalSiswa;

    public function index(Request $request)
    {
        $student = $this->siswa($request);

        return view('siswa.asesmen.index', [
            'hasil' => $student->asesmenHasils()->latest('id')->get()->unique('jenis')->keyBy('jenis'),
        ]);
    }

    public function show(Request $request, string $jenis)
    {
        $this->siswa($request);
        abort_unless(Asesmen::ada($jenis), 404);

        return view('siswa.asesmen.form', [
            'jenis' => $jenis,
            'ins' => Asesmen::instrumen($jenis),
            'butir' => Asesmen::butir($jenis),
        ]);
    }

    public function store(Request $request, string $jenis)
    {
        $student = $this->siswa($request);
        abort_unless(Asesmen::ada($jenis), 404);

        [$jawaban, $galat] = Asesmen::periksa($jenis, $request->input('jawaban'));
        if ($galat) {
            return back()->withInput()->withErrors(['jawaban' => $galat]);
        }

        $hitung = Asesmen::nilai($jenis, $jawaban);

        AsesmenHasil::create([
            'student_id' => $student->id,
            'jenis' => $jenis,
            'jawaban' => $jawaban,
            'skor' => $hitung['skor'],
            'ringkasan' => $hitung['ringkasan'],
        ]);

        return redirect()->route('siswa.asesmen.hasil', $jenis)->with('success', 'Jawabanmu tersimpan. Ini hasilnya.');
    }

    public function hasil(Request $request, string $jenis)
    {
        $student = $this->siswa($request);
        abort_unless(Asesmen::ada($jenis), 404);

        $hasil = $student->asesmenHasils()->where('jenis', $jenis)->latest('id')->first();

        return $hasil
            ? view('siswa.asesmen.hasil', ['jenis' => $jenis, 'hasil' => $hasil])
            : redirect()->route('siswa.asesmen.show', $jenis);
    }
}
