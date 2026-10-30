<?php

namespace App\Http\Controllers\Bk;

use App\Http\Controllers\Controller;
use App\Models\Materi;
use App\Models\MateriSoal;
use Illuminate\Http\Request;

/** Soal pilihan ganda (4 pilihan) untuk satu materi. */
class SoalController extends Controller
{
    public function store(Request $request, Materi $materi)
    {
        $data = $this->data($request);
        $data['urutan'] = ($materi->soals()->max('urutan') ?? 0) + 1;
        $materi->soals()->create($data);

        return redirect()->route('bk.materi.show', $materi)->with('success', 'Soal ditambahkan.');
    }

    public function edit(MateriSoal $soal)
    {
        return view('bk.materi.soal-edit', ['soal' => $soal->load('materi')]);
    }

    public function update(Request $request, MateriSoal $soal)
    {
        $soal->update($this->data($request));

        return redirect()->route('bk.materi.show', $soal->materi_id)->with('success', 'Soal diperbarui.');
    }

    public function destroy(MateriSoal $soal)
    {
        $materiId = $soal->materi_id;
        $soal->delete();

        return redirect()->route('bk.materi.show', $materiId)->with('success', 'Soal dihapus.');
    }

    private function data(Request $request): array
    {
        $v = $request->validate([
            'pertanyaan' => ['required', 'string', 'max:1000'],
            'opsi' => ['required', 'array', 'size:4'],
            'opsi.*' => ['required', 'string', 'max:300'],
            'jawaban_benar' => ['required', 'integer', 'between:0,3'],
            'penjelasan' => ['nullable', 'string', 'max:1000'],
        ], [
            'opsi.*.required' => 'Keempat pilihan jawaban wajib diisi.',
            'jawaban_benar.required' => 'Pilih jawaban yang benar.',
        ]);

        $v['opsi'] = array_values($v['opsi']);

        return $v;
    }
}
