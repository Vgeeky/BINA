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

        $n = Asesmen::jumlahButir($jenis);
        $request->validate([
            'jawaban' => ['required', 'array'],
            'jawaban.*' => ['in:1,2,3,4'],
        ], ['jawaban.required' => 'Jawab semua pernyataan terlebih dahulu.']);

        $jawaban = collect($request->input('jawaban'))->mapWithKeys(fn ($v, $k) => [(int) $k => (int) $v])
            ->filter(fn ($v, $k) => $k >= 1 && $k <= $n);

        if ($jawaban->count() < $n) {
            return back()->withInput()->withErrors([
                'jawaban' => 'Masih ada ' . ($n - $jawaban->count()) . ' pernyataan yang belum dijawab.',
            ]);
        }

        $hitung = Asesmen::nilai($jenis, $jawaban->all());

        AsesmenHasil::create([
            'student_id' => $student->id,
            'jenis' => $jenis,
            'jawaban' => $jawaban->all(),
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
